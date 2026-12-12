<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceTicket;
use App\Models\Room;
use App\Models\ClientUser;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class MaintenanceController extends Controller
{
    public function index()
    {
        $tickets = MaintenanceTicket::with(['room.property', 'pelapor'])
            ->orderBy('tanggal_lapor', 'desc')
            ->get();

        return view('admin.maintenance.index', compact('tickets'));
    }

    public function create()
    {
        $rooms = Room::with('property')->get();
        $users = ClientUser::with('user')->get();

        return view('admin.maintenance.create', compact('rooms', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'    => 'required|exists:rooms,id',
            'pelapor_id' => 'required|exists:client_users,id',
            'judul'      => 'required|string|max:100',
            'deskripsi'  => 'required|string|max:500',
            'status'     => 'required|in:diajukan,diproses,selesai,ditolak',
        ], [
            'room_id.required'    => 'Kamar wajib dipilih.',
            'room_id.exists'      => 'Kamar yang dipilih tidak ditemukan.',

            'pelapor_id.required' => 'Pelapor wajib dipilih.',
            'pelapor_id.exists'   => 'Data pelapor yang dipilih tidak ditemukan.',

            'judul.required'      => 'Judul perbaikan wajib diisi.',
            'judul.string'        => 'Judul perbaikan harus berupa teks.',
            'judul.max'           => 'Judul perbaikan maksimal 100 karakter.',

            'deskripsi.required'  => 'Deskripsi kerusakan wajib diisi.',
            'deskripsi.string'    => 'Deskripsi kerusakan harus berupa teks.',
            'deskripsi.max'       => 'Deskripsi kerusakan maksimal 500 karakter.',

            'status.required'     => 'Status perbaikan wajib dipilih.',
            'status.in'           => 'Status perbaikan yang dipilih tidak valid.',
        ]);

        // Ambil client_id otomatis dari properti kamar
        $room = Room::with('property')->findOrFail($validated['room_id']);
        $validated['client_id'] = $room->property->client_id ?? 1;

        // Set tanggal pelaporan
        $validated['tanggal_lapor'] = Carbon::now();

        MaintenanceTicket::create($validated);

        return redirect()->route('admin.maintenance.index')
            ->with('success', 'Tiket perbaikan berhasil dibuat!');
    }

    public function edit(MaintenanceTicket $maintenance)
    {
        $rooms = Room::with('property')->get();
        $users = ClientUser::with('user')->get();

        return view('admin.maintenance.edit', compact('maintenance', 'rooms', 'users'));
    }


    public function update(Request $request, MaintenanceTicket $maintenance)
    {
        $validated = $request->validate([
            'room_id'    => 'required|exists:rooms,id',
            'pelapor_id' => 'required|exists:client_users,id',
            'judul'      => 'required|string|max:100',
            'deskripsi'  => 'required|string|max:500',
            'status'     => 'required|in:diajukan,diproses,selesai,ditolak',
        ], [
            'room_id.required'    => 'Kamar wajib dipilih.',
            'room_id.exists'      => 'Kamar yang dipilih tidak ditemukan.',
            'pelapor_id.required' => 'Pelapor wajib dipilih.',
            'pelapor_id.exists'   => 'Data pelapor yang dipilih tidak ditemukan.',
            'judul.required'      => 'Judul perbaikan wajib diisi.',
            'judul.string'        => 'Judul perbaikan harus berupa teks.',
            'judul.max'           => 'Judul perbaikan maksimal 100 karakter.',
            'deskripsi.required'  => 'Deskripsi kerusakan wajib diisi.',
            'deskripsi.string'    => 'Deskripsi kerusakan harus berupa teks.',
            'deskripsi.max'       => 'Deskripsi kerusakan maksimal 500 karakter.',
            'status.required'     => 'Status perbaikan wajib dipilih.',
            'status.in'           => 'Status perbaikan yang dipilih tidak valid.',
        ]);

        $statusLama = $maintenance->status;

        $room = Room::with('property')->findOrFail($validated['room_id']);
        $validated['client_id'] = $room->property->client_id ?? 1;

        $maintenance->update($validated);

        // Kirim notifikasi hanya jika status berubah
        if ($statusLama !== $maintenance->status) {
            $penghuni = ClientUser::with('user')
                ->where('id', $maintenance->pelapor_id)
                ->where('client_id', $maintenance->client_id)
                ->first();

            if ($penghuni && $penghuni->user) {
                $user = $penghuni->user;

                $pesan = "Status keluhan pemeliharaan '{$maintenance->judul}' "
                    . "telah diperbarui menjadi: {$maintenance->status}.";

                Notification::create([
                    'client_id' => $maintenance->client_id,
                    'user_id' => $user->id,
                    'tipe_notifikasi' => 'pemeliharaan',
                    'pesan' => $pesan,
                    'status_baca' => 0,
                ]);

                if (!empty($user->email)) {
                    try {
                        Mail::raw($pesan, function ($message) use ($user) {
                            $message->to($user->email)
                                ->subject('Pembaruan Status Pemeliharaan KostWangi');
                        });
                    } catch (\Throwable $e) {
                        Log::error('Gagal mengirim email pemeliharaan kepada penghuni.', [
                            'ticket_id' => $maintenance->id,
                            'email' => $user->email,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            }
        }

        return redirect()->route('admin.maintenance.index')
            ->with('success', 'Status tiket perbaikan berhasil diperbarui!');
    }



    public function destroy(MaintenanceTicket $maintenance)
    {
        $maintenance->delete();

        return redirect()->route('admin.maintenance.index')
            ->with('success', 'Tiket perbaikan berhasil dihapus!');
    }
}
