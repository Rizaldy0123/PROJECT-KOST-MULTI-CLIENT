
@extends('layouts.app')

@section('title', 'Data Kamar - KostWangi')

@section('content')
<div class="w-full">

    {{-- Header Halaman --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center mb-6">

        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
                Manajemen Unit Kamar
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola unit kamar dan ketersediaannya.
            </p>
        </div>

        {{-- Tombol Tambah --}}
        <div class="flex-shrink-0">
            <a href="{{ route('admin.rooms.create') }}"
               class="inline-flex items-center justify-center w-full sm:w-auto
                      bg-blue-600 text-white px-4 py-2.5 rounded-lg shadow
                      hover:bg-blue-700 transition font-medium text-sm">

                + Tambah Unit Kamar

            </a>
        </div>

    </div>

    {{-- Tabel Data Kamar --}}
    <div class="bg-white rounded-lg shadow border border-gray-100 overflow-hidden">

        {{-- Informasi Scroll Mobile --}}
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 sm:hidden">
            <p class="text-xs text-gray-500">
                Geser tabel ke kanan atau kiri untuk melihat seluruh data.
            </p>
        </div>

        {{-- Wrapper Scroll Horizontal --}}
        <div class="w-full overflow-x-auto">

            <table class="w-full min-w-[950px] text-left text-sm text-gray-600">

                {{-- Header Tabel --}}
                <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b border-gray-200">

                    <tr>
                        <th class="px-4 py-4 whitespace-nowrap">
                            Nomor Kamar
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Properti
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Tipe Kamar
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Harga Bulanan
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Status
                        </th>

                        <th class="px-4 py-4 text-center whitespace-nowrap
                                   sticky right-0 z-20 bg-gray-50
                                   shadow-[-5px_0_8px_-5px_rgba(0,0,0,0.15)]">
                            Aksi
                        </th>
                    </tr>

                </thead>

                {{-- Isi Tabel --}}
                <tbody class="divide-y divide-gray-100">

                    @forelse($rooms as $room)

                        <tr class="hover:bg-gray-50 transition">

                            {{-- Nomor Kamar --}}
                            <td class="px-4 py-4 font-semibold text-gray-800 whitespace-nowrap">
                                Kamar {{ $room->nomor_kamar }}
                            </td>

                            {{-- Nama Properti --}}
                            <td class="px-4 py-4 whitespace-nowrap">
                                {{ $room->property->nama_properti ?? '-' }}
                            </td>

                            {{-- Tipe Kamar --}}
                            <td class="px-4 py-4 whitespace-nowrap">
                                {{ $room->roomType->nama_tipe ?? '-' }}
                            </td>

                            {{-- Harga Bulanan --}}
                            <td class="px-4 py-4 font-semibold text-gray-700 whitespace-nowrap">
                                Rp {{ number_format($room->harga, 0, ',', '.') }}
                            </td>

                            {{-- Status Kamar --}}
                            <td class="px-4 py-4 whitespace-nowrap">

                                @if($room->status == 'tersedia')

                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg bg-green-100 text-green-800">
                                        Tersedia
                                    </span>

                                @elseif($room->status == 'terisi')

                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg bg-blue-100 text-blue-800">
                                        Terisi
                                    </span>

                                @else

                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg bg-yellow-100 text-yellow-800">
                                        Perbaikan
                                    </span>

                                @endif

                            </td>

                            {{-- Kolom Aksi --}}
                            <td class="px-4 py-4 text-center whitespace-nowrap
                                       sticky right-0 z-10 bg-white
                                       shadow-[-5px_0_8px_-5px_rgba(0,0,0,0.15)]">

                                <div class="flex items-center justify-center gap-3">

                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('admin.rooms.edit', $room->id) }}"
                                       class="text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                        Edit
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('admin.rooms.destroy', $room->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Hapus unit kamar ini?');">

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
                            <td colspan="6"
                                class="px-4 py-10 text-center text-gray-400">
                                Belum ada unit kamar.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Footer Tabel --}}
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">

            <p class="text-xs text-gray-500">
                Menampilkan daftar unit kamar yang tersedia.
            </p>

        </div>

    </div>

</div>
@endsection
