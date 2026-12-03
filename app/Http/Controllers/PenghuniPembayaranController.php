<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Traits\ResolvesPenghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * @method \App\Models\ClientUser currentPenghuni()
 */
class PenghuniPembayaranController extends Controller
{
    use ResolvesPenghuni;

    // Halaman Form Pembayaran Tagihan oleh Penghuni
    public function create(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        if ($invoice->status === 'lunas') {
            return redirect()->route('penghuni.tagihan')
                ->with('error', 'Tagihan ini sudah berstatus lunas.');
        }

        if ($invoice->status === 'dibatalkan') {
            return redirect()->route('penghuni.tagihan')
                ->with('error', 'Tagihan yang dibatalkan tidak dapat dibayar.');
        }

        $invoice->load(['contract.room.property', 'contract.room.roomType']);

        return view('penghuni.bayar', [
            'user' => Auth::user(),
            'invoice' => $invoice,
        ]);
    }

    // Proses Simpan Pembayaran Penghuni
    public function store(Request $request, Invoice $invoice)
    {
        $clientUser = $this->authorizeInvoice($invoice);

        if ($invoice->status === 'lunas' || $invoice->status === 'dibatalkan') {
            return redirect()->route('penghuni.tagihan')
                ->with('error', 'Tagihan ini tidak dapat diproses lagi.');
        }

        $validated = $request->validate([
            'metode_pembayaran' => [
                'required',
                'string',
                Rule::in([
                    'Transfer Bank BCA',
                    'Transfer Bank BRI',
                    'Transfer Bank Mandiri',
                    'QRIS',
                    'E-Wallet (DANA / GoPay / OVO)',
                ]),
            ],
            'bukti_pembayaran' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg',
                'max:2048',
            ],
        ], [
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.string' => 'Metode pembayaran tidak valid.',
            'metode_pembayaran.in' => 'Silakan pilih metode pembayaran yang tersedia.',

            'bukti_pembayaran.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_pembayaran.mimes' => 'Format bukti pembayaran harus JPG, JPEG, atau PNG.',
            'bukti_pembayaran.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        // Simpan file bukti pembayaran.
        $buktiPath = null;

        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');

            $directory = public_path('uploads/payments');

            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            // Gunakan nama file acak agar tidak menimpa file sebelumnya.
            $filename = time() . '_' . $file->hashName();

            $file->move($directory, $filename);

            $buktiPath = 'uploads/payments/' . $filename;
        }

        DB::transaction(function () use (
            $invoice,
            $clientUser,
            $validated,
            $buktiPath
        ) {
            Payment::create([
                'invoice_id' => $invoice->id,
                'client_user_id' => $clientUser->id,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'jumlah' => $invoice->jumlah,
                'bukti_pembayaran' => $buktiPath,
                'status' => 'diverifikasi',
                'tanggal_bayar' => now()->toDateString(),
            ]);

            $invoice->update([
                'status' => 'lunas',
            ]);

            // Kirim notifikasi kepada penghuni.
            if ($clientUser->user_id) {
                $nominal = number_format($invoice->jumlah, 0, ',', '.');

                Notification::create([
                    'client_id' => $invoice->client_id,
                    'user_id' => $clientUser->user_id,
                    'tipe_notifikasi' => 'pembayaran',
                    'pesan' => "Pembayaran tagihan {$invoice->jenis_tagihan} sebesar Rp {$nominal} via {$validated['metode_pembayaran']} berhasil dicatat (LUNAS).",
                    'status_baca' => 0,
                ]);
            }
        });

        return redirect()->route('penghuni.pembayaran')
            ->with('success', 'Pembayaran berhasil dikirim! Tagihan Anda telah dinyatakan lunas.');
    }

    // Pastikan tagihan benar-benar milik penghuni yang sedang login.
    private function authorizeInvoice(Invoice $invoice)
    {
        $clientUser = $this->currentPenghuni();

        $invoice->loadMissing('contract');

        abort_unless(
            $invoice->contract
                && (int) $invoice->contract->client_user_id === (int) $clientUser->id,
            403
        );

        return $clientUser;
    }
}
