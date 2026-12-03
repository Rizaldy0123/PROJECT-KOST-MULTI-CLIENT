```blade
@extends('layouts.app')

@section('title', 'Tambah Unit Kamar - KostWangi')

@section('content')
<div class="mx-auto w-full max-w-4xl space-y-6">

    <!-- Header -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-blue-600">Manajemen Kamar</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800">
                Tambah Unit Kamar
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan unit kamar baru ke properti KostWangi.
            </p>
        </div>

        <a href="{{ route('admin.rooms.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
            Kembali
        </a>
    </div>

    <!-- Form -->
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-5 py-4 sm:px-7">
            <h2 class="font-semibold text-gray-800">
                Informasi Unit Kamar
            </h2>
            <p class="mt-1 text-xs text-gray-500">
                Lengkapi seluruh informasi unit kamar berikut.
            </p>
            <p class="mt-2 text-xs text-gray-500">
                <span class="font-semibold text-red-500">*</span>
                Wajib diisi. Field tanpa tanda bintang bersifat opsional.
            </p>
        </div>

        <form action="{{ route('admin.rooms.store') }}"
              method="POST"
              class="space-y-6 p-5 sm:p-7">

            @csrf

            <!-- Ringkasan Error -->
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                    <p class="text-sm font-semibold text-red-700">
                        Form belum dapat disimpan. Periksa kembali:
                    </p>
                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Properti -->
            <div>
                <label for="property_id" class="mb-2 block text-sm font-semibold text-gray-700">
                    Pilih Properti Kost <span class="text-red-500">*</span>
                </label>

                <select
                    id="property_id"
                    name="property_id"
                    required
                    aria-invalid="{{ $errors->has('property_id') ? 'true' : 'false' }}"
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 @error('property_id') border-red-500 @enderror"
                >
                    <option value="">-- Pilih Properti --</option>

                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}"
                            {{ old('property_id') == $prop->id ? 'selected' : '' }}>
                            {{ $prop->nama_properti }}
                        </option>
                    @endforeach
                </select>

                @error('property_id')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tipe dan Nomor Kamar -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <label for="tipe_kamar_id" class="mb-2 block text-sm font-semibold text-gray-700">
                        Pilih Tipe Kamar <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="tipe_kamar_id"
                        name="tipe_kamar_id"
                        required
                        aria-invalid="{{ $errors->has('tipe_kamar_id') ? 'true' : 'false' }}"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 @error('tipe_kamar_id') border-red-500 @enderror"
                    >
                        <option value="">-- Pilih Tipe Kamar --</option>

                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}"
                                {{ old('tipe_kamar_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->nama_tipe }}
                                (Rp {{ number_format($type->harga_default, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>

                    @error('tipe_kamar_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nomor_kamar" class="mb-2 block text-sm font-semibold text-gray-700">
                        Nomor Kamar <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="nomor_kamar"
                        name="nomor_kamar"
                        value="{{ old('nomor_kamar') }}"
                        placeholder="Contoh: 101"
                        maxlength="10"
                        required
                        aria-invalid="{{ $errors->has('nomor_kamar') ? 'true' : 'false' }}"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 @error('nomor_kamar') border-red-500 @enderror"
                    >

                    @error('nomor_kamar')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Lantai, Harga, Status -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                <div>
                    <label for="lantai" class="mb-2 block text-sm font-semibold text-gray-700">
                        Lantai <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="lantai"
                        name="lantai"
                        value="{{ old('lantai', 1) }}"
                        min="1"
                        step="1"
                        required
                        placeholder="Contoh: 1"
                        aria-invalid="{{ $errors->has('lantai') ? 'true' : 'false' }}"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 @error('lantai') border-red-500 @enderror"
                    >

                    @error('lantai')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="harga" class="mb-2 block text-sm font-semibold text-gray-700">
                        Harga Sewa Bulanan <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-medium text-gray-500">
                            Rp
                        </span>

                        <input
                            type="number"
                            id="harga"
                            name="harga"
                            value="{{ old('harga') }}"
                            min="0"
                            step="0.01"
                            required
                            placeholder="750000"
                            aria-invalid="{{ $errors->has('harga') ? 'true' : 'false' }}"
                            class="w-full rounded-xl border border-gray-300 py-3 pl-12 pr-4 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 @error('harga') border-red-500 @enderror"
                        >
                    </div>

                    @error('harga')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-semibold text-gray-700">
                        Status Kamar <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="status"
                        name="status"
                        required
                        aria-invalid="{{ $errors->has('status') ? 'true' : 'false' }}"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 @error('status') border-red-500 @enderror"
                    >
                        <option value="tersedia" {{ old('status', 'tersedia') == 'tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>

                        <option value="terisi" {{ old('status') == 'terisi' ? 'selected' : '' }}>
                            Terisi
                        </option>

                        <option value="perbaikan" {{ old('status') == 'perbaikan' ? 'selected' : '' }}>
                            Perbaikan
                        </option>
                    </select>

                    @error('status')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Informasi -->
            <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                <p class="text-sm font-semibold text-blue-800">
                    Informasi Pengisian
                </p>

                <ul class="mt-2 space-y-1 text-xs leading-5 text-blue-700">
                    <li>• Pilih properti yang akan memiliki unit kamar ini.</li>
                    <li>• Pilih tipe kamar sesuai fasilitas yang tersedia.</li>
                    <li>• Masukkan nomor kamar dan lantai dengan benar.</li>
                    <li>• Tentukan harga sewa bulanan dan status awal kamar.</li>
                </ul>
            </div>

            <!-- Tombol -->
            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ route('admin.rooms.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Simpan Unit Kamar
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
```