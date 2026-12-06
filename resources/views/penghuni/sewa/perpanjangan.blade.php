
@extends('layouts.penghuni')

@section('title', 'Perpanjangan Sewa')

@section('content')

<div class="max-w-2xl mx-auto bg-white rounded-xl border p-6">

    <h1 class="text-2xl font-bold mb-2">
        Perpanjangan Masa Sewa
    </h1>

    <p class="text-gray-500 mb-6">
        Ajukan perpanjangan masa sewa kamar Anda.
    </p>

    <div class="bg-gray-50 rounded-lg p-4 mb-5">

        <div class="flex justify-between mb-3">
            <span>Kamar</span>
            <strong>
                {{ $contract->room->nomor_kamar }}
            </strong>
        </div>

        <div class="flex justify-between mb-3">
            <span>Tanggal Akhir Saat Ini</span>
            <strong>
                {{ $contract->end_date->format('d M Y') }}
            </strong>
        </div>

        <div class="flex justify-between">
            <span>Harga Kamar per Bulan</span>
            <strong>
                Rp{{ number_format(
                    $contract->harga_sewa ?? $contract->room->harga,
                    0,
                    ',',
                    '.'
                ) }}
            </strong>
        </div>

    </div>

    <form
        action="{{ route(
            'penghuni.sewa.perpanjangan.store',
            $contract
        ) }}"
        method="POST"
    >

        @csrf

        <label class="block font-medium mb-2">
            Durasi Tambahan
        </label>

        <select
            name="durasi_tambahan"
            class="w-full border rounded-lg p-3 mb-5"
            required
        >
            <option value="">Pilih Durasi</option>

            @for($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}">
                    {{ $i }} Bulan
                </option>
            @endfor

        </select>

        @error('durasi_tambahan')
            <p class="text-red-500 text-sm mb-3">
                {{ $message }}
            </p>
        @enderror

        <button
            type="submit"
            class="w-full bg-blue-600 text-white rounded-lg py-3"
        >
            Ajukan Perpanjangan
        </button>

    </form>

</div>

@endsection
