
@extends('layouts.app')

@section('title', 'Tiket Perbaikan - KostWangi')

@section('content')
<div class="w-full">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
                Manajemen Tiket Perbaikan
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola laporan kerusakan dan fasilitas dari penghuni.
            </p>
        </div>

        <a href="{{ route('admin.maintenance.create') }}"
           class="inline-flex items-center justify-center w-full sm:w-auto
                  bg-blue-600 text-white px-4 py-2.5 rounded-lg shadow
                  hover:bg-blue-700 font-medium transition">
            + Buat Tiket Baru
        </a>
    </div>

    {{-- Petunjuk untuk layar HP --}}
    <div class="sm:hidden text-xs text-gray-500 mb-2">
        Geser tabel ke kanan atau kiri untuk melihat seluruh data.
    </div>

    {{-- Tabel Tiket Perbaikan --}}
    <div class="bg-white rounded-lg shadow border border-gray-100 overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm text-gray-600">

                <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b">
                    <tr>
                        <th class="p-4 whitespace-nowrap">Tanggal Lapor</th>
                        <th class="p-4 whitespace-nowrap">Pelapor & Kamar</th>
                        <th class="p-4 whitespace-nowrap">Judul Masalah</th>
                        <th class="p-4 whitespace-nowrap">Status</th>
                        <th class="p-4 text-center whitespace-nowrap sticky right-0 z-20 bg-gray-50 shadow-[-4px_0_6px_-4px_rgba(0,0,0,0.2)]">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tickets as $ticket)
                        <tr class="border-b hover:bg-gray-50">

                            {{-- Tanggal --}}
                            <td class="p-4 text-xs whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($ticket->tanggal_lapor)->format('d/m/Y H:i') }}
                            </td>

                            {{-- Pelapor dan Kamar --}}
                            <td class="p-4">
                                <span class="font-bold text-gray-800 whitespace-nowrap">
                                    {{ $ticket->pelapor->user->name ?? $ticket->pelapor->user->nama ?? 'Tidak diketahui' }}
                                </span>
                                <br>
                                <span class="text-xs text-gray-400 whitespace-nowrap">
                                    Kamar {{ $ticket->room->nomor_kamar ?? '-' }}
                                    - {{ $ticket->room->property->nama_properti ?? '' }}
                                </span>
                            </td>

                            {{-- Masalah --}}
                            <td class="p-4">
                                <span class="font-semibold text-gray-700 whitespace-nowrap">
                                    {{ $ticket->judul }}
                                </span>
                                <span class="text-xs text-gray-500 block truncate max-w-xs">
                                    {{ $ticket->deskripsi }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="p-4 whitespace-nowrap">
                                @if($ticket->status == 'diajukan')
                                    <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Diajukan
                                    </span>
                                @elseif($ticket->status == 'diproses')
                                    <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        Diproses
                                    </span>
                                @elseif($ticket->status == 'selesai')
                                    <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                        Ditolak
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="p-4 text-center whitespace-nowrap sticky right-0 z-10 bg-white shadow-[-4px_0_6px_-4px_rgba(0,0,0,0.2)]">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('admin.maintenance.edit', $ticket->id) }}"
                                       class="text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.maintenance.destroy', $ticket->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Hapus laporan perbaikan ini?');">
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
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-400">
                                Belum ada data laporan perbaikan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    <p class="text-xs text-gray-500 mt-3">
        Menampilkan daftar laporan kerusakan dan perbaikan fasilitas kos.
    </p>

</div>
@endsection
