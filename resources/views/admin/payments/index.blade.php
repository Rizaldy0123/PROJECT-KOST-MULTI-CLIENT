@extends('layouts.app')

@section('title', 'Manajemen Pembayaran - KostWangi')

@section('content')
<div class="w-full">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
                Manajemen Pembayaran
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola dan pantau riwayat transaksi pembayaran sewa kos.
            </p>
        </div>

        <a href="{{ route('admin.payments.create') }}"
           class="inline-flex items-center justify-center bg-blue-600 text-white
                  w-full sm:w-auto px-4 py-2.5 rounded-lg shadow
                  hover:bg-blue-700 font-medium transition">
            + Catat Pembayaran Baru
        </a>
    </div>
        @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    {{-- Form Filter / Pencarian --}}
    <div class="bg-white p-4 rounded-lg shadow border border-gray-100 mb-6">
        <form action="{{ route('admin.payments.index') }}"
              method="GET"
              class="flex flex-col sm:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari No. Pembayaran atau Nama Penghuni..."
                class="w-full flex-1 min-w-0 p-2.5 border border-gray-300 rounded-lg
                       text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 sm:flex-none bg-gray-800 text-white
                               px-5 py-2.5 rounded-lg text-sm hover:bg-gray-700">
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('admin.payments.index') }}"
                       class="flex-1 sm:flex-none text-center bg-gray-200 text-gray-700
                              px-5 py-2.5 rounded-lg text-sm hover:bg-gray-300">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Petunjuk Mobile --}}
    <div class="sm:hidden text-xs text-gray-500 mb-2">
        Geser tabel ke kanan atau kiri untuk melihat seluruh data.
    </div>

    {{-- Tabel Pembayaran --}}
    <div class="bg-white rounded-lg shadow border border-gray-100 overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b">
                    <tr>
                        <th class="p-4 whitespace-nowrap">No. Pembayaran</th>
                        <th class="p-4 whitespace-nowrap">No. Tagihan & Penghuni</th>
                        <th class="p-4 whitespace-nowrap">Tanggal Bayar</th>
                        <th class="p-4 whitespace-nowrap">Jumlah Bayar</th>
                        <th class="p-4 whitespace-nowrap">Metode</th>
                        <th class="p-4 whitespace-nowrap">Status</th>
                        <th class="p-4 whitespace-nowrap">Bukti</th>
                        <th class="p-4 text-center whitespace-nowrap sticky right-0 z-20 bg-gray-50 shadow-[-4px_0_6px_-4px_rgba(0,0,0,0.2)]">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)
                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-4 font-mono font-bold text-gray-800 whitespace-nowrap">
                                {{ $payment->nomor_pembayaran }}
                            </td>

                            <td class="p-4">
                                <span class="font-bold text-gray-800 whitespace-nowrap">
                                    {{ $payment->invoice->nomor_tagihan ?? '-' }}
                                </span>
                                <br>
                                <span class="text-xs text-gray-500 whitespace-nowrap">
                                    {{ $payment->invoice->contract->user->user->name ?? $payment->invoice->contract->user->user->nama ?? '-' }}
                                    (Kamar {{ $payment->invoice->contract->room->nomor_kamar ?? '-' }})
                                </span>
                            </td>

                            <td class="p-4 text-xs whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($payment->tanggal_bayar)->format('d/m/Y') }}
                            </td>

                            <td class="p-4 font-semibold text-green-600 whitespace-nowrap">
                                Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}
                            </td>

                            <td class="p-4 whitespace-nowrap">
                                {{ $payment->metode_pembayaran }}
                            </td>

                            <td class="p-4 whitespace-nowrap">
                                @if($payment->status === 'pending')
                                    <span class="px-2 py-1 text-xs font-semibold rounded bg-yellow-100 text-yellow-800">Menunggu Verifikasi</span>
                                @elseif($payment->status === 'diverifikasi')
                                    <span class="px-2 py-1 text-xs font-semibold rounded bg-green-100 text-green-800">Diverifikasi</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded bg-red-100 text-red-800">Ditolak</span>
                                @endif
                            </td>

                            <td class="p-4 whitespace-nowrap">
                                @if($payment->bukti_transfer)
                                    <a href="{{ asset($payment->bukti_transfer) }}"
                                       target="_blank"
                                       class="text-blue-600 hover:underline text-xs font-medium">
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">
                                        Tidak ada
                                    </span>
                                @endif
                            </td>

                            <td class="p-4 text-center whitespace-nowrap sticky right-0 z-10 bg-white shadow-[-4px_0_6px_-4px_rgba(0,0,0,0.2)]">
                                <div class="flex items-center justify-center gap-3">
                                    @if($payment->status === 'pending')
                                        <form action="{{ route('admin.payments.verify', $payment) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="bg-green-600 text-white px-3 py-1.5 rounded hover:bg-green-700"
                                                    onclick="return confirm('Verifikasi pembayaran ini?')">
                                                Terima
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="bg-red-600 text-white px-3 py-1.5 rounded hover:bg-red-700"
                                                    onclick="return confirm('Tolak pembayaran ini?')">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('admin.payments.receipt', $payment->id) }}"
                                       target="_blank"
                                       class="text-green-600 hover:underline font-medium">
                                        Kuitansi
                                    </a>

                                    <form action="{{ route('admin.payments.destroy', $payment->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Hapus data pembayaran ini? Status tagihan akan dikembalikan menjadi belum lunas.');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:underline font-medium">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-6 text-center text-gray-400">
                                Tidak ada data pembayaran ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p class="text-xs text-gray-500 mt-3">
        Menampilkan daftar riwayat pembayaran penghuni kos.
    </p>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="bg-white p-4 rounded-lg shadow mb-6">
    <form action="{{ route('admin.payments.index') }}" method="GET" class="flex gap-4">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari No. Pembayaran atau Nama Penghuni..."
            class="flex-1 p-2 border rounded-md text-sm">

        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">
            Cari
        </button>

        @if(request('search'))
            <a href="{{ route('admin.payments.index') }}"
                class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm flex items-center">
                Reset
            </a>
        @endif
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-left text-sm text-gray-600">
        <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b">
            <tr>
                <th class="p-4">No. Pembayaran</th>
                <th class="p-4">No. Tagihan & Penghuni</th>
                <th class="p-4">Tanggal Bayar</th>
                <th class="p-4">Jumlah Bayar</th>
                <th class="p-4">Metode</th>
                <th class="p-4">Bukti</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($payments as $payment)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-4 font-mono font-bold text-gray-800">
                        {{ $payment->nomor_pembayaran }}
                    </td>

                    <td class="p-4">
                        <span class="font-bold text-gray-800">
                            {{ $payment->invoice->nomor_tagihan ?? '-' }}
                        </span><br>

                        <span class="text-xs text-gray-500">
                            {{ $payment->invoice->contract->user->user->name ?? $payment->invoice->contract->user->user->nama ?? '-' }}
                            (Kamar {{ $payment->invoice->contract->room->nomor_kamar ?? '-' }})
                        </span>
                    </td>

                    <td class="p-4 text-xs">
                        {{ \Carbon\Carbon::parse($payment->tanggal_bayar)->format('d/m/Y') }}
                    </td>

                    <td class="p-4 font-semibold text-green-600">
                        Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}
                    </td>

                    <td class="p-4">
                        {{ $payment->metode_pembayaran }}
                    </td>

                    <td class="p-4">
                        @if($payment->bukti_transfer)
                            <a href="{{ asset($payment->bukti_transfer) }}"
                                target="_blank"
                                class="text-blue-600 hover:underline text-xs font-medium">
                                Lihat Bukti
                            </a>
                        @else
                            <span class="text-xs text-gray-400">Tidak ada</span>
                        @endif
                    </td>

                    <td class="p-4">
                        @if($payment->status === 'pending')
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-semibold">
                                Menunggu Verifikasi
                            </span>
                        @elseif($payment->status === 'diverifikasi')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-semibold">
                                Disetujui
                            </span>
                        @elseif($payment->status === 'ditolak')
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-semibold">
                                Ditolak
                            </span>
                        @else
                            <span class="text-gray-500">{{ $payment->status }}</span>
                        @endif
                    </td>

                    <td class="p-4 text-center">
                        <div class="flex flex-col gap-2 items-center">
                            <a href="{{ route('admin.payments.receipt', $payment->id) }}"
                                target="_blank"
                                class="text-green-600 hover:underline font-medium">
                                Kuitansi
                            </a>

                            @if($payment->status === 'pending')
                                <form action="{{ route('admin.payments.approve', $payment->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Setujui pembayaran ini? Tagihan akan dinyatakan lunas.');">
                                    @csrf
                                    <button type="submit"
                                        class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700">
                                        Setujui
                                    </button>
                                </form>

                                <form action="{{ route('admin.payments.reject', $payment->id) }}"
                                    method="POST"
                                    class="flex flex-col gap-1">
                                    @csrf
                                    <input type="text"
                                        name="alasan"
                                        required
                                        maxlength="500"
                                        placeholder="Alasan penolakan"
                                        class="border rounded p-1 text-xs w-36">

                                    <button type="submit"
                                        onclick="return confirm('Tolak pembayaran ini?');"
                                        class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700">
                                        Tolak
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('admin.payments.destroy', $payment->id) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus data pembayaran ini?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="text-red-600 hover:underline font-medium">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="p-4 text-center text-gray-400">
                        Tidak ada data pembayaran ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
