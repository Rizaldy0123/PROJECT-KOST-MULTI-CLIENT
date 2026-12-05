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
            ->with(['room.property', 'user.user'])
            ->latest()
            ->get();

        return view('admin.contracts.index', compact('contracts'));
    }

    public function create()
    {
        $rooms = Room::where('status', 'tersedia')->with('property')->get();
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
            'status'         => 'required|in:aktif,selesai,dibatalkan',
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

        $room = Room::with('property')->findOrFail($validated['room_id']);

        if ($validated['status'] === 'aktif' && $room->status !== 'tersedia') {
            return back()
                ->withInput()
                ->with('error', "Kamar {$room->nomor_kamar} sedang tidak tersedia (status saat ini: {$room->status}).");
        }

        DB::transaction(function () use ($validated, $room) {
            $validated['client_id'] = $room->property->client_id ?? 1;

            Contract::create($validated);

            // Sinkronisasi status kamar secara otomatis
            $room->syncStatusFromContracts();
        });

        return redirect()->route('admin.contracts.index')
            ->with('success', 'Kontrak sewa berhasil dibuat dan status kamar telah diperbarui otomatis!');
    }

    public function edit(Contract $contract)
    {
        $rooms = Room::with('property')->get();
        $users = ClientUser::with('user')->get();

        return view('admin.contracts.edit', compact('contract', 'rooms', 'users'));
    }

    public function update(Request $request, Contract $contract)
    {
        $validated = $request->validate([
            'room_id'        => 'required|exists:rooms,id',
            'client_user_id' => 'required|exists:client_users,id',
            'start_date'     => 'required|date',
            'end_date'       => 'required|date|after:start_date',
            'status'         => 'required|in:aktif,selesai,dibatalkan',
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

        $oldRoomId = $contract->room_id;
        $newRoom = Room::with('property')->findOrFail($validated['room_id']);

        // Jika pindah ke kamar baru dengan status aktif, pastikan kamar baru tersedia
        if ($oldRoomId != $newRoom->id && $validated['status'] === 'aktif' && $newRoom->status !== 'tersedia') {
            return back()
                ->withInput()
                ->with('error', "Kamar {$newRoom->nomor_kamar} sedang tidak tersedia (status saat ini: {$newRoom->status}).");
        }

        DB::transaction(function () use ($validated, $contract, $oldRoomId, $newRoom) {
            $validated['client_id'] = $newRoom->property->client_id ?? 1;

            $contract->update($validated);

            // Sinkronisasi otomatis status kamar lama (jika pindah kamar) dan kamar saat ini
            if ($oldRoomId && $oldRoomId != $newRoom->id) {
                $oldRoom = Room::find($oldRoomId);
                $oldRoom?->syncStatusFromContracts();
            }

            $newRoom->syncStatusFromContracts();
        });

        return redirect()->route('admin.contracts.index')
            ->with('success', 'Data kontrak sewa berhasil diperbarui dan status kamar telah disinkronkan!');
    }

    public function destroy(Contract $contract)
    {
        DB::transaction(function () use ($contract) {
            $room = $contract->room;

            $contract->delete();

            // Sinkronisasi status kamar secara otomatis setelah kontrak dihapus
            $room?->syncStatusFromContracts();
        });

        return redirect()->route('admin.contracts.index')
            ->with('success', 'Kontrak sewa berhasil dihapus dan status kamar telah diperbarui otomatis!');
    }
}