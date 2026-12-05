<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Properti - KostWangi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-8">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800">Edit Properti</h2>
            <a href="{{ route('admin.properties.index') }}" class="text-sm text-blue-600 hover:underline">
                &larr; Kembali ke Daftar Properti
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- GALERI FOTO KOST SAAT INI (Diletakkan di luar form utama agar tombol hapus per-foto berfungsi normal) --}}
        <div class="mb-6 pb-6 border-b border-gray-200">
            <div class="flex items-center justify-between mb-3">
                <label class="block text-sm font-semibold text-gray-700">
                    Galeri Foto Kost Saat Ini
                </label>
                <span class="text-xs text-gray-500">
                    Total: {{ $property->photos->count() > 0 ? $property->photos->count() : ($property->foto ? 1 : 0) }} foto
                </span>
            </div>

            @if ($property->photos->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach ($property->photos as $photo)
                        <div class="relative group border border-gray-200 rounded-lg overflow-hidden bg-gray-50">
                            <img src="{{ \App\Models\Room::resolvePhotoUrl($photo->photo_path) }}"
                                alt="Foto {{ $property->nama_properti }}"
                                class="w-full h-36 object-cover">

                            @if ($photo->is_primary)
                                <span class="absolute top-2 left-2 bg-blue-600 text-white text-[11px] font-semibold px-2 py-0.5 rounded shadow">
                                    Utama
                                </span>
                            @endif

                            <form action="{{ route('admin.properties.photos.destroy', $photo->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus foto kost ini?');"
                                class="absolute top-2 right-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-2.5 py-1 rounded shadow transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @elseif ($property->foto)
                <div class="relative w-full max-w-sm border border-gray-200 rounded-lg overflow-hidden bg-gray-50">
                    <img src="{{ \App\Models\Room::resolvePhotoUrl($property->foto) }}"
                        alt="Foto {{ $property->nama_properti }}"
                        class="w-full h-48 object-cover">
                    <span class="absolute top-2 left-2 bg-blue-600 text-white text-[11px] font-semibold px-2 py-0.5 rounded shadow">
                        Utama
                    </span>
                </div>
                <p class="text-xs text-gray-400 mt-2">
                    Foto lama ini akan otomatis masuk ke galeri saat Anda menyimpan perubahan atau menambah foto baru.
                </p>
            @else
                <div class="w-full h-36 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-sm">
                    Belum ada foto kost yang diunggah
                </div>
            @endif
        </div>

        {{-- FORM UTAMA EDIT PROPERTI & TAMBAH BANYAK FOTO --}}
        <form action="{{ route('admin.properties.update', $property->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Properti / Gedung</label>
                <input type="text" name="nama_properti"
                    value="{{ old('nama_properti', $property->nama_properti) }}"
                    required
                    class="w-full mt-1 p-2 border rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                <input type="text" name="alamat"
                    value="{{ old('alamat', $property->alamat) }}"
                    required
                    class="w-full mt-1 p-2 border rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Deskripsi Properti (Opsional)</label>
                <textarea name="deskripsi" rows="3"
                    class="w-full mt-1 p-2 border rounded-md focus:ring-blue-500 focus:border-blue-500">{{ old('deskripsi', $property->deskripsi) }}</textarea>
            </div>

            {{-- UPLOAD BANYAK FOTO BARU SEKALIGUS --}}
            <div>
                <label for="fotosInput" class="block text-sm font-medium text-gray-700 mb-1">
                    Tambah Foto Kost Baru (Bisa Pilih Banyak)
                </label>

                <input type="file"
                    id="fotosInput"
                    name="fotos[]"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                    class="w-full mt-1 p-2 border rounded-md bg-white text-sm">

                <p class="text-xs text-gray-500 mt-1">
                    Tahan tombol <strong>Ctrl</strong> (Windows) atau <strong>Cmd</strong> (Mac) untuk memilih lebih dari satu foto sekaligus. Format JPG/PNG/WEBP, maksimal 2 MB per foto.
                </p>

                @error('fotos')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                @error('fotos.*')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror

                {{-- Pratinjau Foto Baru yang Baru Dipilih --}}
                <div id="newPhotosPreview" class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-3 hidden"></div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status"
                    class="w-full mt-1 p-2 border rounded-md focus:ring-blue-500 focus:border-blue-500">
                    <option value="aktif" {{ old('status', $property->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status', $property->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('admin.properties.index') }}"
                    class="px-4 py-2 border text-gray-600 rounded-md hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Perbarui Properti
                </button>
            </div>
        </form>
    </div>

    {{-- Script Pratinjau Foto Baru Sebelum Upload --}}
    <script>
        document.getElementById('fotosInput')?.addEventListener('change', function (event) {
            const previewContainer = document.getElementById('newPhotosPreview');
            previewContainer.innerHTML = '';

            const files = Array.from(event.target.files || []);
            if (files.length === 0) {
                previewContainer.classList.add('hidden');
                return;
            }

            previewContainer.classList.remove('hidden');

            files.forEach((file) => {
                if (!file.type.startsWith('image/')) return;

                const reader = new FileReader();
                reader.onload = function (e) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'relative border border-blue-200 rounded-lg overflow-hidden bg-blue-50';
                    wrapper.innerHTML = `
                        <img src="${e.target.result}" alt="Pratinjau" class="w-full h-28 object-cover">
                        <span class="absolute bottom-1 left-1 bg-blue-600/85 text-white text-[10px] px-2 py-0.5 rounded">
                            Baru
                        </span>
                    `;
                    previewContainer.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            });
        });
    </script>
</body>
</html>