
@extends('layouts.app')

@section('title', 'Daftar Properti - KostWangi')

@section('content')
<div class="w-full space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
                Manajemen Properti Kost
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola daftar gedung dan lokasi kost Anda.
            </p>
        </div>

        <a href="{{ route('admin.properties.create') }}"
           class="inline-flex items-center justify-center gap-2 w-full sm:w-auto
                  bg-blue-600 text-white px-4 py-2.5 rounded-lg
                  hover:bg-blue-700 transition font-medium shadow-sm">
            <span class="text-lg">+</span>
            Tambah Properti
        </a>
    </div>

    {{-- Informasi jumlah properti --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Properti</p>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">
                {{ $properties->count() }}
            </h2>
            <p class="text-xs text-gray-400 mt-1">Properti terdaftar</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Properti Aktif</p>
            <h2 class="text-2xl font-bold text-green-600 mt-2">
                {{ $properties->where('status', 'aktif')->count() }}
            </h2>
            <p class="text-xs text-gray-400 mt-1">Sedang beroperasi</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Properti Nonaktif</p>
            <h2 class="text-2xl font-bold text-red-600 mt-2">
                {{ $properties->where('status', 'nonaktif')->count() }}
            </h2>
            <p class="text-xs text-gray-400 mt-1">Tidak aktif beroperasi</p>
        </div>

    </div>

    {{-- Tabel Properti --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="p-4 sm:p-5 border-b border-gray-100">
            <h2 class="text-base sm:text-lg font-bold text-gray-800">
                Daftar Properti
            </h2>
            <p class="text-xs text-gray-500 mt-1">
                Informasi seluruh properti yang telah ditambahkan.
            </p>
        </div>

        <div class="px-4 py-2 sm:hidden">
            <p class="text-xs text-gray-400">
                Geser tabel ke kanan atau kiri untuk melihat seluruh informasi.
            </p>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm text-gray-600">

                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nama Properti</th>
                        <th class="px-5 py-4 font-semibold">Alamat</th>
                        <th class="px-5 py-4 font-semibold text-center">Jumlah Kamar</th>
                        <th class="px-5 py-4 font-semibold text-center">Status</th>
                        <th class="px-5 py-4 font-semibold text-center sticky right-0 bg-gray-50 z-10 shadow-[-5px_0_8px_-5px_rgba(0,0,0,0.15)]">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($properties as $property)
                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-gray-800">
                                    {{ $property->nama_properti }}
                                </span>
                            </td>

                            <td class="px-5 py-4 max-w-xs">
                                <p class="line-clamp-2 break-words">
                                    {{ $property->alamat }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                                    {{ $property->rooms_count }} Kamar
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                @if($property->status == 'aktif')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-center whitespace-nowrap sticky right-0 bg-white z-10 shadow-[-5px_0_8px_-5px_rgba(0,0,0,0.15)]">
                                <div class="flex items-center justify-center gap-3">

                                    <a href="{{ route('admin.properties.edit', $property->id) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 font-medium text-xs transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.properties.destroy', $property->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus properti ini?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 font-medium text-xs transition">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="text-3xl">🏠</span>
                                    <p class="font-semibold text-gray-700">
                                        Belum ada properti
                                    </p>
                                    <p class="text-sm text-gray-400">
                                        Silakan tambahkan properti kost terlebih dahulu.
                                    </p>

                                    <a href="{{ route('admin.properties.create') }}"
                                       class="mt-2 text-sm text-blue-600 hover:underline font-medium">
                                        + Tambah Properti
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-gray-100 bg-gray-50">
            <p class="text-xs text-gray-500">
                Menampilkan {{ $properties->count() }} properti.
            </p>
        </div>

    </div>
</div>
@endsection
