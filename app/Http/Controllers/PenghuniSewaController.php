<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Room;
use App\Traits\ResolvesPenghuni;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * @method \App\Models\ClientUser currentPenghuni()
 */
class PenghuniSewaController extends Controller
{
    use ResolvesPenghuni;

    // Halaman Detail Kamar (Galeri Foto, Harga, Fasilitas, Status Ketersediaan)
    public function showRoom(Room $room)
    {
        $room->load(['property', 'roomType', 'photos']);

        return view('penghuni.kamar.show', [
            'user' => Auth::user(),
            'room' => $room,
        ]);
    }

    // Halaman Form Pengajuan Sewa Kamar
    public function create(Request $request)
    {
        $clientUser = $this->currentPenghuni();

        // Cek apakah penghuni sudah memiliki kontrak aktif
        $activeContract = Contract::where('client_user_id', $clientUser->id)
            ->where('status', 'aktif')
            ->first();

        if ($activeContract) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Anda sudah memiliki kontrak sewa kamar yang masih aktif.');
        }

        $rooms = Room::where('status', 'tersedia')
            ->whereHas('property', fn ($q) => $q->where('status', 'aktif'))
            ->with(['property', 'roomType', 'photos'])
            ->orderBy('nomor_kamar')
            ->get();

        $selectedRoomId = $request->query('room_id');

        return view('penghuni.sewa.create', [
            'user'           => Auth::user(),
            'rooms'          => $rooms,
            'selectedRoomId' => $selectedRoomId,
            'minStartDate'   => now()->toDateString(),
            'maxStartDate'   => now()->addDays(30)->toDateString(),
        ]);
    }

    // Proses Simpan & Konfirmasi Penyewaan Kamar
    public function store(Request $request)
    {
        $clientUser = $this->currentPenghuni();

        // Cegah penghuni membuat lebih dari satu kontrak aktif
        $hasActive = Contract::where('client_user_id', $clientUser->id)
            ->where('status', 'aktif')
            ->exists();

        if ($hasActive) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Anda masih memiliki kontrak sewa yang aktif.');
        }

        $maxStartDate = now()->addDays(30)->toDateString();

        $validated = $request->validate([
            'room_id'      => 'required|exists:rooms,id',
            'start_date'   => "required|date|after_or_equal:today|before_or_equal:{$maxStartDate}",
            'durasi_bulan' => 'required|integer|min:1|max:12',
        ], [
            'room_id.required'           => 'Silakan pilih unit kamar terlebih dahulu.',
            'start_date.required'        => 'Tanggal mulai sewa wajib diisi.',
            'start_date.after_or_equal'  => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',
            'start_date.before_or_equal' => 'Tanggal mulai sewa maksimal 30 hari dari hari ini (' . now()->addDays(30)->format('d M Y') . ').',
            'durasi_bulan.required'      => 'Durasi sewa wajib diisi.',
            'durasi_bulan.min'           => 'Durasi sewa minimal 1 bulan.',
            'durasi_bulan.max'           => 'Durasi penyewaan maksimal adalah 12 bulan.',
        ]);

        try {
            DB::transaction(function () use ($validated, $clientUser) {
                // Kunci baris kamar agar tidak terjadi double booking bersamaan
                $room = Room::with('property')
                    ->where('id', $validated['room_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($room->status !== 'tersedia') {
                    throw new \RuntimeException('Maaf, kamar ini baru saja disewa oleh penghuni lain.');
                }

                $startDate = Carbon::parse($validated['start_date']);
                $durasi = (int) $validated['durasi_bulan'];
                $endDate = $startDate->copy()->addMonths($durasi);
                $totalTagihan = $room->harga * $durasi;

                // 1. Buat Kontrak Sewa Aktif
                $contract = Contract::create([
                    'client_id'      => $room->property->client_id,
                    'client_user_id' => $clientUser->id,
                    'room_id'        => $room->id,
                    'start_date'     => $startDate->toDateString(),
                    'end_date'       => $endDate->toDateString(),
                    'status'         => 'aktif',
                ]);

                // 2. Terbitkan Tagihan Otomatis
                Invoice::create([
                    'client_id'           => $room->property->client_id,
                    'room_assignment_id'  => $contract->id,
                    'jenis_tagihan'       => 'sewa',
                    'jumlah'              => $totalTagihan,
                    'tanggal_jatuh_tempo' => $startDate->copy()->addDays(7)->toDateString(),
                    'status'              => 'belum_bayar',
                ]);

                // 3. Ubah Status Kamar Otomatis Menjadi Terisi
                $room->update(['status' => 'terisi']);

                // 4. Kirim Notifikasi Konfirmasi ke Penghuni
                if ($clientUser->user_id) {
                    $nominal = number_format($totalTagihan, 0, ',', '.');
                    Notification::create([
                        'client_id'       => $room->property->client_id,
                        'user_id'         => $clientUser->user_id,
                        'tipe_notifikasi' => 'tagihan',
                        'pesan'           => "Sewa Kamar {$room->nomor_kamar} ({$durasi} bulan) berhasil dikonfirmasi. Silakan lunasi tagihan sebesar Rp {$nominal}.",
                        'status_baca'     => 0,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('penghuni.tagihan')
            ->with('success', 'Penyewaan kamar berhasil dikonfirmasi! Silakan selesaikan pembayaran tagihan Anda.');
    }

    // Halaman Edit Kontrak Sewa Penghuni
    public function edit(Contract $contract)
    {
        $this->authorizeContract($contract);
        $contract->load(['room.property', 'room.roomType']);

        return view('penghuni.sewa.edit', [
            'user'         => Auth::user(),
            'contract'     => $contract,
            'minStartDate' => now()->toDateString(),
            'maxStartDate' => now()->addDays(30)->toDateString(),
        ]);
    }

    // Proses Update Tanggal/Durasi Sewa oleh Penghuni
    public function update(Request $request, Contract $contract)
    {
        $this->authorizeContract($contract);

        $maxStartDate = now()->addDays(30)->toDateString();

        $validated = $request->validate([
            'start_date'   => "required|date|after_or_equal:today|before_or_equal:{$maxStartDate}",
            'durasi_bulan' => 'required|integer|min:1|max:12',
        ], [
            'start_date.after_or_equal'  => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',
            'start_date.before_or_equal' => 'Tanggal mulai sewa maksimal 30 hari dari hari ini (' . now()->addDays(30)->format('d M Y') . ').',
            'durasi_bulan.max'           => 'Durasi penyewaan maksimal adalah 12 bulan.',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $durasi = (int) $validated['durasi_bulan'];
        $endDate = $startDate->copy()->addMonths($durasi);

        $contract->update([
            'start_date' => $startDate->toDateString(),
            'end_date'   => $endDate->toDateString(),
        ]);

        // Perbarui nominal tagihan jika masih belum dibayar
        $unpaidInvoice = $contract->invoices()->where('status', 'belum_bayar')->first();
        if ($unpaidInvoice && $contract->room) {
            $unpaidInvoice->update([
                'jumlah'              => $contract->room->harga * $durasi,
                'tanggal_jatuh_tempo' => $startDate->copy()->addDays(7)->toDateString(),
            ]);
        }

        return redirect()->route('penghuni.dashboard')
            ->with('success', 'Data penyewaan kamar berhasil diperbarui.');
    }

    // Pembatalan Sewa oleh Penghuni & Sinkronisasi Otomatis Status Kamar
    public function destroy(Contract $contract)
    {
        $this->authorizeContract($contract);

        DB::transaction(function () use ($contract) {
            $room = $contract->room;

            // Batalkan tagihan yang belum dibayar
            $contract->invoices()
                ->where('status', 'belum_bayar')
                ->update(['status' => 'dibatalkan']);

            $contract->update(['status' => 'selesai']);

            // Kembalikan status kamar secara otomatis jika tidak ada kontrak aktif lain
            if ($room) {
                $room->syncStatusFromContracts();
            }
        });

        return redirect()->route('penghuni.dashboard')
            ->with('success', 'Penyewaan dibatalkan dan status kamar otomatis kembali tersedia.');
    }

    // Pastikan kontrak milik penghuni yang sedang login
    private function authorizeContract(Contract $contract): void
    {
        $clientUser = $this->currentPenghuni();
        abort_unless($contract->client_user_id === $clientUser->id, 403);
    }
}