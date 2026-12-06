<?php

namespace App\Http\Controllers;

use App\Models\ClientUser;
use App\Models\Contract;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContractController extends Controller
{
    public function index()
    {
        $contracts = Contract::whereHas('room.property')
            ->with(['room.property', 'user.user', 'invoices'])
            ->latest()
            ->get();

        return view('admin.contracts.index', compact('contracts'));
    }

    public function create()
    {
        $rooms = Room::where('status', 'tersedia')
            ->with('property')
            ->get();

        $users = ClientUser::with('user')->get();

        return view('admin.contracts.create', compact('rooms', 'users'));
    }

    public function store(Request $request)
    {
        $maxStartDate = now()->addDays(30)->toDateString();

        $validated = $request->validate([
            'room_id'        => 'required|exists:rooms,id',
            'client_user_id' => 'required|exists:client_users,id',
            'start_date'     => "required|date|before_or_equal:{$maxStartDate}",
            'end_date'       => 'required|date|after:start_date',
            'status'         => 'required|in:menunggu,aktif,selesai,dibatalkan',
        ], [
            'start_date.before_or_equal' => 'Tanggal mulai sewa maksimal 30 hari dari hari ini (' . now()->addDays(30)->format('d M Y') . ').',
            'end_date.after'             => 'Tanggal selesai sewa harus setelah tanggal mulai sewa.',
        ]);

        // Validasi batas maksimal durasi sewa (maksimal 12 bulan)
        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);
        if ($start->diffInMonths($end) > 12) {
            return back()
                ->withInput()
                ->withErrors(['end_date' => 'Durasi penyewaan maksimal adalah 12 bulan dari tanggal mulai.']);
        }

        try {
            DB::transaction(function () use ($validated) {
                $room = Room::with('property')
                    ->lockForUpdate()
                    ->findOrFail($validated['room_id']);

                if (!$room->property) {
                    throw new \RuntimeException('Properti kamar tidak ditemukan.');
                }

                if (
                    in_array($validated['status'], ['menunggu', 'aktif'])
                    && $room->status !== 'tersedia'
                ) {
                    throw new \RuntimeException(
                        "Kamar {$room->nomor_kamar} sedang tidak tersedia (status saat ini: {$room->status})."
                    );
                }

                $validated['client_id'] = $room->property->client_id;
                $validated['harga_sewa'] = $room->harga;

                Contract::create($validated);

                // Sinkronisasi status kamar secara otomatis
                $room->syncStatusFromContracts();
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.contracts.index')
            ->with('success', 'Kontrak sewa berhasil dibuat dan status kamar telah diperbarui otomatis!');
    }

    public function edit(Contract $contract)
    {
        if (in_array($contract->status, [
            'aktif',
            'selesai',
            'dibatalkan'
        ])) {
            return redirect()->route('admin.contracts.index')
                ->with('error', 'Kontrak ini tidak dapat diedit langsung.');
        }

        $rooms = Room::with('property')->get();
        $users = ClientUser::with('user')->get();

        return view('admin.contracts.edit', compact(
            'contract',
            'rooms',
            'users'
        ));
    }

    public function update(Request $request, Contract $contract)
    {
        if ($contract->status !== 'menunggu') {
            return back()->with('error', 'Kontrak tidak dapat diedit.');
        }

        $validated = $request->validate([
            'room_id'        => 'required|exists:rooms,id',
            'client_user_id' => 'required|exists:client_users,id',
            'start_date'     => 'required|date',
            'end_date'       => 'required|date|after:start_date',
        ], [
            'end_date.after' => 'Tanggal selesai sewa harus setelah tanggal mulai sewa.',
        ]);

        // Validasi batas maksimal durasi sewa (maksimal 12 bulan)
        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);
        if ($start->diffInMonths($end) > 12) {
            return back()
                ->withInput()
                ->withErrors(['end_date' => 'Durasi penyewaan maksimal adalah 12 bulan dari tanggal mulai.']);
        }

        try {
            DB::transaction(function () use ($validated, $contract) {
                $locked = Contract::whereKey($contract->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$locked->canBeEditedByTenant()) {
                    throw new \RuntimeException('Kontrak sudah tidak dapat diubah.');
                }

                $oldRoom = Room::whereKey($locked->room_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $newRoom = Room::with('property')
                    ->lockForUpdate()
                    ->findOrFail($validated['room_id']);

                if ($oldRoom->id != $newRoom->id && $newRoom->status !== 'tersedia') {
                    throw new \RuntimeException(
                        "Kamar {$newRoom->nomor_kamar} sedang tidak tersedia (status saat ini: {$newRoom->status})."
                    );
                }

                if (!$newRoom->property) {
                    throw new \RuntimeException('Properti kamar tidak ditemukan.');
                }

                $locked->update([
                    'room_id'        => $newRoom->id,
                    'client_user_id' => $validated['client_user_id'],
                    'client_id'      => $newRoom->property->client_id,
                    'start_date'     => $validated['start_date'],
                    'end_date'       => $validated['end_date'],
                    'harga_sewa'     => $newRoom->harga,
                ]);

                // Sinkronisasi status kamar lama (jika pindah kamar) dan kamar baru
                if ($oldRoom->id != $newRoom->id) {
                    $oldRoom->syncStatusFromContracts();
                }

                $newRoom->syncStatusFromContracts();
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.contracts.index')
            ->with('success', 'Data kontrak sewa berhasil diperbarui dan status kamar telah disinkronkan!');
    }

    public function destroy(Contract $contract)
    {
        if ($contract->status === 'aktif') {
            return back()->with(
                'error',
                'Kontrak aktif tidak dapat dihapus. Selesaikan atau batalkan kontrak terlebih dahulu.'
            );
        }

        try {
            DB::transaction(function () use ($contract) {
                $locked = Contract::whereKey($contract->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Lindungi riwayat pembayaran yang sudah diverifikasi.
                $hasVerifiedPayment = $locked->invoices()
                    ->whereHas('payments', function ($query) {
                        $query->where('status', 'diverifikasi');
                    })->exists();

                if ($hasVerifiedPayment) {
                    throw new \RuntimeException(
                        'Kontrak memiliki pembayaran terverifikasi. Data tidak boleh dihapus agar riwayat keuangan tetap aman.'
                    );
                }

                $roomId = $locked->room_id;

                // Hapus file bukti pembayaran yang belum diverifikasi.
                $proofs = $locked->invoices()
                    ->with('payments')
                    ->get()
                    ->flatMap(fn ($invoice) => $invoice->payments)
                    ->pluck('bukti_pembayaran')
                    ->filter();

                foreach ($proofs as $proof) {
                    $path = public_path($proof);

                    if (is_file($path)) {
                        @unlink($path);
                    }
                }

                // Relasi invoice/payment/extension menggunakan FK cascade.
                $locked->delete();

                $roomHasOtherCurrentContract = Contract::where('room_id', $roomId)
                    ->whereIn('status', ['menunggu', 'aktif'])
                    ->exists();

                if (!$roomHasOtherCurrentContract) {
                    // syncStatusFromContracts() menjaga kamar berstatus 'perbaikan'
                    Room::find($roomId)?->syncStatusFromContracts();
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.contracts.index')
            ->with(
                'success',
                'Kontrak dan tagihan yang belum memiliki pembayaran terverifikasi berhasil dihapus.'
            );
    }
}
