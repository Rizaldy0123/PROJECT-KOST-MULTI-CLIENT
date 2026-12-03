@extends('layouts.penghuni')

@section('title', 'Keluhan & Pemeliharaan - KostWangi')

@section('content')
<div class="w-full space-y-6">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Keluhan & Pemeliharaan
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Laporkan kerusakan fasilitas kamar atau area kost Anda kepada pengelola.
        </p>
    </div>

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700"
             role="alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if (session('error'))
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
             role="alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- Ringkasan Error Validasi --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4" role="alert">
            <div class="flex items-start gap-2">
                <svg class="mt-0.5 h-5 w-5 flex-shrink-0 text-red-600"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>

                <div>
                    <p class="text-sm font-semibold text-red-800">
                        Pengajuan keluhan belum berhasil. Periksa kembali data berikut:
                    </p>

                    <ul class="mt-1 list-inside list-disc space-y-1 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- FORMULIR PENGAJUAN KELUHAN --}}
        <div class="h-fit rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

            <h2 class="mb-1 text-lg font-bold text-gray-800">
                Buat Laporan Baru
            </h2>

            @if ($contract && $contract->room)

                <p class="mb-4 text-xs text-gray-500">
                    Unit aktif:
                    <span class="font-semibold text-gray-700">
                        Kamar {{ $contract->room->nomor_kamar }}
                        {{ $contract->room->property?->nama_properti ? '- ' . $contract->room->property->nama_properti : '' }}
                    </span>
                </p>

                <form action="{{ route('penghuni.keluhan.store') }}"
                      method="POST"
                      class="space-y-4">

                    @csrf

                    {{-- Keterangan --}}
                    <p class="text-xs text-gray-500">
                        <span class="font-semibold text-red-500">*</span>
                        Wajib diisi.
                    </p>

                    {{-- Judul Masalah --}}
                    <div>
                        <label for="judul" class="mb-1 block text-sm font-medium text-gray-700">
                            Judul Masalah <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               id="judul"
                               name="judul"
                               value="{{ old('judul') }}"
                               maxlength="100"
                               required
                               aria-invalid="{{ $errors->has('judul') ? 'true' : 'false' }}"
                               placeholder="Contoh: Kran air kamar mandi bocor"
                               class="w-full rounded-lg border px-3 py-2.5 text-sm text-gray-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('judul') border-red-500 @else border-gray-300 @enderror">

                        @error('judul')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-1 text-xs text-gray-400">
                            Maksimal 100 karakter.
                        </p>
                    </div>

                    {{-- Detail Kerusakan --}}
                    <div>
                        <label for="deskripsi" class="mb-1 block text-sm font-medium text-gray-700">
                            Detail Kerusakan <span class="text-red-500">*</span>
                        </label>

                        <textarea id="deskripsi"
                                  name="deskripsi"
                                  rows="4"
                                  maxlength="500"
                                  required
                                  aria-invalid="{{ $errors->has('deskripsi') ? 'true' : 'false' }}"
                                  placeholder="Jelaskan kondisi kerusakan secara singkat..."
                                  class="w-full rounded-lg border px-3 py-2.5 text-sm text-gray-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('deskripsi') border-red-500 @else border-gray-300 @enderror">{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-1 text-xs text-gray-400">
                            Maksimal 500 karakter.
                        </p>
                    </div>

                    {{-- Tombol Kirim --}}
                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100">
                        Kirim Laporan
                    </button>

                </form>

            @else

                <div class="mt-3 rounded-lg bg-yellow-50 p-4 text-sm text-yellow-800">
                    Anda belum memiliki kontrak sewa aktif sehingga belum dapat mengajukan keluhan.
                </div>

            @endif
        </div>

        {{-- DAFTAR RIWAYAT KELUHAN --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm lg:col-span-2 sm:p-6">

            <h2 class="mb-4 text-lg font-bold text-gray-800">
                Riwayat Keluhan Saya
            </h2>

            @if ($tickets->count())

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b bg-gray-50 text-xs uppercase text-gray-500">
                                <th class="whitespace-nowrap px-4 py-3">
                                    Tanggal Lapor
                                </th>
                                <th class="min-w-[180px] px-4 py-3">
                                    Judul & Detail
                                </th>
                                <th class="whitespace-nowrap px-4 py-3">
                                    Status
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y text-sm">
                            @foreach ($tickets as $ticket)
                                <tr class="transition hover:bg-gray-50">

                                    {{-- Tanggal --}}
                                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">
                                        {{ $ticket->tanggal_lapor ? \Carbon\Carbon::parse($ticket->tanggal_lapor)->format('d M Y, H:i') : '-' }}
                                    </td>

                                    {{-- Detail --}}
                                    <td class="px-4 py-3">
                                        <p class="font-semibold text-gray-800">
                                            {{ $ticket->judul }}
                                        </p>

                                        <p class="mt-0.5 whitespace-normal break-words text-xs text-gray-500">
                                            {{ $ticket->deskripsi }}
                                        </p>
                                    </td>

                                    {{-- Status --}}
                                    <td class="whitespace-nowrap px-4 py-3">
                                        @php
                                            $status = strtolower($ticket->status ?? 'diajukan');

                                            $badge = match ($status) {
                                                'selesai' => 'bg-green-100 text-green-700',
                                                'diproses' => 'bg-blue-100 text-blue-700',
                                                'ditolak' => 'bg-red-100 text-red-700',
                                                default => 'bg-yellow-100 text-yellow-700',
                                            };
                                        @endphp

                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $badge }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <div class="rounded-lg bg-gray-50 px-4 py-8 text-center">
                    <p class="text-sm text-gray-500">
                        Belum ada laporan keluhan yang pernah Anda ajukan.
                    </p>
                </div>

            @endif
        </div>

    </div>
</div>
@endsection
