@extends('layouts.app')

@section('title', 'Edit Properti - KostWangi')

@section('content')
<div class="w-full max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('admin.properties.index') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-blue-600 mb-3">
            ← Kembali ke Daftar Properti
        </a>

        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
            Edit Properti
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi properti kost Anda.
        </p>
    </div>

    {{-- Error Validasi --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
            <p class="font-semibold text-sm mb-2">Terdapat kesalahan pada pengisian form:</p>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('admin.properties.update', $property->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        @csrf
        @method('PUT')

        <div class="p-4 sm:p-6 lg:p-8 space-y-6">

            {{-- Keterangan wajib --}}
            <p class="text-xs text-gray-500">
                <span class="text-red-500 font-bold">*</span>
                Wajib diisi.
            </p>

            <div class="border-b border-gray-100 pb-4">
                <h2 class="font-bold text-gray-800">Informasi Properti</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Periksa kembali data sebelum menyimpan perubahan.
                </p>
            </div>

            {{-- Nama Properti --}}
            <div>
                <label for="nama_properti" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama Properti / Gedung <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       id="nama_properti"
                       name="nama_properti"
                       value="{{ old('nama_properti', $property->nama_properti) }}"
                       required
                       maxlength="100"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">

                @error('nama_properti')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Alamat --}}
            <div>
                <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">
                    Alamat Lengkap <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       id="alamat"
                       name="alamat"
                       value="{{ old('alamat', $property->alamat) }}"
                       required
                       maxlength="255"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">

                @error('alamat')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">
                    Deskripsi Properti
                    <span class="text-gray-400 font-normal">(Opsional)</span>
                </label>

                <textarea id="deskripsi"
                          name="deskripsi"
                          rows="4"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-y">{{ old('deskripsi', $property->deskripsi) }}</textarea>

                @error('deskripsi')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Foto Lama --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Foto Kost Saat Ini
                </label>

                @if($property->foto)
                    <img src="{{ asset('storage/' . $property->foto) }}"
                         alt="Foto {{ $property->nama_properti }}"
                         class="w-full max-w-md h-48 sm:h-56 object-cover rounded-xl border border-gray-200">

                    <p class="text-xs text-gray-500 mt-2">
                        Foto yang tersimpan saat ini.
                    </p>
                @else
                    <div class="w-full max-w-md h-44 bg-gray-50 border border-dashed border-gray-300 rounded-xl flex flex-col items-center justify-center text-gray-400">
                        <span class="text-3xl mb-2">🏠</span>
                        <span class="text-sm">Belum ada foto kost</span>
                    </div>
                @endif
            </div>

            {{-- Upload Foto Baru --}}
            <div>
                <label for="foto" class="block text-sm font-semibold text-gray-700 mb-2">
                    Ganti Foto Kost
                    <span class="text-gray-400 font-normal">(Opsional)</span>
                </label>

                <div class="border border-dashed border-gray-300 rounded-xl p-4 sm:p-5 bg-gray-50">
                    <input type="file"
                           id="foto"
                           name="foto"
                           accept="image/jpeg,image/png,image/webp"
                           class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">

                    <p class="text-xs text-gray-500 mt-3">
                        Format JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti foto.
                    </p>

                    <div id="preview-container" class="hidden mt-4">
                        <p class="text-xs font-medium text-gray-600 mb-2">Preview foto baru:</p>
                        <img id="preview-foto"
                             src=""
                             alt="Preview foto baru"
                             class="w-full max-w-sm h-48 object-cover rounded-lg border border-gray-200">
                    </div>
                </div>

                @error('foto')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                    Status Properti <span class="text-red-500">*</span>
                </label>

                <select id="status"
                        name="status"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    <option value="aktif" {{ old('status', $property->status) == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="nonaktif" {{ old('status', $property->status) == 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>

                @error('status')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Tombol --}}
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 p-4 sm:px-8 sm:py-5 bg-gray-50 border-t border-gray-100">
            <a href="{{ route('admin.properties.index') }}"
               class="inline-flex justify-center items-center px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex justify-center items-center px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition shadow-sm">
                Perbarui Properti
            </button>
        </div>

    </form>
</div>

<script>
    document.getElementById('foto').addEventListener('change', function (event) {
        const file = event.target.files[0];
        const container = document.getElementById('preview-container');
        const preview = document.getElementById('preview-foto');

        if (file && file.type.startsWith('image/')) {
            preview.src = URL.createObjectURL(file);
            container.classList.remove('hidden');
        } else {
            preview.src = '';
            container.classList.add('hidden');
        }
    });
</script>
@endsection
