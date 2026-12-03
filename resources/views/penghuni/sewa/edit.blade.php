@extends('layouts.penghuni')

@section('title', 'Ubah Sewa - KostWangi')

@section('content')
@php
    $room = $contract->room;
@endphp

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('penghuni.dashboard') }}"
            class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 hover:underline">
            &larr; Kembali ke Dashboard
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">
            Ubah / Perpanjang Sewa
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kamar {{ $room->nomor_kamar }}
            &middot;
            {{ $room->property->nama_properti ?? '-' }}
        </p>
    </div>

    {{-- Keterangan Kolom --}}
    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-gray-500">
        <span><span class="text-red-500 font-bold">*</span> Wajib diisi</span>
        <span>Kolom tanpa tanda bintang bersifat opsional</span>
    </div>

    {{-- Ringkasan Error --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-4 rounded-xl text-sm"
            role="alert">
            <p class="font-semibold mb-2">Perubahan sewa belum dapat disimpan.</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Ubah Sewa --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 sm:p-6">

        <div class="mb-6">
            <h2 class="text-lg font-bold text-gray-800">Form Perubahan Sewa</h2>
            <p class="text-sm text-gray-500 mt-1">
                Ubah tanggal mulai atau durasi penyewaan kamar Anda.
            </p>
        </div>

        <form action="{{ route('penghuni.sewa.update', $contract->id) }}"
            method="POST"
            class="space-y-5">

            @csrf
            @method('PUT')

            {{-- Tanggal Mulai --}}
            <div>
                <label for="start_date"
                    class="block text-sm font-semibold text-gray-700 mb-2">
                    Tanggal Mulai Sewa
                    <span class="text-red-500">*</span>
                </label>

                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ old('start_date', \Illuminate\Support\Carbon::parse($contract->start_date)->toDateString()) }}"
                    required
                    aria-invalid="{{ $errors->has('start_date') ? 'true' : 'false' }}"
                    class="w-full border rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                    @error('start_date') border-red-500 @else border-gray-300 @enderror">

                @error('start_date')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Durasi Sewa --}}
            <div>
                <label for="durasi"
                    class="block text-sm font-semibold text-gray-700 mb-2">
                    Durasi Sewa (bulan)
                    <span class="text-red-500">*</span>
                </label>

                <input
                    type="number"
                    id="durasi"
                    name="durasi_bulan"
                    min="1"
                    max="24"
                    step="1"
                    value="{{ old('durasi_bulan', $durasi) }}"
                    required
                    aria-invalid="{{ $errors->has('durasi_bulan') ? 'true' : 'false' }}"
                    class="w-full border rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                    @error('durasi_bulan') border-red-500 @else border-gray-300 @enderror">

                <p class="text-xs text-gray-500 mt-1">
                    Durasi penyewaan minimal 1 bulan dan maksimal 24 bulan.
                </p>

                @error('durasi_bulan')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Estimasi Total --}}
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
                <p class="text-sm text-gray-600">Estimasi Total Sewa</p>

                <p id="total" class="text-2xl font-bold text-blue-600 mt-1">
                    Rp{{ number_format((int) $room->harga * (int) $durasi, 0, ',', '.') }}
                </p>

                <p class="text-xs text-gray-500 mt-1">
                    Perhitungan berdasarkan harga kamar dikalikan durasi sewa.
                </p>
            </div>

            {{-- Tombol --}}
            <div class="pt-4 border-t flex flex-col-reverse sm:flex-row gap-3">

                <a href="{{ route('penghuni.dashboard') }}"
                    class="w-full sm:w-auto text-center px-5 py-2.5 bg-gray-100
                    text-gray-600 hover:bg-gray-200 text-sm font-medium rounded-lg transition">
                    Batal
                </a>

                <button
                    type="submit"
                    class="w-full sm:w-auto px-5 py-2.5 bg-yellow-500 hover:bg-yellow-600
                    text-white text-sm font-semibold rounded-lg transition">
                    Simpan Perubahan
                </button>

            </div>
        </form>
    </div>
</div>

{{-- Perhitungan Estimasi Total --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const harga = {{ (int) $room->harga }};
        const durasi = document.getElementById('durasi');
        const total = document.getElementById('total');

        function hitung() {
            const jumlahBulan = Math.max(
                1,
                Math.min(24, parseInt(durasi.value) || 1)
            );

            total.textContent = 'Rp' + (harga * jumlahBulan).toLocaleString('id-ID');
        }

        durasi.addEventListener('input', hitung);
        hitung();
    });
</script>
@endsection
