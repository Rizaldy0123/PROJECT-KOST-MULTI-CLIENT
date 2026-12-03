
@extends('layouts.penghuni')

@section('title', 'Riwayat Pembayaran')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Riwayat Pembayaran</h1>
        <p class="text-sm text-gray-500 mt-1">
            Pembayaran yang pernah Anda lakukan.
        </p>
    </div>

    {{-- Daftar Pembayaran --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 sm:p-6">

        @if($payments->count())

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] text-left border-collapse">

                    <thead>
                        <tr class="border-b bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                            <th class="py-3 px-4 font-semibold">No. Pembayaran</th>
                            <th class="py-3 px-4 font-semibold">Tagihan & Kamar</th>
                            <th class="py-3 px-4 font-semibold">Tanggal Bayar</th>
                            <th class="py-3 px-4 font-semibold">Metode</th>
                            <th class="py-3 px-4 font-semibold">Jumlah Bayar</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 px-4 font-semibold">Bukti</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-sm">

                        @foreach($payments as $payment)
                            @php
                                $nominal = $payment->jumlah ?? $payment->jumlah_bayar ?? 0;
                                $bukti = $payment->bukti_pembayaran ?? $payment->bukti_transfer;
                            @endphp

                            <tr class="hover:bg-gray-50 transition">

                                {{-- Nomor Pembayaran --}}
                                <td class="py-4 px-4 font-semibold text-gray-800 whitespace-nowrap">
                                    {{ $payment->nomor_pembayaran ?? 'PAY-' . str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}
                                </td>

                                {{-- Tagihan dan Kamar --}}
                                <td class="py-4 px-4 text-gray-700">
                                    <span class="font-medium">
                                        {{ strtoupper($payment->invoice->jenis_tagihan ?? 'Sewa') }}
                                    </span>

                                    @if($payment->invoice?->contract?->room)
                                        <span class="text-xs text-gray-500 block mt-1">
                                            Kamar {{ $payment->invoice->contract->room->nomor_kamar }}

                                            {{ $payment->invoice->contract->room->property?->nama_properti
                                                ? '- ' . $payment->invoice->contract->room->property->nama_properti
                                                : '' }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Tanggal Bayar --}}
                                <td class="py-4 px-4 text-gray-600 whitespace-nowrap">
                                    {{ $payment->tanggal_bayar
                                        ? \Carbon\Carbon::parse($payment->tanggal_bayar)->format('d M Y')
                                        : '-' }}
                                </td>

                                {{-- Metode Pembayaran --}}
                                <td class="py-4 px-4 text-gray-600 whitespace-nowrap">
                                    {{ $payment->metode_pembayaran ?? '-' }}
                                </td>

                                {{-- Jumlah Bayar --}}
                                <td class="py-4 px-4 font-semibold text-green-600 whitespace-nowrap">
                                    Rp{{ number_format($nominal, 0, ',', '.') }}
                                </td>

                                {{-- Status --}}
                                <td class="py-4 px-4">
                                    @if($payment->status === 'diverifikasi')
                                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                            Diverifikasi
                                        </span>
                                    @elseif($payment->status === 'ditolak')
                                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">
                                            Pending
                                        </span>
                                    @endif
                                </td>

                                {{-- Bukti Pembayaran --}}
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($bukti)
                                        <a
                                            href="{{ asset($bukti) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center text-blue-600 hover:text-blue-800 hover:underline text-xs font-medium"
                                        >
                                            Lihat Bukti
                                        </a>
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

            {{-- Kondisi Belum Ada Pembayaran --}}
            <div class="text-center py-10">
                <p class="text-gray-500 text-sm">
                    Belum ada riwayat pembayaran.
                </p>
            </div>

        @endif

    </div>
</div>
@endsection
