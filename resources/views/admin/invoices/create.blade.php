@extends('layouts.app')

@section('title', 'Buat Tagihan - KostWangi')

@section('content')
<div class="w-full max-w-4xl mx-auto space-y-6">

    <div>
        <a href="{{ route('admin.invoices.index') }}"
           class="inline-flex items-center text-sm text-gray-500 hover:text-blue-600 mb-3">
            ← Kembali ke Daftar Tagihan
        </a>

        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
            Buat Tagihan Baru
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Buat tagihan pembayaran untuk penghuni kost.
        </p>
    </div>

    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
            <p class="font-semibold text-sm mb-2">Terdapat kesalahan pengisian:</p>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.invoices.store') }}"
          method="POST"
          class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        @csrf

        <div class="p-4 sm:p-6 lg:p-8 space-y-6">

            <p class="text-xs text-gray-500">
                <span class="text-red-500 font-bold">*</span>
                Wajib diisi.
            </p>

            <div class="border-b border-gray-100 pb-4">
                <h2 class="font-bold text-gray-800">Informasi Penghuni</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Pilih kontrak aktif yang akan diberikan tagihan.
                </p>
            </div>

            {{-- Kontrak --}}
            <div>
                <label for="room_assignment_id"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Pilih Kontrak / Penghuni
                    <span class="text-red-500">*</span>
                </label>

                <select name="room_assignment_id"
                        id="room_assignment_id"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    <option value="">-- Pilih Kontrak Aktif --</option>

                    @foreach ($contracts as $contract)
                        <option value="{{ $contract->id }}"
                            {{ old('room_assignment_id') == $contract->id ? 'selected' : '' }}>
                            {{ $contract->user->nama ?? $contract->user->name ?? 'Penghuni' }}
                            - Kamar {{ $contract->room->nomor_kamar ?? '' }}
                            ({{ $contract->room->property->nama_properti ?? '' }})
                        </option>
                    @endforeach
                </select>

                @error('room_assignment_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-b border-gray-100 pb-4 pt-2">
                <h2 class="font-bold text-gray-800">Rincian Tagihan</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Tentukan jenis dan nominal pembayaran.
                </p>
            </div>

            {{-- Jenis dan Jumlah --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="jenis_tagihan"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Jenis Tagihan
                        <span class="text-red-500">*</span>
                    </label>

                    <select name="jenis_tagihan"
                            id="jenis_tagihan"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="sewa" {{ old('jenis_tagihan', 'sewa') == 'sewa' ? 'selected' : '' }}>Sewa</option>
                        <option value="listrik" {{ old('jenis_tagihan') == 'listrik' ? 'selected' : '' }}>Listrik</option>
                        <option value="air" {{ old('jenis_tagihan') == 'air' ? 'selected' : '' }}>Air</option>
                        <option value="denda" {{ old('jenis_tagihan') == 'denda' ? 'selected' : '' }}>Denda</option>
                        <option value="lainnya" {{ old('jenis_tagihan') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>

                    @error('jenis_tagihan')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jumlah"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Jumlah Tagihan (Rp)
                        <span class="text-red-500">*</span>
                    </label>

                    <input type="number"
                           name="jumlah"
                           id="jumlah"
                           value="{{ old('jumlah') }}"
                           required
                           min="0"
                           step="any"
                           placeholder="Contoh: 750000"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">

                    @error('jumlah')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Tanggal dan Status --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="tanggal_jatuh_tempo"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Tanggal Jatuh Tempo
                        <span class="text-red-500">*</span>
                    </label>

                    <input type="date"
                           name="tanggal_jatuh_tempo"
                           id="tanggal_jatuh_tempo"
                           value="{{ old('tanggal_jatuh_tempo') }}"
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">

                    @error('tanggal_jatuh_tempo')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Status Pembayaran
                        <span class="text-red-500">*</span>
                    </label>

                    <select name="status"
                            id="status"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="belum_bayar" {{ old('status', 'belum_bayar') == 'belum_bayar' ? 'selected' : '' }}>
                            Belum Lunas
                        </option>
                        <option value="lunas" {{ old('status') == 'lunas' ? 'selected' : '' }}>
                            Lunas
                        </option>
                        <option value="terlambat" {{ old('status') == 'terlambat' ? 'selected' : '' }}>
                            Terlambat
                        </option>
                        <option value="dibatalkan" {{ old('status') == 'dibatalkan' ? 'selected' : '' }}>
                            Dibatalkan
                        </option>
                    </select>

                    @error('status')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 p-4 sm:px-8 sm:py-5 bg-gray-50 border-t border-gray-100">

            <a href="{{ route('admin.invoices.index') }}"
               class="inline-flex justify-center items-center px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex justify-center items-center px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition">
                Simpan Tagihan
            </button>

        </div>

    </form>
</div>
@endsection
