
@extends('layouts.app')

@section('title', 'Notifikasi - KostWangi')

@section('content')
<div class="w-full">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
                Notifikasi
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Daftar notifikasi yang telah dikirim kepada penghuni.
            </p>
        </div>

        <a href="{{ route('admin.notifikasi.create') }}"
           class="inline-flex items-center justify-center w-full sm:w-auto
                  bg-blue-600 hover:bg-blue-700 text-white
                  px-4 py-2.5 rounded-lg font-medium shadow transition">
            + Buat Notifikasi
        </a>
    </div>

    {{-- Pesan Sukses --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700
                    px-4 py-3 rounded-lg mb-5 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Informasi Jumlah Notifikasi --}}
    <div class="bg-white border border-gray-100 rounded-lg shadow p-4 mb-5">
        <p class="text-sm text-gray-500">
            Total notifikasi terkirim
        </p>
        <p class="text-2xl font-bold text-gray-800 mt-1">
            {{ $notifications->count() }}
        </p>
    </div>

    {{-- Petunjuk Mobile --}}
    <div class="sm:hidden text-xs text-gray-500 mb-2">
        Geser tabel ke kanan atau kiri untuk melihat seluruh data.
    </div>

    {{-- Daftar Notifikasi --}}
    <div class="bg-white rounded-lg shadow border border-gray-100 overflow-hidden">

        @if($notifications->isEmpty())
            <div class="p-8 text-center">
                <p class="text-gray-500 text-sm">
                    Belum ada notifikasi yang dikirim.
                </p>
                <a href="{{ route('admin.notifikasi.create') }}"
                   class="inline-block mt-3 text-blue-600 hover:underline text-sm font-medium">
                    Buat notifikasi pertama
                </a>
            </div>
        @else

            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[900px] text-sm text-left text-gray-600">

                    <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b">
                        <tr>
                            <th class="px-4 py-4 whitespace-nowrap">No.</th>
                            <th class="px-4 py-4 whitespace-nowrap">Penerima</th>
                            <th class="px-4 py-4 whitespace-nowrap">Jenis</th>
                            <th class="px-4 py-4 min-w-[280px]">Pesan</th>
                            <th class="px-4 py-4 whitespace-nowrap">Status</th>
                            <th class="px-4 py-4 whitespace-nowrap">Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($notifications as $index => $notification)
                            <tr class="border-b hover:bg-gray-50 transition">

                                {{-- Nomor --}}
                                <td class="px-4 py-4 whitespace-nowrap">
                                    {{ $index + 1 }}
                                </td>

                                {{-- Penerima --}}
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="font-semibold text-gray-800">
                                        {{ $notification->user->name ?? $notification->user->nama ?? 'Penghuni' }}
                                    </span>
                                </td>

                                {{-- Jenis --}}
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @php
                                        $jenis = $notification->tipe_notifikasi;
                                    @endphp

                                    <span class="inline-flex px-2.5 py-1 rounded-full
                                        text-xs font-semibold
                                        @if($jenis == 'pengumuman')
                                            bg-purple-100 text-purple-700
                                        @elseif($jenis == 'tagihan')
                                            bg-orange-100 text-orange-700
                                        @elseif($jenis == 'pembayaran')
                                            bg-green-100 text-green-700
                                        @elseif($jenis == 'pemeliharaan')
                                            bg-blue-100 text-blue-700
                                        @else
                                            bg-gray-100 text-gray-700
                                        @endif">
                                        {{ ucfirst($jenis) }}
                                    </span>
                                </td>

                                {{-- Pesan --}}
                                <td class="px-4 py-4">
                                    <p class="text-gray-700 whitespace-normal break-words max-w-md">
                                        {{ $notification->pesan }}
                                    </p>
                                </td>

                                {{-- Status Baca --}}
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($notification->status_baca)
                                        <span class="inline-flex items-center gap-1.5
                                                     text-xs font-semibold text-green-700">
                                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                            Sudah dibaca
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5
                                                     text-xs font-semibold text-orange-600">
                                            <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                                            Belum dibaca
                                        </span>
                                    @endif
                                </td>

                                {{-- Tanggal --}}
                                <td class="px-4 py-4 whitespace-nowrap text-xs text-gray-500">
                                    {{ $notification->created_at?->format('d-m-Y H:i') }}
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        @endif
    </div>

    <p class="text-xs text-gray-500 mt-3">
        Menampilkan riwayat notifikasi yang dikirim kepada penghuni pada properti yang sedang aktif.
    </p>

</div>
@endsection
 