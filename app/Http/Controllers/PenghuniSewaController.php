<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Room;
use App\Traits\ResolvesPenghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenghuniSewaController extends Controller
{
    use ResolvesPenghuni;

    // FORM SEWA (CREATE)
    public function create(Request $request)
    {
        $clientUser = $this->currentPenghuni();

        if ($this->hasActiveContract($clientUser->id)) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Anda masih memiliki sewa aktif. Batalkan sewa tersebut terlebih dahulu jika ingin menyewa kamar lain.');
        }

        $room = Room::where('status', 'tersedia')
            ->whereHas('property', fn ($q) => $q->where('status', 'aktif'))
            ->with(['property', 'roomType'])
            ->find($request->query('room'));

        if (! $room) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Kamar tidak ditemukan atau sudah tidak tersedia.');
        }

        return view('penghuni.sewa.create', [
            'user' => Auth::user(),
            'room' => $room,
        ]);
    }

    // SIMPAN SEWA (CREATE)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|integer|exists:rooms,id',
            'start_date' => 'required|date|after_or_equal:today',
            'durasi_bulan' => 'required|integer|min:1|max:24',
        ], [
            'room_id.required' => 'Kamar yang akan disewa tidak ditemukan.',
            'room_id.integer' => 'Data kamar tidak valid.',
            'room_id.exists' => 'Kamar yang dipilih tidak ditemukan.',

            'start_date.required' => 'Tanggal mulai sewa wajib diisi.',
            'start_date.date' => 'Tanggal mulai sewa tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',

            'durasi_bulan.required' => 'Durasi sewa wajib diisi.',
            'durasi_bulan.integer' => 'Durasi sewa harus berupa angka bulat.',
            'durasi_bulan.min' => 'Durasi sewa minimal 1 bulan.',
            'durasi_bulan.max' => 'Durasi sewa maksimal 24 bulan.',
        ]);

        $clientUser = $this->currentPenghuni();

        if ($this->hasActiveContract($clientUser->id)) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Anda masih memiliki sewa aktif.');
        }

        $durasi = (int) $validated['durasi_bulan'];
        $start = Carbon::parse($validated['start_date']);
        $end = $start->copy()->addMonths($durasi);

        $result = DB::transaction(function () use (
            $validated,
            $clientUser,
            $start,
            $end,
            $durasi
        ) {
            // Kunci baris kamar untuk mencegah double booking.
            $room = Room::whereHas('property', fn ($q) => $q->where('status', 'aktif'))
                ->where('status', 'tersedia')
                ->lockForUpdate()
                ->find($validated['room_id']);

            if (! $room) {
                return false;
            }

            $room->load('property');

            $contract = Contract::create([
                'room_id' => $room->id,
                'client_id' => $room->property->client_id,
                'client_user_id' => $clientUser->id,
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'status' => 'aktif',
            ]);

            // Buat tagihan awal sesuai durasi sewa.
            $invoice = Invoice::create([
                'client_id' => $room->property->client_id,
                'room_assignment_id' => $contract->id,
                'jenis_tagihan' => 'sewa',
                'jumlah' => $room->harga * $durasi,
                'tanggal_jatuh_tempo' => $start->copy()->addDays(7)->toDateString(),
                'status' => 'belum_bayar',
            ]);

            // Kirim notifikasi tagihan kepada penghuni.
            if ($clientUser->user_id) {
                $nominal = number_format($invoice->jumlah, 0, ',', '.');

                Notification::create([
                    'client_id' => $room->property->client_id,
                    'user_id' => $clientUser->user_id,
                    'tipe_notifikasi' => 'tagihan',
                    'pesan' => "Tagihan sewa kamar sebesar Rp {$nominal} telah diterbitkan. Jatuh tempo: {$invoice->tanggal_jatuh_tempo}.",
                    'status_baca' => 0,
                ]);
            }

            $room->update([
                'status' => 'terisi',
            ]);

            return true;
        });

        if (! $result) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Maaf, kamar tersebut baru saja disewa orang lain atau sudah tidak tersedia.');
        }

        return redirect()->route('penghuni.tagihan')
            ->with('success', 'Kamar berhasil disewa! Silakan cek rincian tagihan Anda di bawah ini.');
    }

    // FORM UBAH SEWA (UPDATE)
    public function edit(Contract $contract)
    {
        $this->authorizeContract($contract);

        if ($contract->status !== 'aktif') {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Hanya sewa yang masih aktif yang dapat diubah.');
        }

        $contract->load(['room.property', 'room.roomType']);

        $durasi = max(1, (int) round(
            Carbon::parse($contract->start_date)->floatDiffInMonths(
                Carbon::parse($contract->end_date)
            )
        ));

        return view('penghuni.sewa.edit', [
            'user' => Auth::user(),
            'contract' => $contract,
            'durasi' => $durasi,
        ]);
    }

    // SIMPAN PERUBAHAN SEWA (UPDATE)
    public function update(Request $request, Contract $contract)
    {
        $this->authorizeContract($contract);

        if ($contract->status !== 'aktif') {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Hanya sewa yang masih aktif yang dapat diubah.');
        }

        $validated = $request->validate([
            'start_date' => 'required|date',
            'durasi_bulan' => 'required|integer|min:1|max:24',
        ], [
            'start_date.required' => 'Tanggal mulai sewa wajib diisi.',
            'start_date.date' => 'Tanggal mulai sewa tidak valid.',

            'durasi_bulan.required' => 'Durasi sewa wajib diisi.',
            'durasi_bulan.integer' => 'Durasi sewa harus berupa angka bulat.',
            'durasi_bulan.min' => 'Durasi sewa minimal 1 bulan.',
            'durasi_bulan.max' => 'Durasi sewa maksimal 24 bulan.',
        ]);

        $start = Carbon::parse($validated['start_date']);
        $end = $start->copy()->addMonths((int) $validated['durasi_bulan']);

        $contract->update([
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
        ]);

        return redirect()->route('penghuni.dashboard')
            ->with('success', 'Data sewa berhasil diperbarui!');
    }

    // BATALKAN SEWA (DELETE)
    public function destroy(Contract $contract)
    {
        $this->authorizeContract($contract);

        if ($contract->status !== 'aktif') {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Sewa ini sudah tidak aktif.');
        }

        DB::transaction(function () use ($contract) {
            $contract->update([
                'status' => 'dibatalkan',
            ]);

            Room::where('id', $contract->room_id)
                ->update([
                    'status' => 'tersedia',
                ]);
        });

        return redirect()->route('penghuni.dashboard')
            ->with('success', 'Sewa berhasil dibatalkan.');
    }

    // PERIKSA SEWA AKTIF
    private function hasActiveContract(int $clientUserId): bool
    {
        return Contract::where('client_user_id', $clientUserId)
            ->where('status', 'aktif')
            ->exists();
    }

    // PASTIKAN KONTRAK MILIK PENGHUNI YANG LOGIN
    private function authorizeContract(Contract $contract): void
    {
        $clientUser = $this->currentPenghuni();

        abort_unless(
            (int) $contract->client_user_id === (int) $clientUser->id,
            403
        );
    }
}
