
@extends('layouts.app')

@section('title', 'Dashboard Pengelola - KostWangi')

@section('content')
<div class="space-y-7">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Pengelola Kost</h1>
            <p class="text-sm text-gray-500 mt-1">
                Ringkasan statistik dan aktivitas operasional properti Anda.
            </p>
        </div>

        <span class="inline-flex items-center gap-2 text-sm text-gray-500 bg-white border border-gray-200 rounded-lg px-3 py-2 w-fit">
            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
            </svg>
            {{ now()->translatedFormat('d F Y') }}
        </span>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

        {{-- Total Properti --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Properti</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalProperties }}
                    </h2>
                </div>
                <div class="w-11 h-11 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.properties.index') }}"
               class="text-sm text-blue-600 hover:text-blue-800 font-medium mt-5">
                Kelola properti →
            </a>
        </div>

        {{-- Status Kamar --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Status Kamar</p>
                    <div class="flex items-baseline gap-2 mt-2">
                        <h2 class="text-3xl font-bold text-gray-800">{{ $totalRooms }}</h2>
                        <span class="text-xs text-gray-400">Unit</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        <span class="text-green-600 font-semibold">{{ $kamarTerisi }} terisi</span>
                        <span class="mx-1">·</span>
                        <span class="text-gray-600 font-semibold">{{ $kamarTersedia }} kosong</span>
                    </p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-green-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 10.5L12 3l9 7.5V21H3V10.5zM9 21v-7h6v7"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.rooms.index') }}"
               class="text-sm text-green-600 hover:text-green-800 font-medium mt-5">
                Lihat data kamar →
            </a>
        </div>

        {{-- Kontrak Aktif --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Kontrak Aktif</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $kontrakAktif }}
                    </h2>
                </div>
                <div class="w-11 h-11 rounded-lg bg-purple-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.contracts.index') }}"
               class="text-sm text-purple-600 hover:text-purple-800 font-medium mt-5">
                Kelola kontrak →
            </a>
        </div>

        {{-- Pendapatan --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-gray-500">Pendapatan Bulan Ini</p>
                    <h2 class="text-xl font-bold text-indigo-600 mt-2 break-words">
                        Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">Tagihan berstatus lunas</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-indigo-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2m9-4a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.payments.index') }}"
               class="text-sm text-indigo-600 hover:text-indigo-800 font-medium mt-5">
                Lihat pembayaran →
            </a>
        </div>

        {{-- Piutang --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-gray-500">Total Piutang</p>
                    <h2 class="text-xl font-bold text-red-600 mt-2 break-words">
                        Rp {{ number_format($totalPiutang, 0, ',', '.') }}
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">Tagihan belum lunas</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-red-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4m0 4h.01M5.07 19h13.86a2 2 0 001.73-2.99L13.73 4a2 2 0 00-3.46 0L3.34 16.01A2 2 0 005.07 19z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.invoices.index') }}"
               class="text-sm text-red-600 hover:text-red-800 font-medium mt-5">
                Lihat tagihan →
            </a>
        </div>

    </div>

    {{-- Tiket Perbaikan --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11.42 15.17l-5.2 5.2a2 2 0 01-2.83-2.83l5.2-5.2m2.83 2.83l-2.83-2.83m2.83 2.83l5.66-5.66a4 4 0 00-5.66-5.66l-5.66 5.66m8.49 8.49l2.83 2.83"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tiket Perbaikan Aktif</p>
                    <h2 class="text-2xl font-bold text-gray-800">{{ $tiketAktif }}</h2>
                </div>
            </div>

            <a href="{{ route('admin.maintenance.index') }}"
               class="inline-flex justify-center items-center px-4 py-2.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 text-sm font-semibold transition">
                Kelola tiket perbaikan →
            </a>
        </div>
    </div>

    {{-- Tabel Aktivitas Terbaru --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        {{-- Laporan Kerusakan --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between gap-3">
                <div>
                    <h3 class="font-bold text-gray-800">Laporan Kerusakan Terbaru</h3>
                    <p class="text-xs text-gray-500 mt-1">Lima laporan terakhir yang masuk.</p>
                </div>
                <a href="{{ route('admin.maintenance.index') }}"
                   class="text-sm text-blue-600 hover:underline whitespace-nowrap">
                    Lihat semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Kamar</th>
                            <th class="px-5 py-3 font-semibold">Judul Laporan</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($tiketTerbaru as $maint)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4 whitespace-nowrap text-gray-600">
                                    {{ $maint->room->nomor_kamar ?? '-' }}
                                </td>
                                <td class="px-5 py-4 font-medium text-gray-800">
                                    {{ $maint->judul ?? 'Laporan perbaikan' }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @php
                                        $statusTiket = $maint->status;
                                        $warnaStatus = [
                                            'diajukan' => 'bg-blue-100 text-blue-700',
                                            'diproses' => 'bg-amber-100 text-amber-700',
                                            'selesai' => 'bg-green-100 text-green-700',
                                            'ditolak' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $warnaStatus[$statusTiket] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst(str_replace('_', ' ', $statusTiket)) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-10 text-center text-gray-400">
                                    Belum ada laporan perbaikan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tagihan Terbaru --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between gap-3">
                <div>
                    <h3 class="font-bold text-gray-800">Tagihan Terbaru</h3>
                    <p class="text-xs text-gray-500 mt-1">Lima tagihan terakhir yang dibuat.</p>
                </div>
                <a href="{{ route('admin.invoices.index') }}"
                   class="text-sm text-blue-600 hover:underline whitespace-nowrap">
                    Lihat semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Nomor Tagihan</th>
                            <th class="px-5 py-3 font-semibold">Jumlah</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($tagihanTerbaru as $inv)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4 font-medium text-gray-800 whitespace-nowrap">
                                    {{ $inv->nomor_tagihan ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-gray-700 whitespace-nowrap">
                                    Rp {{ number_format($inv->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if($inv->status == 'lunas')
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Lunas
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Belum Lunas
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-10 text-center text-gray-400">
                                    Belum ada data tagihan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
