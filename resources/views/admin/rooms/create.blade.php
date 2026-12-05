@extends('layouts.app')

@section('title', 'Tambah Unit Kamar - KostWangi')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.rooms.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke Data Kamar</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Tambah Unit Kamar Baru</h1>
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

    <div class="bg-white rounded-xl shadow p-6">
        <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Properti Kost</label>
                    <select name="property_id" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        <option value="">-- Pilih Properti --</option>
                        @foreach($properties as $property)
                            <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                {{ $property->nama_properti }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tipe Kamar</label>
                    <select name="tipe_kamar_id" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        <option value="">-- Pilih Tipe Kamar --</option>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}" {{ old('tipe_kamar_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->nama_tipe }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Kamar</label>
                    <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar') }}" placeholder="Contoh: A-01" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Lantai</label>
                    <input type="number" name="lantai" value="{{ old('lantai', 1) }}" min="1" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Sewa / Bulan (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga') }}" min="0" placeholder="1000000" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Fasilitas Kamar</label>
                <textarea name="fasilitas" rows="3" placeholder="Contoh: Kasur Springbed, Lemari, Meja Belajar, Kamar Mandi Dalam, AC, WiFi"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('fasilitas') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Status Ketersediaan</label>
                <select name="status" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <option value="tersedia" {{ old('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="terisi" {{ old('status') === 'terisi' ? 'selected' : '' }}>Terisi</option>
                    <option value="perbaikan" {{ old('status') === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Foto Kamar (Bisa Pilih Lebih dari 1 Foto)
                </label>
                <input type="file" name="fotos[]" id="fotosInput" multiple accept="image/jpeg,image/png,image/jpg,image/webp"
                    class="w-full text-sm text-gray-600 border border-gray-300 rounded-lg p-2 file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
                <p class="text-xs text-gray-400 mt-1">Tahan tombol Ctrl saat memilih file untuk mengunggah beberapa foto sekaligus (maks. 10 foto, masing-masing maks. 2 MB).</p>
                <div id="previewContainer" class="grid grid-cols-3 sm:grid-cols-4 gap-3 mt-3"></div>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold hover:bg-blue-700">
                    Simpan Unit Kamar
                </button>
                <a href="{{ route('admin.rooms.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('fotosInput').addEventListener('change', function (e) {
    const container = document.getElementById('previewContainer');
    container.innerHTML = '';
    Array.from(e.target.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function (ev) {
            const img = document.createElement('img');
            img.src = ev.target.result;
            img.className = 'w-full h-24 object-cover rounded-lg border';
            container.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
});
</script>
@endsection