@extends('layouts.app')

@section('title', 'Buat Tiket Perbaikan - KostWangi')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Buat Tiket Perbaikan</h1>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan laporan kerusakan atau fasilitas kost yang membutuhkan penanganan.
            </p>
        </div>

        <a href="{{ route('admin.maintenance.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
    </div>

    {{-- Form --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-5 sm:px-7">
            <h2 class="text-lg font-semibold text-gray-800">Informasi Laporan</h2>
            <p class="mt-1 text-sm text-gray-500">
                Lengkapi informasi kamar, pelapor, dan detail kerusakan.
            </p>
            <p class="mt-2 text-xs text-gray-500">
                <span class="font-semibold text-red-500">*</span>
                Wajib diisi. Field tanpa tanda bintang bersifat opsional.
            </p>
        </div>

        <form action="{{ route('admin.maintenance.store') }}"
              method="POST"
              class="space-y-6 p-5 sm:p-7">

            @csrf

            {{-- Ringkasan Error --}}
            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                    <div class="flex items-start gap-2">
                        <svg class="mt-0.5 h-5 w-5 flex-shrink-0 text-red-600"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>

                        <div>
                            <p class="text-sm font-semibold text-red-800">
                                Form belum dapat disimpan. Periksa kembali:
                            </p>
                            <ul class="mt-1 list-inside list-disc space-y-1 text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Informasi Kamar dan Pelapor --}}
            <div>
                <h3 class="mb-4 text-sm font-semibold text-gray-800">
                    Informasi Kamar dan Pelapor
                </h3>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- Pilih Kamar --}}
                    <div>
                        <label for="room_id" class="mb-2 block text-sm font-medium text-gray-700">
                            Pilih Kamar <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="room_id"
                            id="room_id"
                            required
                            aria-invalid="{{ $errors->has('room_id') ? 'true' : 'false' }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 @error('room_id') border-red-500 @enderror"
                        >
                            <option value="">-- Pilih Kamar --</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}"
                                    {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                    Kamar {{ $room->nomor_kamar }}
                                    ({{ $room->property->nama_properti ?? '' }})
                                </option>
                            @endforeach
                        </select>

                        @error('room_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Pelapor --}}
                    <div>
                        <label for="pelapor_id" class="mb-2 block text-sm font-medium text-gray-700">
                            Pelapor (Penghuni) <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="pelapor_id"
                            id="pelapor_id"
                            required
                            aria-invalid="{{ $errors->has('pelapor_id') ? 'true' : 'false' }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 @error('pelapor_id') border-red-500 @enderror"
                        >
                            <option value="">-- Pilih Pelapor --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('pelapor_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->user->name ?? $user->user->nama ?? 'Tanpa Nama' }}
                                    ({{ $user->user->email ?? '-' }})
                                </option>
                            @endforeach
                        </select>

                        @error('pelapor_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="border-t border-gray-100"></div>

            {{-- Detail Kerusakan --}}
            <div>
                <h3 class="mb-4 text-sm font-semibold text-gray-800">
                    Detail Kerusakan
                </h3>

                <div class="space-y-5">

                    {{-- Judul Masalah --}}
                    <div>
                        <label for="judul" class="mb-2 block text-sm font-medium text-gray-700">
                            Judul Masalah <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="judul"
                            id="judul"
                            value="{{ old('judul') }}"
                            maxlength="100"
                            required
                            placeholder="Contoh: Kran air kamar mandi bocor"
                            aria-invalid="{{ $errors->has('judul') ? 'true' : 'false' }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 @error('judul') border-red-500 @enderror"
                        >

                        @error('judul')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-1 text-xs text-gray-400">
                            Maksimal 100 karakter.
                        </p>
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <label for="deskripsi" class="mb-2 block text-sm font-medium text-gray-700">
                            Detail Kerusakan / Deskripsi
                            <span class="text-red-500">*</span>
                        </label>

                        <textarea
                            name="deskripsi"
                            id="deskripsi"
                            rows="5"
                            maxlength="500"
                            required
                            placeholder="Jelaskan detail kerusakan yang terjadi..."
                            aria-invalid="{{ $errors->has('deskripsi') ? 'true' : 'false' }}"
                            class="w-full resize-y rounded-lg border border-gray-300 px-3 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 @error('deskripsi') border-red-500 @enderror"
                        >{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-1 text-xs text-gray-400">
                            Maksimal 500 karakter.
                        </p>
                    </div>

                </div>
            </div>

            <div class="border-t border-gray-100"></div>

            {{-- Status --}}
            <div>
                <h3 class="mb-4 text-sm font-semibold text-gray-800">
                    Status Penanganan
                </h3>

                <div>
                    <label for="status" class="mb-2 block text-sm font-medium text-gray-700">
                        Status Awal <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="status"
                        id="status"
                        required
                        aria-invalid="{{ $errors->has('status') ? 'true' : 'false' }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 md:max-w-md @error('status') border-red-500 @enderror"
                    >
                        <option value="diajukan" {{ old('status', 'diajukan') == 'diajukan' ? 'selected' : '' }}>
                            Diajukan
                        </option>
                        <option value="diproses" {{ old('status') == 'diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>
                        <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="ditolak" {{ old('status') == 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                    </select>

                    @error('status')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ route('admin.maintenance.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:ring-4 focus:ring-blue-100"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Laporan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
