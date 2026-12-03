
@extends('layouts.app')

@section('title', 'Edit Tipe Kamar - KostWangi')

@section('content')
<div class="mx-auto w-full max-w-3xl space-y-6">

    <!-- Header -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-blue-600">Pengaturan Kamar</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800">
                Edit Tipe Kamar
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi tipe kamar dan fasilitas yang tersedia.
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
                Informasi Tipe Kamar
            </h2>
            <p class="mt-1 text-xs text-gray-500">
                Pastikan informasi yang dimasukkan sudah benar.
            </p>
        </div>

        <form action="{{ route('admin.room-types.update', $roomType->id) }}"
              method="POST"
              class="space-y-6 p-5 sm:p-7">

            @csrf
            @method('PUT')

            <!-- Ringkasan Error -->
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                    <p class="text-sm font-semibold text-red-700">
                        Data belum berhasil diperbarui.
                    </p>
                    <p class="mt-1 text-xs text-red-600">
                        Periksa kembali kolom yang ditandai di bawah.
                    </p>
                </div>
            @endif

            <!-- Nama Tipe -->
            <div>
                <label for="nama_tipe" class="mb-2 block text-sm font-semibold text-gray-700">
                    Nama Tipe Kamar <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="nama_tipe"
                    name="nama_tipe"
                    value="{{ old('nama_tipe', $roomType->nama_tipe) }}"
                    placeholder="Contoh: Deluxe AC"
                    required
                    maxlength="100"
                    aria-invalid="{{ $errors->has('nama_tipe') ? 'true' : 'false' }}"
                    class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 {{ $errors->has('nama_tipe') ? 'border-red-500' : 'border-gray-300' }}"
                >

                @error('nama_tipe')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga dan Kapasitas -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <!-- Harga -->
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
                            value="{{ old('harga_default', $roomType->harga_default) }}"
                            placeholder="Contoh: 750000"
                            min="0"
                            step="0.01"
                            required
                            aria-invalid="{{ $errors->has('harga_default') ? 'true' : 'false' }}"
                            class="w-full rounded-xl border py-3 pl-12 pr-4 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 {{ $errors->has('harga_default') ? 'border-red-500' : 'border-gray-300' }}"
                        >
                    </div>

                    @error('harga_default')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1.5 text-xs text-gray-400">
                        Masukkan harga sewa per bulan.
                    </p>
                </div>

                <!-- Kapasitas -->
                <div>
                    <label for="kapasitas" class="mb-2 block text-sm font-semibold text-gray-700">
                        Kapasitas (Orang) <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="kapasitas"
                        name="kapasitas"
                        value="{{ old('kapasitas', $roomType->kapasitas) }}"
                        placeholder="Contoh: 2"
                        min="1"
                        step="1"
                        required
                        aria-invalid="{{ $errors->has('kapasitas') ? 'true' : 'false' }}"
                        class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 {{ $errors->has('kapasitas') ? 'border-red-500' : 'border-gray-300' }}"
                    >

                    @error('kapasitas')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1.5 text-xs text-gray-400">
                        Jumlah maksimal penghuni kamar.
                    </p>
                </div>

            </div>

            <!-- Deskripsi -->
            <div>
                <label for="deskripsi" class="mb-2 block text-sm font-semibold text-gray-700">
                    Deskripsi / Fasilitas
                    <span class="font-normal text-gray-400">(Opsional)</span>
                </label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="4"
                    placeholder="Contoh: AC, kamar mandi dalam, kasur queen, lemari."
                    aria-invalid="{{ $errors->has('deskripsi') ? 'true' : 'false' }}"
                    class="w-full resize-y rounded-xl border px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 {{ $errors->has('deskripsi') ? 'border-red-500' : 'border-gray-300' }}"
                >{{ old('deskripsi', $roomType->deskripsi) }}</textarea>

                @error('deskripsi')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror

                <p class="mt-1.5 text-xs text-gray-400">
                    Jelaskan fasilitas yang tersedia pada tipe kamar ini.
                </p>
            </div>

            <!-- Keterangan -->
            <p class="text-xs text-gray-500">
                <span class="font-semibold text-red-500">*</span>
                Wajib diisi. Kolom bertanda Opsional boleh dikosongkan.
            </p>

            <!-- Informasi -->
            <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                <p class="text-sm font-semibold text-blue-800">
                    Informasi
                </p>
                <p class="mt-1 text-xs leading-5 text-blue-700">
                    Perubahan akan disimpan pada tipe kamar yang sedang dipilih.
                    Periksa kembali data sebelum menekan tombol perbarui.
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
                    Perbarui Tipe Kamar
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
