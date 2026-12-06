<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\ContractExtension;
use App\Traits\ResolvesPenghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ContractExtensionController extends Controller
{
    use ResolvesPenghuni;

    public function create(Contract $contract)
    {
        $clientUser = $this->currentPenghuni();

        abort_unless(
            (int) $contract->client_user_id === (int) $clientUser->id,
            403
        );

        if (!$contract->canBeExtended()) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Kontrak tidak memenuhi syarat perpanjangan.');
        }

        $hasPending = $contract->extensions()
            ->whereIn('status', [
                'menunggu',
                'menunggu_pembayaran'
            ])
            ->exists();

        if ($hasPending) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Masih ada pengajuan perpanjangan yang belum selesai.');
        }

        return view('penghuni.sewa.perpanjangan', [
            'contract' => $contract,
            'user' => $clientUser,
        ]);
    }

    public function store(Request $request, Contract $contract)
    {
        $clientUser = $this->currentPenghuni();

        abort_unless(
            (int) $contract->client_user_id === (int) $clientUser->id,
            403
        );

        $validated = $request->validate([
            'durasi_tambahan' => 'required|integer|min:1|max:24',
        ]);

        try {
            DB::transaction(function () use ($contract, $validated) {
                $locked = Contract::whereKey($contract->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$locked->canBeExtended()) {
                    throw new \RuntimeException(
                        'Kontrak tidak lagi memenuhi syarat perpanjangan.'
                    );
                }

                $hasPending = $locked->extensions()
                    ->whereIn('status', [
                        'menunggu',
                        'menunggu_pembayaran',
                    ])
                    ->exists();

                if ($hasPending) {
                    throw new \RuntimeException(
                        'Masih ada pengajuan perpanjangan yang belum selesai.'
                    );
                }

                $room = $locked->room;

                $hargaBulanan = (float) (
                    $locked->harga_sewa ?? $room?->harga
                );

                if (!$room || $hargaBulanan <= 0) {
                    throw new \RuntimeException(
                        'Harga kamar belum tersedia.'
                    );
                }

                $durasi = (int) $validated['durasi_tambahan'];

                $tanggalLama = Carbon::parse($locked->end_date);

                $tanggalBaru = $tanggalLama->copy()
                    ->addMonths($durasi);

                ContractExtension::create([
                    'contract_id' => $locked->id,
                    'tanggal_akhir_lama' => $tanggalLama->toDateString(),
                    'tanggal_akhir_baru' => $tanggalBaru->toDateString(),
                    'durasi_tambahan' => $durasi,
                    'total_biaya' => $hargaBulanan * $durasi,
                    'status' => 'menunggu',
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('penghuni.dashboard')
            ->with('success', 'Pengajuan perpanjangan berhasil dikirim.');
    }
}
