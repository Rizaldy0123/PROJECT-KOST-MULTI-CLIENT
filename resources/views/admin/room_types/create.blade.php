
@extends('layouts.app')

@section('title', 'Tambah Tipe Kamar - KostWangi')

@section('content')
<div class="mx-auto w-full max-w-3xl space-y-6">

    <!-- Header -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-blue-600">Pengaturan Kamar</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800">
                Tambah Tipe Kamar
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan tipe kamar baru beserta harga dan kapasitasnya.
            </p>
        </div>

        <a href="{{ route('admin.room-types.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
            Kembali
        </a>
    </div>

    <!-- Form -->
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-5 py-4 sm:px-7">
            <h2 class="font-semibold text-gray-800">
                Informasi Tipe Kamar Baru
            </h2>
            <p class="mt-1 text-xs text-gray-500">
                Lengkapi informasi berikut untuk menambahkan tipe kamar.
            </p>
        </div>

        <form action="{{ route('admin.room-types.store') }}"
              method="POST"
              class="space-y-6 p-5 sm:p-7">

            @csrf

            <!-- Nama Tipe -->
            <div>
                <label for="nama_tipe" class="mb-2 block text-sm font-semibold text-gray-700">
                    Nama Tipe Kamar <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="nama_tipe"
                    name="nama_tipe"
                    value="{{ old('nama_tipe') }}"
                    placeholder="Contoh: Deluxe AC"
                    maxlength="100"
                    required
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 @error('nama_tipe') border-red-500 @enderror"
                >

                @error('nama_tipe')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga dan Kapasitas -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <label for="harga_default" class="mb-2 block text-sm font-semibold text-gray-700">
                        Harga Bulanan Default (Rp) <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-medium text-gray-500">
                            Rp
                        </span>

                        <input
                            type="number"
                            id="harga_default"
                            name="harga_default"
                            value="{{ old('harga_default') }}"
                            placeholder="Contoh: 750000"
                            min="0"
                            step="0.01"
                            required
                            class="w-full rounded-xl border border-gray-300 py-3 pl-12 pr-4 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 @error('harga_default') border-red-500 @enderror"
                        >
                    </div>

                    @error('harga_default')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1.5 text-xs text-gray-400">
                        Masukkan harga sewa kamar per bulan.
                    </p>
                </div>

                <div>
                    <label for="kapasitas" class="mb-2 block text-sm font-semibold text-gray-700">
                        Kapasitas (Orang) <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="kapasitas"
                        name="kapasitas"
                        value="{{ old('kapasitas', 1) }}"
                        placeholder="Contoh: 2"
                        min="1"
                        step="1"
                        required
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 @error('kapasitas') border-red-500 @enderror"
                    >

                    @error('kapasitas')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1.5 text-xs text-gray-400">
                        Jumlah maksimal penghuni dalam satu kamar.
                    </p>
                </div>

            </div>

            <!-- Deskripsi -->
            <div>
                <label for="deskripsi" class="mb-2 block text-sm font-semibold text-gray-700">
                    Deskripsi / Fasilitas
                </label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="4"
                    placeholder="Contoh: AC, kamar mandi dalam, kasur queen, lemari."
                    class="w-full resize-y rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 @error('deskripsi') border-red-500 @enderror"
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror

                <p class="mt-1.5 text-xs text-gray-400">
                    Tuliskan fasilitas yang tersedia pada tipe kamar ini.
                </p>
            </div>

            <!-- Informasi -->
            <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                <p class="text-sm font-semibold text-blue-800">
                    Informasi
                </p>
                <p class="mt-1 text-xs leading-5 text-blue-700">
                    Tipe kamar yang ditambahkan akan tersedia pada pengelolaan kamar.
                    Pastikan nama, harga, dan kapasitas sudah sesuai.
                </p>
            </div>

            <!-- Tombol -->
            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ route('admin.room-types.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Simpan Tipe Kamar
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
