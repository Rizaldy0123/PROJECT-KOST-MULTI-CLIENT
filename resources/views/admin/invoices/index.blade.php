
@extends('layouts.app')

@section('title', 'Manajemen Tagihan - KostWangi')

@section('content')
<div class="w-full">

    {{-- Header Halaman --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center mb-6">

        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
                Manajemen Tagihan & Keuangan
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola tagihan sewa dan status pembayaran penghuni.
            </p>
        </div>

        {{-- Tombol Tambah --}}
        <div class="flex-shrink-0">
            <a href="{{ route('admin.invoices.create') }}"
               class="inline-flex items-center justify-center w-full sm:w-auto
                      bg-blue-600 text-white px-4 py-2.5 rounded-lg shadow
                      hover:bg-blue-700 transition font-medium text-sm">

                + Buat Tagihan Baru

            </a>
        </div>

    </div>

    {{-- Tabel Data Tagihan --}}
    <div class="bg-white rounded-lg shadow border border-gray-100 overflow-hidden">

        {{-- Informasi Scroll Mobile --}}
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 sm:hidden">
            <p class="text-xs text-gray-500">
                Geser tabel ke kanan atau kiri untuk melihat seluruh data.
            </p>
        </div>

        {{-- Wrapper Scroll Horizontal --}}
        <div class="w-full overflow-x-auto">

            <table class="w-full min-w-[1100px] text-left text-sm text-gray-600">

                {{-- Header Tabel --}}
                <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b border-gray-200">

                    <tr>
                        <th class="px-4 py-4 whitespace-nowrap">
                            Penghuni & Kamar
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Jenis Tagihan
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Jumlah (Rp)
                        </th>

                        <th class="px-4 py-4 whitespace-nowrap">
                            Jatuh Tempo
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

                    @forelse($invoices as $invoice)

                        <tr class="hover:bg-gray-50 transition">

                            {{-- Penghuni dan Kamar --}}
                            <td class="px-4 py-4 whitespace-nowrap">

                                <div class="font-semibold text-gray-800">
                                    {{ $invoice->contract?->user?->user?->name ?? $invoice->contract?->user?->user?->nama ?? '-' }}
                                </div>

                                <div class="text-xs text-gray-400 mt-1">
                                    Kamar {{ $invoice->contract?->room?->nomor_kamar ?? '-' }}
                                    -
                                    {{ $invoice->contract?->room?->property?->nama_properti ?? '-' }}
                                </div>

                            </td>

                            {{-- Jenis Tagihan --}}
                            <td class="px-4 py-4 uppercase font-medium text-gray-700 whitespace-nowrap">
                                {{ $invoice->jenis_tagihan }}
                            </td>

                            {{-- Jumlah Tagihan --}}
                            <td class="px-4 py-4 font-semibold text-gray-800 whitespace-nowrap">
                                Rp {{ number_format($invoice->jumlah, 0, ',', '.') }}
                            </td>

                            {{-- Tanggal Jatuh Tempo --}}
                            <td class="px-4 py-4 whitespace-nowrap">
                                {{ $invoice->tanggal_jatuh_tempo }}
                            </td>

                            {{-- Status Pembayaran --}}
                            <td class="px-4 py-4 whitespace-nowrap">

                                @if($invoice->status == 'lunas')

                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg bg-green-100 text-green-800">
                                        Lunas
                                    </span>

                                @elseif(in_array($invoice->status, ['belum_bayar', 'belum_lunas', 'sebagian']))

                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg bg-yellow-100 text-yellow-800">
                                        {{ $invoice->status === 'sebagian' ? 'Dibayar Sebagian' : 'Belum Lunas' }}
                                    </span>

                                @elseif($invoice->status == 'dibatalkan')

                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg bg-gray-100 text-gray-700">
                                        Dibatalkan
                                    </span>

                                @else

                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg bg-red-100 text-red-800">
                                        Terlambat
                                    </span>

                                @endif

                            </td>

                            {{-- Kolom Aksi --}}
                            <td class="px-4 py-4 text-center whitespace-nowrap
                                       sticky right-0 z-10 bg-white
                                       shadow-[-5px_0_8px_-5px_rgba(0,0,0,0.15)]">

                                <div class="flex items-center justify-center gap-3">

                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('admin.invoices.edit', $invoice->id) }}"
                                       class="text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                        Edit
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('admin.invoices.destroy', $invoice->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Hapus tagihan ini?');">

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
                                Belum ada data tagihan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Footer Tabel --}}
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">

            <p class="text-xs text-gray-500">
                Menampilkan daftar tagihan sewa dan keuangan penghuni.
            </p>

        </div>

    </div>

</div>
@endsection
