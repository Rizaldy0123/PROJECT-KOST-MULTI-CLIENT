<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\ContractExtension;
use App\Models\Invoice;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

class AdminContractExtensionController extends Controller
{
    public function index()
    {
        $extensions = ContractExtension::with([
            'contract.room',
            'contract.user.user',
        ])->latest()->get();

        return view(
            'admin.perpanjangan.index',
            compact('extensions')
        );
    }

    public function approve(ContractExtension $extension)
    {
        try {
            DB::transaction(function () use ($extension) {
                $lockedExtension = ContractExtension::whereKey($extension->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedExtension->status !== 'menunggu') {
                    throw new \RuntimeException(
                        'Pengajuan sudah diproses.'
                    );
                }

                $contract = Contract::whereKey(
                    $lockedExtension->contract_id
                )->lockForUpdate()->firstOrFail();

                if (
                    $contract->status !== 'aktif' ||
                    now()->toDateString() >=
                        $lockedExtension->tanggal_akhir_lama->toDateString() ||
                    $contract->end_date->toDateString() !==
                        $lockedExtension->tanggal_akhir_lama->toDateString()
                ) {
                    throw new \RuntimeException(
                        'Kontrak tidak lagi memenuhi syarat perpanjangan.'
                    );
                }

                $existingInvoice = Invoice::where(
                    'contract_extension_id',
                    $lockedExtension->id
                )->exists();

                if ($existingInvoice) {
                    throw new \RuntimeException(
                        'Tagihan untuk pengajuan ini sudah dibuat.'
                    );
                }

                $invoice = Invoice::create([
                    'client_id' => $contract->client_id,
                    'room_assignment_id' => $contract->id,
                    'contract_extension_id' => $lockedExtension->id,
                    'jenis_tagihan' => 'lainnya',
                    'jumlah' => $lockedExtension->total_biaya,
                    'tanggal_jatuh_tempo' => now()
                        ->addDays(7)->toDateString(),
                    'status' => 'belum_bayar',
                ]);

                $lockedExtension->update([
                    'status' => 'menunggu_pembayaran',
                ]);

                $clientUser = $contract->user;

                if ($clientUser && $clientUser->user_id) {
                    $nominal = number_format(
                        $invoice->jumlah,
                        0,
                        ',',
                        '.'
                    );

                    Notification::create([
                        'client_id' => $contract->client_id,
                        'user_id' => $clientUser->user_id,
                        'tipe_notifikasi' => 'tagihan',
                        'pesan' => "Perpanjangan disetujui. Silakan bayar tagihan Rp {$nominal}.",
                        'status_baca' => 0,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with(
            'success',
            'Perpanjangan disetujui dan tagihan berhasil diterbitkan.'
        );
    }

    public function reject(ContractExtension $extension)
    {
        if ($extension->status !== 'menunggu') {
            return back()->with(
                'error',
                'Pengajuan sudah diproses.'
            );
        }

        $extension->update([
            'status' => 'ditolak',
        ]);

        return back()->with(
            'success',
            'Pengajuan perpanjangan berhasil ditolak.'
        );
    }
}
