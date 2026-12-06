
@extends('layouts.app')

@section('title', 'Manajemen Kontrak - KostWangi')

@section('content')
<div class="w-full">

    {{-- Header Halaman --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center mb-6">

        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
                Manajemen Kontrak Sewa
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola masa sewa penghuni dan kamar.
            </p>
        </div>

        {{-- Tombol Tambah --}}
        <div class="flex-shrink-0">
            <a href="{{ route('admin.contracts.create') }}"
               class="inline-flex items-center justify-center w-full sm:w-auto
                      bg-blue-600 text-white px-4 py-2.5 rounded-lg shadow
                      hover:bg-blue-700 transition font-medium text-sm">

                + Buat Kontrak Baru

            </a>
        </div>

    </div>

    {{-- Tabel Data Kontrak --}}
    <div class="bg-white rounded-lg shadow border border-gray-100 overflow-hidden">

        {{-- Informasi Scroll Mobile --}}
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 sm:hidden">
            <p class="text-xs text-gray-500">
                Geser tabel ke kanan atau kiri untuk melihat seluruh data.
            </p>
        </div>

        {{-- Wrapper Scroll Horizontal --}}
        <div class="w-full overflow-x-auto">

            <table class="w-full min-w-[1050px] text-left text-sm text-gray-600">

                {{-- Header Tabel --}}
                <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b border-gray-200">

                    <tr>
                        <th class="px-4 py-4 whitespace-nowrap">
                            Penghuni
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Kamar & Properti
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Periode Sewa
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Harga Kamar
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

                    @forelse($contracts as $contract)

                        <tr class="hover:bg-gray-50 transition">

                            {{-- Nama Penghuni --}}
                            <td class="px-4 py-4 font-semibold text-gray-800 whitespace-nowrap">
                                {{ $contract->user->user->name ?? $contract->user->user->nama ?? '-' }}
                            </td>

                            {{-- Kamar dan Properti --}}
                            <td class="px-4 py-4 whitespace-nowrap">

                                <div class="font-medium text-gray-700">
                                    Kamar {{ $contract->room->nomor_kamar ?? '-' }}
                                </div>

                                <span class="text-xs text-gray-400">
                                    {{ $contract->room->property->nama_properti ?? '-' }}
                                </span>

                            </td>

                            {{-- Periode Sewa --}}
                            <td class="px-4 py-4 whitespace-nowrap">

                                <div class="text-gray-700">
                                    {{ $contract->start_date }}
                                </div>

                                <div class="text-xs text-gray-400 mt-1">
                                    s/d {{ $contract->end_date }}
                                </div>

                            </td>

                            {{-- Harga Kamar --}}
                            <td class="px-4 py-4 font-semibold text-gray-700 whitespace-nowrap">
                                Rp {{ number_format($contract->harga_sewa ?? $contract->room->harga ?? 0, 0, ',', '.') }}
                            </td>

                            {{-- Status Kontrak --}}
                            <td class="px-4 py-4 whitespace-nowrap">

                                @if($contract->status == 'menunggu')

                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg bg-yellow-100 text-yellow-800">
                                        Menunggu
                                    </span>

                                @elseif($contract->status == 'aktif')

                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg bg-green-100 text-green-800">
                                        Aktif
                                    </span>

                                @elseif($contract->status == 'selesai')

                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg bg-blue-100 text-blue-800">
                                        Selesai
                                    </span>

                                @else

                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg bg-red-100 text-red-800">
                                        Dibatalkan
                                    </span>

                                @endif

                            </td>

                            {{-- Kolom Aksi --}}
                            <td class="px-4 py-4 text-center whitespace-nowrap
                                       sticky right-0 z-10 bg-white
                                       shadow-[-5px_0_8px_-5px_rgba(0,0,0,0.15)]">

                                <div class="flex items-center justify-center gap-3">

                                    {{-- Tombol Edit (hanya kontrak yang masih menunggu) --}}
                                    @if($contract->status === 'menunggu')
                                        <a href="{{ route('admin.contracts.edit', $contract->id) }}"
                                           class="text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                            Edit
                                        </a>
                                    @endif

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('admin.contracts.destroy', $contract->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Hapus data kontrak ini?');">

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
                                Belum ada data kontrak sewa.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Footer Tabel --}}
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
            <p class="text-xs text-gray-500">
                Menampilkan daftar kontrak sewa penghuni.
            </p>
        </div>

    </div>

</div>
@endsection
