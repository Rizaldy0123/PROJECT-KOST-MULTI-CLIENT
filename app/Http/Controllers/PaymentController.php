<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Commission;
use App\Models\Contract;
use App\Models\ContractExtension;
use App\Models\Client;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with([
            'invoice.contract.room.property',
            'invoice.contract.user.user',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $numericId = preg_replace('/[^0-9]/', '', $search);

            $query->where(function ($q) use ($search, $numericId) {
                if ($numericId !== '') {
                    $q->where('id', (int) $numericId);
                }

                $q->orWhereHas(
                    'invoice.contract.user.user',
                    function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%")
                            ->orWhere('nama', 'like', "%{$search}%");
                    }
                );
            });
        }

        $payments = $query->orderByDesc('id')->get();

        return view('admin.payments.index', compact('payments'));
    }

    public function receipt(Payment $payment)
    {
        $payment->load([
            'invoice.contract.room.property',
            'invoice.contract.user.user',
        ]);

        return view('admin.payments.receipt', compact('payment'));
    }

    public function create()
    {
        $invoices = Invoice::whereIn('status', [
            'belum_bayar',
            'sebagian',
        ])
            ->with([
                'contract.room.property',
                'contract.user.user',
            ])
            ->orderByDesc('id')
            ->get();

        return view('admin.payments.create', compact('invoices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|string|max:50',
            'bukti_transfer' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'catatan' => 'nullable|string|max:500',
        ]);

        try {
            DB::transaction(function () use ($request, $validated) {
                $invoice = Invoice::whereKey($validated['invoice_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($invoice->status === 'lunas') {
                    throw new \RuntimeException('Tagihan sudah lunas.');
                }

                $sudahDibayar = (float) $invoice->payments()
                    ->where('status', 'diverifikasi')
                    ->sum('jumlah');

                $menunggu = (float) $invoice->payments()
                    ->where('status', 'pending')
                    ->sum('jumlah');

                if ($menunggu > 0) {
                    throw new \RuntimeException(
                        'Masih ada pembayaran yang menunggu verifikasi admin.'
                    );
                }

                $sisa = (float) $invoice->jumlah
                    - (float) $sudahDibayar
                    - (float) $menunggu;

                if ($validated['jumlah_bayar'] > $sisa) {
                    throw new \RuntimeException(
                        'Jumlah pembayaran melebihi sisa tagihan.'
                    );
                }

                $persentaseDp = (float) (
                    Client::whereKey($invoice->client_id)
                        ->value('persentase_dp') ?? 30
                );

                $minimalPembayaran = $sudahDibayar <= 0
                    ? min(
                        $sisa,
                        (int) ceil(
                            (float) $invoice->jumlah *
                            $persentaseDp / 100
                        )
                    )
                    : 1;

                if (
                    (float) $validated['jumlah_bayar'] <
                    $minimalPembayaran
                ) {
                    throw new \RuntimeException(
                        'Pembayaran pertama minimal sebesar persentase DP yang ditetapkan pengelola.'
                    );
                }

                $contract = $invoice->contract;

                if (!$contract) {
                    throw new \RuntimeException(
                        'Kontrak untuk tagihan tidak ditemukan.'
                    );
                }

                $buktiPath = null;

                if ($request->hasFile('bukti_transfer')) {
                    $file = $request->file('bukti_transfer');

                    $filename = time() . '_' .
                        uniqid() . '.' .
                        $file->getClientOriginalExtension();

                    $file->move(
                        public_path('uploads/payments'),
                        $filename
                    );

                    $buktiPath = 'uploads/payments/' . $filename;
                }

                Payment::create([
                    'invoice_id' => $invoice->id,
                    'client_user_id' => $contract->client_user_id,
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'jumlah' => $validated['jumlah_bayar'],
                    'jenis_pembayaran' => $sudahDibayar <= 0
                        ? 'dp'
                        : 'pelunasan',
                    'bukti_pembayaran' => $buktiPath,
                    'status' => 'pending',
                    'tanggal_bayar' => $validated['tanggal_bayar'],
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.payments.index')
            ->with('success', 'Pembayaran berhasil dicatat dan menunggu verifikasi.');
    }

    public function verify(Payment $payment)
    {
        try {
            DB::transaction(function () use ($payment) {
                $payment = Payment::whereKey($payment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($payment->status !== 'pending') {
                    throw new \RuntimeException(
                        'Pembayaran sudah pernah diproses.'
                    );
                }

                $invoice = Invoice::whereKey($payment->invoice_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $sudahDibayar = (float) $invoice->payments()
                    ->where('status', 'diverifikasi')
                    ->sum('jumlah');

                if (
                    $sudahDibayar + (float) $payment->jumlah >
                    (float) $invoice->jumlah
                ) {
                    throw new \RuntimeException(
                        'Total pembayaran melebihi tagihan.'
                    );
                }

                $payment->update([
                    'status' => 'diverifikasi',
                ]);

                $totalDibayar = $sudahDibayar +
                    (float) $payment->jumlah;

                $lunas = $totalDibayar >=
                    (float) $invoice->jumlah;

                $invoice->update([
                    'status' => $lunas ? 'lunas' : 'sebagian',
                ]);

                $contract = Contract::whereKey(
                    $invoice->room_assignment_id
                )->lockForUpdate()->firstOrFail();

                // Pembayaran sewa awal.
                if (
                    $lunas &&
                    !$invoice->contract_extension_id
                ) {
                    if ($contract->status === 'menunggu') {
                        $contract->update([
                            'status' => 'aktif',
                        ]);

                        Room::whereKey($contract->room_id)
                            ->update(['status' => 'terisi']);
                    }
                }

                // Pembayaran perpanjangan.
                if (
                    $lunas &&
                    $invoice->contract_extension_id
                ) {
                    $extension = ContractExtension::whereKey(
                        $invoice->contract_extension_id
                    )->lockForUpdate()->firstOrFail();

                    if (
                        $extension->status !== 'menunggu_pembayaran'
                    ) {
                        throw new \RuntimeException(
                            'Status perpanjangan tidak valid.'
                        );
                    }

                    if (
                        $contract->status !== 'aktif' ||
                        $contract->end_date->toDateString() !==
                        $extension->tanggal_akhir_lama->toDateString()
                    ) {
                        throw new \RuntimeException(
                            'Tanggal kontrak berubah. Periksa pengajuan perpanjangan.'
                        );
                    }

                    $contract->update([
                        'end_date' => $extension->tanggal_akhir_baru,
                    ]);

                    $extension->update([
                        'status' => 'disetujui',
                    ]);
                }

                // Pencatatan komisi.
                $client = Client::findOrFail($invoice->client_id);

                Commission::firstOrCreate(
                    ['payment_id' => $payment->id],
                    [
                        'client_id' => $invoice->client_id,
                        'contract_id' => $contract->id,
                        'persentase' => $client->persentase_komisi,
                        'jumlah_komisi' => round(
                            (float) $payment->jumlah *
                            (float) $client->persentase_komisi / 100,
                            2
                        ),
                    ]
                );

                // Notifikasi penghuni.
                $clientUser = $contract->user;

                if ($clientUser && $clientUser->user_id) {
                    Notification::create([
                        'client_id' => $invoice->client_id,
                        'user_id' => $clientUser->user_id,
                        'tipe_notifikasi' => 'pembayaran',
                        'pesan' => $lunas
                            ? 'Pembayaran berhasil diverifikasi. Tagihan telah lunas.'
                            : 'Pembayaran berhasil diverifikasi. Masih terdapat sisa tagihan.',
                        'status_baca' => 0,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with(
            'success',
            'Pembayaran berhasil diverifikasi.'
        );
    }

    public function reject(Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with(
                'error',
                'Pembayaran sudah pernah diproses.'
            );
        }

        $payment->update([
            'status' => 'ditolak',
        ]);

        return back()->with(
            'success',
            'Pembayaran berhasil ditolak.'
        );
    }

    public function destroy(Payment $payment)
    {
        if ($payment->status === 'diverifikasi') {
            return back()->with(
                'error',
                'Pembayaran yang sudah diverifikasi tidak dapat dihapus melalui fitur ini.'
            );
        }

        DB::transaction(function () use ($payment) {
            $payment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status === 'diverifikasi') {
                throw new \RuntimeException(
                    'Pembayaran terverifikasi tidak dapat dihapus.'
                );
            }

            $payment->delete();

            $invoice = Invoice::whereKey($payment->invoice_id)
                ->lockForUpdate()
                ->first();

            if ($invoice) {
                $total = $invoice->payments()
                    ->where('status', 'diverifikasi')
                    ->sum('jumlah');

                $invoice->update([
                    'status' => $total >= $invoice->jumlah
                        ? 'lunas'
                        : ($total > 0 ? 'sebagian' : 'belum_bayar'),
                ]);
            }
        });

        if (
            $payment->bukti_pembayaran &&
            file_exists(public_path($payment->bukti_pembayaran))
        ) {
            unlink(public_path($payment->bukti_pembayaran));
        }

        return redirect()->route('admin.payments.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
