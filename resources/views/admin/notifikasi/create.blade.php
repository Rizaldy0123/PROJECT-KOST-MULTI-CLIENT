
@extends('layouts.app')

@section('title', 'Kirim Notifikasi - KostWangi')

@section('content')
<div class="w-full max-w-3xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('admin.notifikasi.index') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-blue-600 mb-3">
            <span>&larr;</span>
            Kembali ke Notifikasi
        </a>

        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
            Kirim Notifikasi
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kirim informasi atau pengumuman kepada penghuni KostWangi.
        </p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">

        {{-- Error Validasi --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg mb-6">
                <p class="font-semibold text-sm mb-2">
                    Periksa kembali data yang dimasukkan:
                </p>

                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.notifikasi.store') }}"
              method="POST"
              class="space-y-6">

            @csrf

            {{-- Tujuan Notifikasi --}}
            <div>
                <label for="tujuan" class="block text-sm font-semibold text-gray-700 mb-2">
                    Tujuan Notifikasi
                    <span class="text-red-500">*</span>
                </label>

                <select name="tujuan"
                        id="tujuan"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="semua" {{ old('tujuan', 'semua') == 'semua' ? 'selected' : '' }}>
                        Semua Penghuni
                    </option>

                    <option value="tertentu" {{ old('tujuan') == 'tertentu' ? 'selected' : '' }}>
                        Penghuni Tertentu
                    </option>
                </select>

                <p class="text-xs text-gray-400 mt-2">
                    Tentukan siapa saja yang akan menerima notifikasi ini.
                </p>
            </div>

            {{-- Pilih Penghuni --}}
            <div id="pilih-penghuni"
                 class="{{ old('tujuan') == 'tertentu' ? '' : 'hidden' }}">

                <label for="user_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    Pilih Penghuni
                    <span class="text-red-500">*</span>
                </label>

                <select name="user_id"
                        id="user_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    <option value="">-- Pilih Penghuni --</option>

                    @foreach ($penghuni as $item)
                        <option value="{{ $item->user_id }}"
                            {{ old('user_id') == $item->user_id ? 'selected' : '' }}>
                            {{ $item->user->name ?? $item->user->nama ?? 'Tanpa Nama' }}
                            ({{ $item->user->email ?? '-' }})
                        </option>
                    @endforeach

                </select>

                @if($penghuni->isEmpty())
                    <p class="text-xs text-orange-600 mt-2">
                        Belum ada penghuni aktif yang tersedia.
                    </p>
                @endif
            </div>

            {{-- Kategori --}}
            <div>
                <label for="tipe_notifikasi" class="block text-sm font-semibold text-gray-700 mb-2">
                    Kategori Notifikasi
                    <span class="text-red-500">*</span>
                </label>

                <select name="tipe_notifikasi"
                        id="tipe_notifikasi"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    <option value="pengumuman" {{ old('tipe_notifikasi', 'pengumuman') == 'pengumuman' ? 'selected' : '' }}>
                        Pengumuman
                    </option>

                    <option value="tagihan" {{ old('tipe_notifikasi') == 'tagihan' ? 'selected' : '' }}>
                        Tagihan
                    </option>

                    <option value="pembayaran" {{ old('tipe_notifikasi') == 'pembayaran' ? 'selected' : '' }}>
                        Pembayaran
                    </option>

                    <option value="pemeliharaan" {{ old('tipe_notifikasi') == 'pemeliharaan' ? 'selected' : '' }}>
                        Pemeliharaan
                    </option>

                    <option value="kontrak" {{ old('tipe_notifikasi') == 'kontrak' ? 'selected' : '' }}>
                        Kontrak
                    </option>

                </select>
            </div>

            {{-- Isi Pesan --}}
            <div>
                <label for="pesan" class="block text-sm font-semibold text-gray-700 mb-2">
                    Isi Notifikasi
                    <span class="text-red-500">*</span>
                </label>

                <textarea name="pesan"
                          id="pesan"
                          rows="5"
                          maxlength="500"
                          required
                          placeholder="Tuliskan informasi atau pengumuman untuk penghuni..."
                          class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm
                                 focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                 resize-y">{{ old('pesan') }}</textarea>

                <div class="flex justify-between items-center mt-2">
                    <p class="text-xs text-gray-400">
                        Maksimal 500 karakter.
                    </p>

                    <p class="text-xs text-gray-400">
                        <span id="jumlah-karakter">{{ strlen(old('pesan', '')) }}</span>/500
                    </p>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-100">

                <a href="{{ route('admin.notifikasi.index') }}"
                   class="inline-flex justify-center items-center px-5 py-3
                          border border-gray-300 rounded-lg text-sm font-medium
                          text-gray-700 hover:bg-gray-50 transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex justify-center items-center px-5 py-3
                               bg-blue-600 text-white rounded-lg text-sm font-semibold
                               hover:bg-blue-700 transition">
                    Kirim Notifikasi
                </button>

            </div>

        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tujuan = document.getElementById('tujuan');
        const pilihPenghuni = document.getElementById('pilih-penghuni');
        const userId = document.getElementById('user_id');

        const pesan = document.getElementById('pesan');
        const jumlahKarakter = document.getElementById('jumlah-karakter');

        function aturTujuan() {
            const tertentu = tujuan.value === 'tertentu';

            pilihPenghuni.classList.toggle('hidden', !tertentu);
            userId.required = tertentu;
        }

        function hitungKarakter() {
            jumlahKarakter.textContent = pesan.value.length;
        }

        tujuan.addEventListener('change', aturTujuan);
        pesan.addEventListener('input', hitungKarakter);

        aturTujuan();
        hitungKarakter();
    });
</script>
@endsection
