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

    // Halaman Form Pemesanan (satu atau beberapa kamar sekaligus)
    public function create(Request $request)
    {
        $clientUser = $this->currentPenghuni();

        // Ambil semua kamar tersedia pada tenant penghuni.
        $rooms = Room::where('status', 'tersedia')
            ->whereHas('property', function ($query) use ($clientUser) {
                $query->where('status', 'aktif')
                    ->where('client_id', $clientUser->client_id);
            })
            ->with(['property', 'roomType', 'photos'])
            ->orderBy('harga')
            ->get();

        if ($rooms->isEmpty()) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Belum ada kamar yang tersedia.');
        }

        return view('penghuni.sewa.create', [
            'user'           => Auth::user(),
            'rooms'          => $rooms,
            // Kamar yang dipilih dari halaman detail kamar (?room_id=...)
            'selectedRoomId' => $request->query('room_id'),
            'minStartDate'   => now()->toDateString(),
            'maxStartDate'   => now()->addDays(30)->toDateString(),
        ]);
    }

    // Proses Simpan Pengajuan Sewa (status "menunggu" sampai pembayaran diverifikasi)
    public function store(Request $request)
    {
        $maxStartDate = now()->addDays(30)->toDateString();

        $validated = $request->validate([
            'room_ids'     => 'required|array|min:1',
            'room_ids.*'   => 'required|integer|distinct|exists:rooms,id',
            'start_date'   => "required|date|after_or_equal:today|before_or_equal:{$maxStartDate}",
            'durasi_bulan' => 'required|integer|min:1|max:12',
        ], [
            'room_ids.required'          => 'Silakan pilih minimal satu unit kamar.',
            'room_ids.min'               => 'Silakan pilih minimal satu unit kamar.',
            'start_date.required'        => 'Tanggal mulai sewa wajib diisi.',
            'start_date.after_or_equal'  => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',
            'start_date.before_or_equal' => 'Tanggal mulai sewa maksimal 30 hari dari hari ini (' . now()->addDays(30)->format('d M Y') . ').',
            'durasi_bulan.required'      => 'Durasi sewa wajib diisi.',
            'durasi_bulan.min'           => 'Durasi sewa minimal 1 bulan.',
            'durasi_bulan.max'           => 'Durasi penyewaan maksimal adalah 12 bulan.',
        ]);

        $clientUser = $this->currentPenghuni();

        $durasi = (int) $validated['durasi_bulan'];
        $start = Carbon::parse($validated['start_date']);
        $end = $start->copy()->addMonths($durasi);

        try {
            DB::transaction(function () use ($validated, $clientUser, $start, $end, $durasi) {
                $roomIds = $validated['room_ids'];

                // Kunci seluruh kamar agar tidak dipesan bersamaan oleh penghuni lain.
                $rooms = Room::with('property')
                    ->whereIn('id', $roomIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($rooms->count() !== count($roomIds)) {
                    throw new \RuntimeException('Ada kamar yang tidak ditemukan.');
                }

                foreach ($rooms as $room) {
                    // Pastikan kamar masih tersedia.
                    if ($room->status !== 'tersedia') {
                        throw new \RuntimeException("Kamar {$room->nomor_kamar} sudah tidak tersedia.");
                    }

                    // Pastikan kamar milik tenant penghuni.
                    if (
                        !$room->property ||
                        $room->property->client_id != $clientUser->client_id ||
                        $room->property->status !== 'aktif'
                    ) {
                        throw new \RuntimeException('Kamar tidak termasuk properti yang tersedia untuk akun Anda.');
                    }

                    // Cegah kontrak ganda pada kamar yang sama.
                    $alreadyBooked = Contract::where('client_user_id', $clientUser->id)
                        ->where('room_id', $room->id)
                        ->whereIn('status', ['menunggu', 'aktif'])
                        ->exists();

                    if ($alreadyBooked) {
                        throw new \RuntimeException("Anda sudah memiliki kontrak untuk kamar {$room->nomor_kamar}.");
                    }
                }

                // Satu kontrak dan satu tagihan untuk setiap kamar.
                foreach ($rooms as $room) {
                    $contract = Contract::create([
                        'room_id'        => $room->id,
                        'client_id'      => $room->property->client_id,
                        'client_user_id' => $clientUser->id,
                        'start_date'     => $start->toDateString(),
                        'end_date'       => $end->toDateString(),
                        'harga_sewa'     => $room->harga,
                        'status'         => 'menunggu',
                    ]);

                    $invoice = Invoice::create([
                        'client_id'           => $room->property->client_id,
                        'room_assignment_id'  => $contract->id,
                        'jenis_tagihan'       => 'sewa',
                        'jumlah'              => (float) $room->harga * $durasi,
                        'tanggal_jatuh_tempo' => $start->copy()->addDays(7)->toDateString(),
                        'status'              => 'belum_bayar',
                    ]);

                    // Tandai kamar sebagai terisi/dipesan (menunggu pembayaran).
                    $room->syncStatusFromContracts();

                    if ($clientUser->user_id) {
                        $nominal = number_format($invoice->jumlah, 0, ',', '.');

                        Notification::create([
                            'client_id'       => $room->property->client_id,
                            'user_id'         => $clientUser->user_id,
                            'tipe_notifikasi' => 'tagihan',
                            'pesan'           => "Tagihan kamar {$room->nomor_kamar} ({$durasi} bulan) sebesar Rp {$nominal} telah diterbitkan.",
                            'status_baca'     => 0,
                        ]);
                    }
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('penghuni.tagihan')
            ->with(
                'success',
                count($validated['room_ids']) . ' kamar berhasil diajukan. Silakan selesaikan pembayaran tagihan Anda.'
            );
    }

    // Halaman Edit Kontrak Sewa Penghuni
    public function edit(Contract $contract)
    {
        $this->authorizeContract($contract);

        if (!$contract->canBeEditedByTenant()) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Kontrak tidak dapat diedit karena statusnya tidak memenuhi syarat.');
        }

        return view('penghuni.sewa.edit', [
            'user'         => Auth::user(),
            'contract'     => $contract->load(['room.property', 'room.roomType']),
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

        $start = Carbon::parse($validated['start_date']);
        $durasi = (int) $validated['durasi_bulan'];
        $end = $start->copy()->addMonths($durasi);

        DB::transaction(function () use ($contract, $start, $end, $durasi) {
            $locked = Contract::whereKey($contract->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$locked->canBeEditedByTenant()) {
                abort(403, 'Kontrak tidak lagi dapat diedit.');
            }

            $room = Room::findOrFail($locked->room_id);
            $harga = $locked->harga_sewa ?? $room->harga;

            $locked->update([
                'start_date' => $start->toDateString(),
                'end_date'   => $end->toDateString(),
                'harga_sewa' => $harga,
            ]);

            // Hitung ulang tagihan sewa awal (bukan tagihan perpanjangan)
            $invoice = $locked->invoices()
                ->whereNull('contract_extension_id')
                ->first();

            if ($invoice) {
                $invoice->update([
                    'jumlah'              => $harga * $durasi,
                    'tanggal_jatuh_tempo' => $start->copy()->addDays(7)->toDateString(),
                    'status'              => 'belum_bayar',
                ]);
            }
        });

        return redirect()->route('penghuni.dashboard')
            ->with('success', 'Data penyewaan kamar berhasil diperbarui.');
    }

    // Pembatalan Sewa oleh Penghuni & Sinkronisasi Otomatis Status Kamar
    public function destroy(Contract $contract)
    {
        $this->authorizeContract($contract);

        if ($contract->status !== 'menunggu') {
            return back()->with(
                'error',
                'Hanya kontrak yang masih menunggu yang dapat dibatalkan melalui fitur ini.'
            );
        }

        DB::transaction(function () use ($contract) {
            $locked = Contract::whereKey($contract->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$locked->canBeEditedByTenant()) {
                abort(403, 'Kontrak sudah tidak dapat dibatalkan.');
            }

            // Batalkan tagihan yang belum dibayar
            $locked->invoices()
                ->where('status', 'belum_bayar')
                ->update(['status' => 'dibatalkan']);

            $locked->update(['status' => 'dibatalkan']);

            // Kembalikan status kamar jika tidak ada kontrak berjalan lain
            Room::whereKey($locked->room_id)
                ->lockForUpdate()
                ->first()
                ?->syncStatusFromContracts();
        });

        return redirect()->route('penghuni.dashboard')
            ->with('success', 'Pengajuan sewa berhasil dibatalkan dan status kamar kembali tersedia.');
    }

    // Pastikan kontrak milik penghuni yang sedang login
    private function authorizeContract(Contract $contract): void
    {
        $clientUser = $this->currentPenghuni();

        abort_unless(
            (int) $contract->client_user_id === (int) $clientUser->id,
            403
        );
    }
}
