<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Contract;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::whereHas('contract.room.property')
            ->with(['contract.room.property', 'contract.user'])
            ->latest()
            ->get();

        return view('admin.invoices.index', compact('invoices'));
    }

    public function create()
    {
        $contracts = Contract::where('status', 'aktif')
            ->with(['room.property', 'user'])
            ->get();

        return view('admin.invoices.create', compact('contracts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_assignment_id' => 'required|exists:contracts,id',
            'jenis_tagihan' => 'required|in:sewa,listrik,air,denda,lainnya',
            'jumlah' => 'required|numeric|min:0',
            'tanggal_jatuh_tempo' => 'required|date',
            'status' => 'required|in:belum_bayar,lunas,terlambat,dibatalkan',
        ]);

        $contract = Contract::with('user.user')
            ->findOrFail($validated['room_assignment_id']);

        $validated['client_id'] = $contract->client_id;

        $invoice = Invoice::create($validated);

        $emailTerkirim = false;

        if ($contract->user && $contract->user->user) {
            $nominal = number_format($invoice->jumlah, 0, ',', '.');

            $pesan = "Tagihan {$invoice->jenis_tagihan} sebesar Rp {$nominal} telah diterbitkan. Jatuh tempo: {$invoice->tanggal_jatuh_tempo}.";

            Notification::create([
                'client_id' => $contract->client_id,
                'user_id' => $contract->user->user_id,
                'tipe_notifikasi' => 'tagihan',
                'pesan' => $pesan,
                'status_baca' => 0,
            ]);

            $emailTerkirim = $this->kirimEmailTagihan(
                $contract,
                $invoice,
                $pesan
            );
        }

        $redirect = redirect()->route('admin.invoices.index');

        if ($emailTerkirim) {
            return $redirect->with(
                'success',
                'Tagihan berhasil dibuat dan email berhasil dikirim!'
            );
        }

        return $redirect->with(
            'success',
            'Tagihan berhasil dibuat. Periksa email penghuni jika email belum terkirim.'
        );
    }

    public function edit(Invoice $invoice)
    {
        $contracts = Contract::with(['room.property', 'user'])->get();

        return view('admin.invoices.edit', compact('invoice', 'contracts'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'room_assignment_id' => 'required|exists:contracts,id',
            'jenis_tagihan' => 'required|in:sewa,listrik,air,denda,lainnya',
            'jumlah' => 'required|numeric|min:0',
            'tanggal_jatuh_tempo' => 'required|date',
            'status' => 'required|in:belum_bayar,lunas,terlambat,dibatalkan',
        ]);

        $contract = Contract::with('user.user')
            ->findOrFail($validated['room_assignment_id']);

        $validated['client_id'] = $contract->client_id;

        $invoice->update($validated);

        $emailTerkirim = false;

        if ($contract->user && $contract->user->user) {
            $nominal = number_format($invoice->jumlah, 0, ',', '.');

            $pesan = "Tagihan {$invoice->jenis_tagihan} (Rp {$nominal}) diperbarui dengan status: {$invoice->status}.";

            Notification::create([
                'client_id' => $contract->client_id,
                'user_id' => $contract->user->user_id,
                'tipe_notifikasi' => 'tagihan',
                'pesan' => $pesan,
                'status_baca' => 0,
            ]);

            $emailTerkirim = $this->kirimEmailTagihan(
                $contract,
                $invoice,
                $pesan
            );
        }

        $redirect = redirect()->route('admin.invoices.index');

        if ($emailTerkirim) {
            return $redirect->with(
                'success',
                'Tagihan berhasil diperbarui dan email berhasil dikirim!'
            );
        }

        return $redirect->with(
            'success',
            'Tagihan berhasil diperbarui. Periksa pengiriman email penghuni.'
        );
    }

    private function kirimEmailTagihan(
        Contract $contract,
        Invoice $invoice,
        string $pesan
    ): bool {
        $penghuni = $contract->user?->user;

        if (! $penghuni || ! $penghuni->email) {
            Log::warning('Email tagihan tidak dikirim karena email penghuni kosong.', [
                'invoice_id' => $invoice->id,
            ]);

            return false;
        }

        try {
            Mail::raw($pesan, function ($message) use ($penghuni) {
                $message->to($penghuni->email)
                    ->subject('Informasi Tagihan KostWangi');
            });

            return true;
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email tagihan.', [
                'invoice_id' => $invoice->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()->route('admin.invoices.index')
            ->with('success', 'Tagihan berhasil dihapus!');
    }
}
