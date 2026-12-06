<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Notification;
use App\Models\Client;
use App\Traits\ResolvesPenghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PenghuniPembayaranController extends Controller
{
    use ResolvesPenghuni;

    public function create(Invoice $invoice)
    {
        $clientUser = $this->authorizeInvoice($invoice);

        if (in_array($invoice->status, ['lunas', 'dibatalkan'])) {
            return redirect()->route('penghuni.tagihan')
                ->with('error', 'Tagihan tidak dapat dibayar.');
        }

        $sudahDibayar = $invoice->payments()
            ->where('status', 'diverifikasi')
            ->sum('jumlah');

        $sisa = max(0, $invoice->jumlah - $sudahDibayar);

        $pembayaranPertama = $sudahDibayar <= 0;

        $hasPendingPayment = $invoice->payments()
            ->where('status', 'pending')
            ->exists();

        $persentaseDp = (float) (
            Client::whereKey($invoice->client_id)
                ->value('persentase_dp') ?? 30
        );

        $minimalDp = $pembayaranPertama
            ? $this->hitungMinimalPembayaran($invoice, $sisa)
            : 1;

        return view('penghuni.bayar', [
            'user' => Auth::user(),
            'invoice' => $invoice,
            'sisa' => $sisa,
            'minimalDp' => $minimalDp,
            'persentaseDp' => $persentaseDp,
            'pembayaranPertama' => $pembayaranPertama,
            'hasPendingPayment' => $hasPendingPayment,
        ]);
    }

    public function store(Request $request, Invoice $invoice)
    {
        $clientUser = $this->authorizeInvoice($invoice);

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
            'jumlah' => 'required|numeric|min:1',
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

            'jumlah.required' => 'Jumlah pembayaran wajib diisi.',
            'jumlah.numeric' => 'Jumlah pembayaran harus berupa angka.',
            'jumlah.min' => 'Jumlah pembayaran minimal Rp1.',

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

        try {
            DB::transaction(function () use (
                $invoice,
                $clientUser,
                $validated,
                $buktiPath
            ) {
                $invoice = Invoice::whereKey($invoice->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (in_array($invoice->status, ['lunas', 'dibatalkan'])) {
                    throw new \RuntimeException(
                        'Tagihan sudah tidak dapat dibayar.'
                    );
                }

                $sudahDibayar = $invoice->payments()
                    ->where('status', 'diverifikasi')
                    ->sum('jumlah');

                $pending = $invoice->payments()
                    ->where('status', 'pending')
                    ->exists();

                if ($pending) {
                    throw new \RuntimeException(
                        'Masih ada pembayaran yang menunggu verifikasi.'
                    );
                }

                $sisa = $invoice->jumlah - $sudahDibayar;

                if ($validated['jumlah'] > $sisa) {
                    throw new \RuntimeException(
                        'Jumlah pembayaran melebihi sisa tagihan.'
                    );
                }

                $pembayaranPertama = $sudahDibayar <= 0;

                $minimalDp = $pembayaranPertama
                    ? $this->hitungMinimalPembayaran($invoice, $sisa)
                    : 1;

                if ($validated['jumlah'] < $minimalDp) {
                    throw new \RuntimeException(
                        'Jumlah pembayaran pertama belum memenuhi persentase DP yang ditetapkan pengelola.'
                    );
                }

                $jenis = $pembayaranPertama
                    ? 'dp'
                    : 'pelunasan';

                Payment::create([
                    'invoice_id' => $invoice->id,
                    'client_user_id' => $clientUser->id,
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'jumlah' => $validated['jumlah'],
                    'jenis_pembayaran' => $jenis,
                    'bukti_pembayaran' => $buktiPath,
                    'status' => 'pending',
                    'tanggal_bayar' => now(),
                ]);

                if ($clientUser->user_id) {
                    Notification::create([
                        'client_id' => $invoice->client_id,
                        'user_id' => $clientUser->user_id,
                        'tipe_notifikasi' => 'pembayaran',
                        'pesan' => 'Pembayaran Anda telah dikirim dan menunggu verifikasi admin.',
                        'status_baca' => 0,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            // Hapus bukti yang sudah terunggah karena pembayaran ditolak.
            if ($buktiPath && is_file(public_path($buktiPath))) {
                @unlink(public_path($buktiPath));
            }

            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('penghuni.pembayaran')
            ->with(
                'success',
                'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.'
            );
    }

    /**
     * Hitung minimal pembayaran (persentase DP dari total tagihan).
     */
    private function hitungMinimalPembayaran(
        Invoice $invoice,
        float|int $sisa
    ): int {
        $persentaseDp = (float) (
            Client::whereKey($invoice->client_id)
                ->value('persentase_dp') ?? 30
        );

        $minimal = (int) ceil(
            (float) $invoice->jumlah * $persentaseDp / 100
        );

        return min((int) $sisa, $minimal);
    }

    // Pastikan tagihan benar-benar milik penghuni yang sedang login.
    private function authorizeInvoice(Invoice $invoice)
    {
        $clientUser = $this->currentPenghuni();

        $invoice->loadMissing('contract');

        abort_unless(
            $invoice->contract &&
            (int) $invoice->contract->client_user_id === (int) $clientUser->id &&
            (int) $invoice->contract->client_id === (int) $invoice->client_id,
            403
        );

        return $clientUser;
    }
}
