@extends('layouts.penghuni')

@section('title', 'Tagihan Saya')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Tagihan Saya</h1>
        <p class="text-sm text-gray-500 mt-1">
            Daftar rincian tagihan sewa kamar dan jatuh tempo pembayaran.
        </p>
    </div>

    {{-- Pesan Berhasil --}}
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm"
             role="alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan Error --}}
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm"
             role="alert">
            {{ session('error') }}
        </div>
    @endif

    @php
        $daftarTagihan = $invoices ?? ($contract ? $contract->invoices : collect());
    @endphp

    {{-- Daftar Tagihan --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 sm:p-6">

        @if($daftarTagihan->count())

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left border-collapse">

                    <thead>
                        <tr class="border-b bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                            <th class="py-3 px-4 font-semibold">Jenis Tagihan</th>
                            <th class="py-3 px-4 font-semibold">Jumlah</th>
                            <th class="py-3 px-4 font-semibold">Jatuh Tempo</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 px-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-sm">

                        @foreach($daftarTagihan as $invoice)
                            <tr class="hover:bg-gray-50 transition">

                                {{-- Jenis Tagihan --}}
                                <td class="py-4 px-4 font-semibold text-gray-800">
                                    {{ strtoupper($invoice->jenis_tagihan) }}
                                </td>

                                {{-- Jumlah --}}
                                <td class="py-4 px-4 text-gray-700 whitespace-nowrap">
                                    Rp{{ number_format($invoice->jumlah, 0, ',', '.') }}
                                </td>

                                {{-- Jatuh Tempo --}}
                                <td class="py-4 px-4 text-gray-600 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($invoice->tanggal_jatuh_tempo)->format('d M Y') }}
                                </td>

                                {{-- Status --}}
                                <td class="py-4 px-4">
                                    @if($invoice->status === 'lunas')
                                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                            Lunas
                                        </span>
                                    @elseif($invoice->status === 'terlambat')
                                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                                            Terlambat
                                        </span>
                                    @elseif($invoice->status === 'dibatalkan')
                                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700">
                                            Dibatalkan
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">
                                            Belum Lunas
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="py-4 px-4 text-right whitespace-nowrap">
                                    @if(in_array($invoice->status, ['belum_bayar', 'terlambat']))
                                        <a
                                            href="{{ route('penghuni.tagihan.bayar', $invoice->id) }}"
                                            class="inline-flex items-center justify-center px-3.5 py-2
                                                   bg-blue-600 hover:bg-blue-700 text-white
                                                   text-xs font-semibold rounded-lg transition
                                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                        >
                                            Bayar Sekarang
                                        </a>
                                    @elseif($invoice->status === 'lunas')
                                        <span class="text-xs text-green-600 font-medium">
                                            Sudah Dibayar
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

        @else

            {{-- Kondisi Tidak Ada Tagihan --}}
            <div class="text-center py-10">
                <p class="text-gray-500 text-sm">
                    Belum ada tagihan.
                </p>
            </div>

        @endif

    </div>
</div>
@endsection
