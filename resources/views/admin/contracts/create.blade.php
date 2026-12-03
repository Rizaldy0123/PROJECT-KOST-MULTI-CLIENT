@extends('layouts.app')

@section('title', 'Buat Kontrak Sewa - KostWangi')

@section('content')
<div class="w-full max-w-4xl mx-auto space-y-6">

    <div>
        <a href="{{ route('admin.contracts.index') }}"
           class="inline-flex text-sm text-gray-500 hover:text-blue-600 mb-3">
            ← Kembali ke Daftar Kontrak
        </a>

        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
            Buat Kontrak Sewa Baru
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Lengkapi informasi penghuni, kamar, dan masa sewa.
        </p>
    </div>

    <div class="text-xs text-gray-500">
        <span class="text-red-500 font-bold">*</span> Wajib diisi.
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
            <p class="font-semibold text-sm mb-2">Periksa kembali data berikut:</p>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.contracts.store') }}"
          method="POST"
          class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        @csrf

        <div class="p-4 sm:p-6 lg:p-8 space-y-6">

            <div class="border-b border-gray-100 pb-4">
                <h2 class="font-bold text-gray-800">Informasi Penyewa dan Kamar</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Pilih penghuni dan kamar yang akan disewa.
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Pilih Penghuni <span class="text-red-500">*</span>
                </label>

                <select name="client_user_id" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">-- Pilih Penghuni --</option>
                    @foreach($users as $item)
                        <option value="{{ $item->id }}"
                            {{ old('client_user_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->user->name ?? $item->user->nama ?? 'Tanpa Nama' }}
                            ({{ $item->user->email ?? '-' }})
                        </option>
                    @endforeach
                </select>

                @error('client_user_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Pilih Kamar Tersedia <span class="text-red-500">*</span>
                </label>

                <select name="room_id" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">-- Pilih Kamar --</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}"
                            {{ old('room_id') == $room->id ? 'selected' : '' }}>
                            Kamar {{ $room->nomor_kamar }} -
                            {{ $room->property->nama_properti }}
                            (Rp {{ number_format($room->harga, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>

                @error('room_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-b border-gray-100 pb-4 pt-2">
                <h2 class="font-bold text-gray-800">Masa Sewa</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Tentukan tanggal mulai dan berakhirnya kontrak.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tanggal Mulai <span class="text-red-500">*</span>
                    </label>

                    <input type="date"
                           name="start_date"
                           value="{{ old('start_date') }}"
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">

                    @error('start_date')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tanggal Selesai <span class="text-red-500">*</span>
                    </label>

                    <input type="date"
                           name="end_date"
                           value="{{ old('end_date') }}"
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">

                    @error('end_date')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Status Kontrak <span class="text-red-500">*</span>
                </label>

                <select name="status"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>
                        Selesai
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

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 p-4 sm:px-8 sm:py-5 bg-gray-50 border-t border-gray-100">
            <a href="{{ route('admin.contracts.index') }}"
               class="inline-flex justify-center px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex justify-center px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700">
                Simpan Kontrak
            </button>
        </div>

    </form>
</div>
@endsection
