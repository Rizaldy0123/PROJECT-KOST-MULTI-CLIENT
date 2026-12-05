@extends('layouts.app')
@section('title', 'Profil Admin & Pengaturan Kost')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Profil Admin & Pengaturan Kost</h1>
        <p class="text-sm text-slate-500 mt-1">
            Kelola informasi akun pengelola, kontak WhatsApp, serta rekening pembayaran sewa kost.
        </p>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- KARTU KIRI (7 KOLOM): DATA AKUN & IDENTITAS CLIENT KOST --}}
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div class="flex items-center gap-4 pb-5 mb-5 border-b border-slate-100">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white text-xl font-bold shadow-sm">
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-800">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    <span class="inline-block mt-1 px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                        Admin / Pengelola Kost
                    </span>
                </div>
            </div>

            <form action="{{ route('admin.profil.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nama Lengkap Admin <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name"
                            value="{{ old('name', $user->name) }}" required
                            class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                            Email Login <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email"
                            value="{{ old('email', $user->email) }}" required
                            class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_client" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nama Usaha / Pengelola Kost
                        </label>
                        <input type="text" id="nama_client" name="nama_client"
                            value="{{ old('nama_client', $client->nama_client ?? $client->nama ?? '') }}"
                            placeholder="Contoh: KostWangi Group"
                            class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="no_hp" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nomor WhatsApp Pengelola
                        </label>
                        <input type="text" id="no_hp" name="no_hp"
                            value="{{ old('no_hp', $user->no_hp ?? $user->telepon ?? $client->no_hp ?? '') }}"
                            placeholder="081234567890"
                            class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label for="alamat_client" class="block text-xs font-semibold text-slate-700 mb-1">
                        Alamat Kantor / Pengelola
                    </label>
                    <textarea id="alamat_client" name="alamat_client" rows="2"
                        placeholder="Alamat lengkap pengelola kost..."
                        class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('alamat_client', $client->alamat ?? '') }}</textarea>
                </div>

                {{-- Rekening Pembayaran Kost --}}
                <div class="pt-3 border-t border-slate-100">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">
                        Informasi Rekening Pembayaran Sewa
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label for="nama_bank" class="block text-xs font-semibold text-slate-700 mb-1">
                                Nama Bank / E-Wallet
                            </label>
                            <input type="text" id="nama_bank" name="nama_bank"
                                value="{{ old('nama_bank', $client->nama_bank ?? '') }}"
                                placeholder="BCA / BRI / Mandiri"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label for="no_rekening" class="block text-xs font-semibold text-slate-700 mb-1">
                                Nomor Rekening
                            </label>
                            <input type="text" id="no_rekening" name="no_rekening"
                                value="{{ old('no_rekening', $client->no_rekening ?? '') }}"
                                placeholder="1234567890"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label for="atas_nama" class="block text-xs font-semibold text-slate-700 mb-1">
                                Atas Nama
                            </label>
                            <input type="text" id="atas_nama" name="atas_nama"
                                value="{{ old('atas_nama', $client->atas_nama ?? '') }}"
                                placeholder="Nama Pemilik Rekening"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-xs transition">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>

        {{-- KARTU KANAN (5 KOLOM): GANTI PASSWORD --}}
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit">
            <h2 class="text-base font-bold text-slate-800">Keamanan & Ganti Password</h2>
            <p class="text-xs text-slate-500 mt-1 mb-5">
                Gunakan minimal 8 karakter kombinasi huruf dan angka untuk menjaga keamanan akun pengelola.
            </p>

            <form action="{{ route('admin.profil.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-semibold text-slate-700 mb-1">
                        Password Saat Ini <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="current_password" name="current_password" required
                        class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">
                        Password Baru <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">
                        Konfirmasi Password Baru <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl transition">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection