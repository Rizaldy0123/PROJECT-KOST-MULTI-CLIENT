
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Properti - KostWangi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen px-4 py-6 sm:px-6 sm:py-8">

    <div class="max-w-2xl mx-auto bg-white p-5 sm:p-8 rounded-xl shadow">

        <div class="mb-6">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-800">
                Tambah Properti Baru
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Lengkapi informasi properti yang akan didaftarkan.
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-5 text-sm">
                <p class="font-semibold mb-1">Data belum berhasil disimpan.</p>
                <p>Silakan periksa kembali kolom yang ditandai.</p>
            </div>
        @endif

        <form action="{{ route('admin.properties.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">

            @csrf

            {{-- Nama Properti --}}
            <div>
                <label for="nama_properti" class="block text-sm font-medium text-gray-700">
                    Nama Properti / Gedung
                    <span class="text-red-600">*</span>
                </label>

                <input
                    type="text"
                    name="nama_properti"
                    id="nama_properti"
                    value="{{ old('nama_properti') }}"
                    maxlength="100"
                    required
                    placeholder="Masukkan nama properti"
                    class="w-full mt-1 px-3 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('nama_properti') ? 'border-red-500' : 'border-gray-300' }}"
                    aria-invalid="{{ $errors->has('nama_properti') ? 'true' : 'false' }}"
                >

                @error('nama_properti')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Alamat --}}
            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-700">
                    Alamat Lengkap
                    <span class="text-red-600">*</span>
                </label>

                <input
                    type="text"
                    name="alamat"
                    id="alamat"
                    value="{{ old('alamat') }}"
                    maxlength="255"
                    required
                    placeholder="Masukkan alamat lengkap"
                    class="w-full mt-1 px-3 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('alamat') ? 'border-red-500' : 'border-gray-300' }}"
                    aria-invalid="{{ $errors->has('alamat') ? 'true' : 'false' }}"
                >

                @error('alamat')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label for="deskripsi" class="block text-sm font-medium text-gray-700">
                    Deskripsi Properti
                    <span class="text-gray-400 font-normal">(Opsional)</span>
                </label>

                <textarea
                    name="deskripsi"
                    id="deskripsi"
                    rows="4"
                    placeholder="Tuliskan informasi tambahan mengenai properti"
                    class="w-full mt-1 px-3 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('deskripsi') ? 'border-red-500' : 'border-gray-300' }}"
                    aria-invalid="{{ $errors->has('deskripsi') ? 'true' : 'false' }}"
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Foto --}}
            <div>
                <label for="foto" class="block text-sm font-medium text-gray-700">
                    Foto Properti
                    <span class="text-gray-400 font-normal">(Opsional)</span>
                </label>

                <input
                    type="file"
                    name="foto"
                    id="foto"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="w-full mt-1 px-3 py-2.5 border rounded-lg bg-white text-sm {{ $errors->has('foto') ? 'border-red-500' : 'border-gray-300' }}"
                >

                <p class="text-xs text-gray-500 mt-1">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </p>

                @error('foto')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

                <div id="preview-container" class="hidden mt-3">
                    <p class="text-xs text-gray-600 mb-2">Pratinjau foto:</p>
                    <img id="preview-foto"
                         src=""
                         alt="Pratinjau foto properti"
                         class="w-full max-h-56 object-cover rounded-lg border">
                </div>
            </div>

            {{-- Status --}}
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">
                    Status Properti
                    <span class="text-red-600">*</span>
                </label>

                <select
                    name="status"
                    id="status"
                    required
                    class="w-full mt-1 px-3 py-2.5 border rounded-lg bg-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('status') ? 'border-red-500' : 'border-gray-300' }}"
                    aria-invalid="{{ $errors->has('status') ? 'true' : 'false' }}"
                >
                    <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>

                @error('status')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <p class="text-xs text-gray-500">
                <span class="text-red-600">*</span> Wajib diisi.
            </p>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t">

                <a href="{{ route('admin.properties.index') }}"
                   class="w-full sm:w-auto text-center px-5 py-2.5 border border-gray-300 text-gray-600 rounded-lg hover:bg-gray-50 transition text-sm">
                    Batal
                </a>

                <button
                    type="submit"
                    class="w-full sm:w-auto px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-semibold"
                >
                    Simpan Properti
                </button>

            </div>

        </form>
    </div>

    <script>
        const inputFoto = document.getElementById('foto');
        const previewContainer = document.getElementById('preview-container');
        const previewFoto = document.getElementById('preview-foto');

        inputFoto.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                previewContainer.classList.add('hidden');
                previewFoto.src = '';
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                this.value = '';
                previewContainer.classList.add('hidden');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                previewContainer.classList.add('hidden');
                return;
            }

            previewFoto.src = URL.createObjectURL(file);
            previewContainer.classList.remove('hidden');
        });
    </script>

</body>
</html>
