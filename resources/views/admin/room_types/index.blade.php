
@extends('layouts.app')

@section('title', 'Tipe Kamar - KostWangi')

@section('content')
<div class="w-full">

    {{-- Header Halaman --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
                Manajemen Tipe Kamar
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola kategori kamar (Deluxe, Standard, VIP, dll.).
            </p>
        </div>

        <div class="flex-shrink-0">
            <a href="{{ route('admin.room-types.create') }}"
               class="inline-flex items-center justify-center w-full sm:w-auto
                      bg-blue-600 text-white px-4 py-2.5 rounded-lg shadow
                      hover:bg-blue-700 transition font-medium text-sm">
                + Tambah Tipe Kamar
            </a>
        </div>
    </div>

    {{-- Tabel Tipe Kamar --}}
    <div class="bg-white rounded-lg shadow border border-gray-100 overflow-hidden">

        {{-- Informasi Scroll --}}
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 sm:hidden">
            <p class="text-xs text-gray-500">
                Geser tabel ke kanan atau kiri untuk melihat seluruh data.
            </p>
        </div>

        {{-- Wrapper Scroll Horizontal --}}
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm text-gray-600">

                {{-- Header Tabel --}}
                <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-4 whitespace-nowrap">
                            Nama Tipe
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Harga Default
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Kapasitas
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Jumlah Kamar
                        </th>

                        <th class="px-4 py-4 text-center whitespace-nowrap
                                   sticky right-0 z-20 bg-gray-50 shadow-[-5px_0_8px_-5px_rgba(0,0,0,0.15)]">
                            Aksi
                        </th>
                    </tr>
                </thead>

                {{-- Isi Tabel --}}
                <tbody class="divide-y divide-gray-100">

                    @forelse($roomTypes as $type)

                        <tr class="hover:bg-gray-50 transition">

                            {{-- Nama Tipe --}}
                            <td class="px-4 py-4 font-semibold text-gray-800 whitespace-nowrap">
                                {{ $type->nama_tipe }}
                            </td>

                            {{-- Harga Default --}}
                            <td class="px-4 py-4 whitespace-nowrap">
                                Rp {{ number_format($type->harga_default, 0, ',', '.') }} / bln
                            </td>

                            {{-- Kapasitas --}}
                            <td class="px-4 py-4 whitespace-nowrap">
                                {{ $type->kapasitas }} Orang
                            </td>

                            {{-- Jumlah Kamar --}}
                            <td class="px-4 py-4 whitespace-nowrap">
                                {{ $type->rooms_count }} Unit
                            </td>

                            {{-- Kolom Aksi --}}
                            <td class="px-4 py-4 text-center whitespace-nowrap
                                       sticky right-0 z-10 bg-white
                                       shadow-[-5px_0_8px_-5px_rgba(0,0,0,0.15)]">

                                <div class="flex items-center justify-center gap-3">

                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('admin.room-types.edit', $type->id) }}"
                                       class="text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                        Edit
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('admin.room-types.destroy', $type->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Hapus tipe kamar ini?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800 hover:underline font-medium">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        {{-- Jika Data Kosong --}}
                        <tr>
                            <td colspan="5"
                                class="px-4 py-10 text-center text-gray-400">
                                Belum ada tipe kamar.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Footer Tabel --}}
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
            <p class="text-xs text-gray-500">
                Menampilkan daftar tipe kamar yang tersedia.
            </p>
        </div>

    </div>

</div>
@endsection
