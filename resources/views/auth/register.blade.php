
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - KostWangi Multi Client</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center px-4 py-8">

    <div class="bg-white w-full max-w-lg p-6 sm:p-8 rounded-xl shadow-md">

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">
            Daftar KostWangi
        </h2>

        <p class="text-sm text-gray-500 text-center mb-6">
            Buat akun untuk mulai menggunakan layanan KostWangi.
        </p>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-5 text-sm">
                <p class="font-semibold mb-1">Registrasi belum berhasil.</p>
                <p>Silakan periksa kembali kolom yang ditandai.</p>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Nama --}}
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">
                    Nama Lengkap <span class="text-red-600">*</span>
                </label>

                <input
                    type="text"
                    name="nama"
                    id="nama"
                    value="{{ old('nama') }}"
                    required
                    maxlength="255"
                    autocomplete="name"
                    placeholder="Masukkan nama lengkap"
                    class="w-full mt-1 px-3 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('nama') ? 'border-red-500' : 'border-gray-300' }}"
                    aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}"
                >

                @error('nama')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">
                    Email <span class="text-red-600">*</span>
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    required
                    maxlength="255"
                    autocomplete="email"
                    placeholder="contoh@email.com"
                    class="w-full mt-1 px-3 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }}"
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                >

                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nomor HP --}}
            <div>

                <label for="no_hp" class="block text-sm font-medium text-gray-700">
                    Nomor HP / WhatsApp <span class="text-red-600">*</span>
                </label>

                <input
                    type="tel"
                    name="no_hp"
                    id="no_hp"
                    value="{{ old('no_hp') }}"
                    required
                    maxlength="20"
                    autocomplete="tel"
                    placeholder="Contoh: 081234567890"
                    class="w-full mt-1 px-3 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('no_hp') ? 'border-red-500' : 'border-gray-300' }}"
                    aria-invalid="{{ $errors->has('no_hp') ? 'true' : 'false' }}"
                >

                @error('no_hp')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
                <label class="block text-sm font-medium text-gray-700">Nomor HP </label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" required class="w-full mt-1 p-2 border rounded-md focus:ring-blue-500 focus:border-blue-500">

            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">
                    Password <span class="text-red-600">*</span>
                </label>

                <div class="relative mt-1">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        minlength="6"
                        autocomplete="new-password"
                        placeholder="Minimal 6 karakter"
                        class="w-full px-3 py-2.5 pr-12 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300' }}"
                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                    >

                    <button
                        type="button"
                        onclick="togglePassword('password', 'eye-open-1', 'eye-closed-1')"
                        class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500"
                        aria-label="Tampilkan atau sembunyikan password"
                    >
                        <svg id="eye-open-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>

                        <svg id="eye-closed-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 hidden">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>

                <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter.</p>

                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                    Konfirmasi Password <span class="text-red-600">*</span>
                </label>

                <div class="relative mt-1">
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        required
                        minlength="6"
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                        class="w-full px-3 py-2.5 pr-12 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 border-gray-300"
                    >

                    <button
                        type="button"
                        onclick="togglePassword('password_confirmation', 'eye-open-2', 'eye-closed-2')"
                        class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500"
                        aria-label="Tampilkan atau sembunyikan konfirmasi password"
                    >
                        <svg id="eye-open-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>

                        <svg id="eye-closed-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 hidden">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>

                @error('password_confirmation')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <p class="text-xs text-gray-500">
                <span class="text-red-600">*</span> Wajib diisi.
            </p>

            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-2.5 rounded-lg hover:bg-blue-700 transition font-semibold text-sm"
            >
                Daftar
            </button>

            <p class="text-center text-sm text-gray-600 pt-2">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">
                    Masuk
                </a>
            </p>
        </form>
    </div>

    <script>
        function togglePassword(inputId, openIconId, closedIconId) {
            const passwordInput = document.getElementById(inputId);
            const eyeOpen = document.getElementById(openIconId);
            const eyeClosed = document.getElementById(closedIconId);

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }
    </script>

</body>
</html>
