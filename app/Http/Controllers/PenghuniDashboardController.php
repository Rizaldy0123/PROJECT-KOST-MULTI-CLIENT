<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\MaintenanceTicket;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Room;
use App\Traits\ResolvesPenghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ClientUser;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class PenghuniDashboardController extends Controller
{
    use ResolvesPenghuni;

    public function index(Request $request)
    {
        $user = Auth::user();
        $clientUser = $this->currentPenghuni();

        $contracts = Contract::where('client_user_id', $clientUser->id)
            ->with(['room.property', 'room.roomType'])
            ->latest('id')
            ->get();

        $activeContract = $contracts->firstWhere('status', 'aktif');

        $properties = Property::where('status', 'aktif')
            ->orderBy('nama_properti')
            ->get();

        $rooms = Room::whereHas('property', function ($q) use ($request) {
                $q->where('status', 'aktif');

                if ($request->filled('property_id')) {
                    $q->where('id', $request->property_id);
                }
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $keyword = trim($request->search);
                $query->where(function ($q) use ($keyword) {
                    $q->where('nomor_kamar', 'like', "%{$keyword}%")
                        ->orWhere('fasilitas', 'like', "%{$keyword}%")
                        ->orWhereHas('property', function ($propQuery) use ($keyword) {
                            $propQuery->where('nama_properti', 'like', "%{$keyword}%")
                                ->orWhere('alamat', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('roomType', function ($typeQuery) use ($keyword) {
                            $typeQuery->where('nama_tipe', 'like', "%{$keyword}%")
                                ->orWhere('fasilitas', 'like', "%{$keyword}%");
                        });
                });
            })
            ->when($request->filled('max_harga'), function ($query) use ($request) {
                $query->where('harga', '<=', (int) $request->max_harga);
            })
            ->with(['property.photos', 'roomType', 'photos'])
            ->orderByRaw("CASE WHEN status = 'tersedia' THEN 0 ELSE 1 END")
            ->orderBy('harga')
            ->get();

        return view('penghuni.dashboard', compact(
            'user',
            'clientUser',
            'contracts',
            'activeContract',
            'properties',
            'rooms'
        ));
    }


    public function tagihan()
    {
        $shared = $this->sharedPageData();

        $clientUser = $shared['clientUser'];

        // Ambil semua tagihan dari seluruh kontrak penghuni.
        $invoices = \App\Models\Invoice::whereHas(
            'contract',
            function ($query) use ($clientUser) {
                $query->where(
                    'client_user_id',
                    $clientUser->id
                );
            }
        )
            ->with([
                'contract.room.property',
                'payments',
            ])
            ->latest()
            ->get();

        return view('penghuni.tagihan', array_merge($shared, [
            'invoices' => $invoices,
        ]));
    }

    public function pembayaran()
    {
        $shared = $this->sharedPageData();
        $clientUser = $shared['clientUser'];

        $payments = Payment::with(['invoice.contract.room.property'])
            ->where(function ($q) use ($clientUser) {
                $q->where('client_user_id', $clientUser->id)
                    ->orWhereHas('invoice.contract', function ($sub) use ($clientUser) {
                        $sub->where('client_user_id', $clientUser->id);
                    });
            })
            ->latest('tanggal_bayar')
            ->latest('id')
            ->get();

        return view('penghuni.pembayaran', array_merge($shared, [
            'payments' => $payments,
        ]));
    }

    public function keluhan()
    {
        $shared = $this->sharedPageData();
        $clientUser = $shared['clientUser'];

        $tickets = MaintenanceTicket::where('client_id', $clientUser->client_id)
            ->where('pelapor_id', $clientUser->id)
            ->latest('tanggal_lapor')
            ->get();

        return view('penghuni.keluhan', array_merge($shared, [
            'tickets' => $tickets,
        ]));
    }

    public function notifikasi()
    {
        $shared = $this->sharedPageData();
        $user = $shared['user'];
        $clientUser = $shared['clientUser'];

        $notifications = Notification::where('client_id', $clientUser->client_id)
            ->where('user_id', $user->id)
            ->orderBy('status_baca', 'asc')
            ->latest('created_at')
            ->get();

        return view('penghuni.notifikasi', array_merge($shared, [
            'notifications' => $notifications,
        ]));
    }

    public function bacaNotifikasi($id)
    {
        $shared = $this->sharedPageData();
        $user = $shared['user'];
        $clientUser = $shared['clientUser'];

        $notification = Notification::where('client_id', $clientUser->client_id)
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $notification->update([
            'status_baca' => 1,
        ]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:500',
        ], [
            'judul.required' => 'Judul masalah wajib diisi.',
            'judul.string' => 'Judul masalah harus berupa teks.',
            'judul.max' => 'Judul masalah maksimal 100 karakter.',
            'deskripsi.required' => 'Detail kerusakan wajib diisi.',
            'deskripsi.string' => 'Detail kerusakan harus berupa teks.',
            'deskripsi.max' => 'Detail kerusakan maksimal 500 karakter.',
        ]);

        $clientUser = $this->currentPenghuni();

        $contract = $clientUser->contracts()
            ->where('status', 'aktif')
            ->first();

        if (! $contract) {
            return redirect()
                ->route('penghuni.keluhan')
                ->with('error', 'Anda belum memiliki sewa aktif, sehingga belum bisa mengajukan keluhan.');
        }

        $ticket = MaintenanceTicket::create([
            'client_id' => $clientUser->client_id,
            'room_id' => $contract->room_id,
            'pelapor_id' => $clientUser->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'status' => 'diajukan',
        ]);

        $namaPenghuni = $clientUser->user?->nama ?? 'Penghuni';

        $pesan = "Penghuni {$namaPenghuni} mengajukan keluhan pemeliharaan: {$ticket->judul}.";

        $admins = ClientUser::with('user')
            ->where('client_id', $clientUser->client_id)
            ->where('role', 'admin_client')
            ->where('is_active', 1)
            ->get();

        foreach ($admins as $admin) {
            $adminUser = $admin->user;

            if (! $adminUser) {
                continue;
            }

            Notification::create([
                'client_id' => $clientUser->client_id,
                'user_id' => $adminUser->id,
                'tipe_notifikasi' => 'pemeliharaan',
                'pesan' => $pesan,
                'status_baca' => 0,
            ]);

            if (! empty($adminUser->email)) {
                try {
                    Mail::raw($pesan, function ($message) use ($adminUser) {
                        $message->to($adminUser->email)
                            ->subject('Pengajuan Pemeliharaan KostWangi');
                    });
                } catch (\Throwable $e) {
                    Log::error('Gagal mengirim email pemeliharaan kepada admin.', [
                        'ticket_id' => $ticket->id,
                        'email' => $adminUser->email,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        return redirect()
            ->route('penghuni.keluhan')
            ->with('success', 'Keluhan berhasil diajukan dan admin telah diberi notifikasi!');
    }

    private function activeContract($clientUser): ?Contract
    {
        return $clientUser->contracts()
            ->with(['room.roomType', 'invoices.payments'])
            ->where('status', 'aktif')
            ->latest('id')
            ->first();
    }

    private function sharedPageData(): array
    {
        $user = Auth::user();
        $clientUser = $this->currentPenghuni();
        $contract = $this->activeContract($clientUser);

        $contracts = Contract::where('client_user_id', $clientUser->id)
            ->with(['room.property', 'room.roomType'])
            ->latest('id')
            ->get();

        $properties = Property::where('status', 'aktif')
            ->orderBy('nama_properti')
            ->get();

        return [
            'user' => $user,
            'clientUser' => $clientUser,
            'contract' => $contract,
            'activeContract' => $contract,
            'contracts' => $contracts,
            'properties' => $properties,
            'rooms' => collect(),
        ];
    }
}