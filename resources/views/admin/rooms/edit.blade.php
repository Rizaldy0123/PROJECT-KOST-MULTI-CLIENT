@extends('layouts.app')

@section('title', 'Edit Unit Kamar - KostWangi')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.rooms.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke Data Kamar</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Kamar {{ $room->nomor_kamar }}</h1>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Galeri Foto Saat Ini (Hapus Satuan) --}}
    @if($room->photos->count())
        <div class="bg-white rounded-xl shadow p-6 mb-6">
            <h2 class="text-sm font-bold text-gray-700 mb-3">Galeri Foto Kamar Saat Ini ({{ $room->photos->count() }} Foto)</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($room->photos as $photo)
                    <div class="relative group border rounded-lg overflow-hidden">
                        <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="Foto Kamar" class="w-full h-28 object-cover">
                        @if($photo->is_primary)
                            <span class="absolute top-1.5 left-1.5 bg-blue-600 text-white text-[10px] px-2 py-0.5 rounded font-semibold">Utama</span>
                        @endif
                        <form action="{{ route('admin.rooms.photos.destroy', $photo->id) }}" method="POST"
                            onsubmit="return confirm('Hapus foto ini?');" class="absolute top-1.5 right-1.5">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white text-xs px-2 py-0.5 rounded shadow hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow p-6">
        <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Properti Kost</label>
                    <select name="property_id" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        @foreach($properties as $property)
                            <option value="{{ $property->id }}" {{ old('property_id', $room->property_id) == $property->id ? 'selected' : '' }}>
                                {{ $property->nama_properti }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tipe Kamar</label>
                    <select name="tipe_kamar_id" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}" {{ old('tipe_kamar_id', $room->tipe_kamar_id) == $type->id ? 'selected' : '' }}>
                                {{ $type->nama_tipe }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Kamar</label>
                    <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar', $room->nomor_kamar) }}" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Lantai</label>
                    <input type="number" name="lantai" value="{{ old('lantai', $room->lantai ?? 1) }}" min="1" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Sewa / Bulan (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', $room->harga) }}" min="0" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Fasilitas Kamar</label>
                <textarea name="fasilitas" rows="3"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('fasilitas', $room->fasilitas) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Status Ketersediaan</label>
                <select name="status" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <option value="tersedia" {{ old('status', $room->status) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="terisi" {{ old('status', $room->status) === 'terisi' ? 'selected' : '' }}>Terisi</option>
                    <option value="perbaikan" {{ old('status', $room->status) === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Tambah Foto Baru (Opsional, Bisa Lebih dari 1 Foto)
                </label>
                <input type="file" name="fotos[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp"
                    class="w-full text-sm text-gray-600 border border-gray-300 rounded-lg p-2 file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold hover:bg-blue-700">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.rooms.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection