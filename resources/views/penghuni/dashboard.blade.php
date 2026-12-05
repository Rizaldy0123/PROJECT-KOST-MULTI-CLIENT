@extends('layouts.penghuni')
@section('title', 'Informasi & Sewa Kost')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Informasi & Sewa Kost</h1>
        <p class="text-sm text-gray-500 mt-1">
            Temukan kamar kost yang sesuai dengan kebutuhan Anda atau kelola status sewa aktif Anda.
        </p>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- KARTU STATUS SEWA / KONTRAK AKTIF PENGHUNI --}}
    @if ($activeContract)
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 mb-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="inline-block px-2.5 py-0.5 text-xs font-bold rounded-full {{ $activeContract->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $activeContract->status === 'aktif' ? 'Kontrak Sewa Aktif' : 'Menunggu Konfirmasi Admin' }}
                    </span>
                    <h2 class="text-lg font-bold text-gray-800 mt-1.5">
                        {{ $activeContract->room->property->nama_properti ?? 'KostWangi' }} &mdash; Kamar {{ $activeContract->room->nomor_kamar ?? '-' }}
                    </h2>
                    <p class="text-xs text-gray-600 mt-1">
                        Periode: {{ \Carbon\Carbon::parse($activeContract->tanggal_mulai)->format('d M Y') }}
                        s/d {{ \Carbon\Carbon::parse($activeContract->tanggal_selesai)->format('d M Y') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('penghuni.kamar.show', $activeContract->room_id) }}"
                        class="px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-semibold rounded-lg transition">
                        Detail Kamar
                    </a>

                    @if ($activeContract->status === 'menunggu_konfirmasi')
                        <a href="{{ route('penghuni.sewa.edit', $activeContract->id) }}"
                            class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg transition">
                            Ubah Pengajuan
                        </a>

                        <form action="{{ route('penghuni.sewa.destroy', $activeContract->id) }}"
                            method="POST"
                            onsubmit="return confirm('Batalkan pengajuan sewa kamar ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-3.5 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg transition">
                                Batalkan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- BAR PENCARIAN & FILTER KAMAR / KOST --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-5 shadow-sm mb-6">
        <form id="filterKamarForm" action="{{ route('penghuni.dashboard') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                <div class="lg:col-span-5">
                    <label for="search" class="block text-xs font-semibold text-gray-600 mb-1">
                        Cari Kost, Alamat, Nomor Kamar, atau Fasilitas
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Contoh: Kost Mawar, Poliwangi, AC, WiFi..."
                            class="w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <label for="property_id" class="block text-xs font-semibold text-gray-600 mb-1">
                        Lokasi / Nama Kost
                    </label>
                    <select id="property_id"
                        name="property_id"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Kost</option>
                        @foreach ($properties as $prop)
                            <option value="{{ $prop->id }}" {{ (string) request('property_id') === (string) $prop->id ? 'selected' : '' }}>
                                {{ $prop->nama_properti }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="max_harga" class="block text-xs font-semibold text-gray-600 mb-1">
                        Maksimal Harga
                    </label>
                    <select id="max_harga"
                        name="max_harga"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Harga</option>
                        <option value="500000" {{ request('max_harga') === '500000' ? 'selected' : '' }}>&le; Rp500.000</option>
                        <option value="750000" {{ request('max_harga') === '750000' ? 'selected' : '' }}>&le; Rp750.000</option>
                        <option value="1000000" {{ request('max_harga') === '1000000' ? 'selected' : '' }}>&le; Rp1.000.000</option>
                        <option value="1500000" {{ request('max_harga') === '1500000' ? 'selected' : '' }}>&le; Rp1.500.000</option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="status" class="block text-xs font-semibold text-gray-600 mb-1">
                        Ketersediaan
                    </label>
                    <select id="status"
                        name="status"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Status</option>
                        <option value="tersedia" {{ request('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="terisi" {{ request('status') === 'terisi' ? 'selected' : '' }}>Sudah Terisi</option>
                        <option value="perbaikan" {{ request('status') === 'perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                <p class="text-xs text-gray-500">
                    Menampilkan <strong class="text-gray-800">{{ $rooms->count() }}</strong> kamar
                    @if (request()->anyFilled(['search', 'property_id', 'max_harga', 'status']))
                        sesuai filter pencarian
                    @endif
                </p>

                <div class="flex items-center gap-2">
                    @if (request()->anyFilled(['search', 'property_id', 'max_harga', 'status']))
                        <a href="{{ route('penghuni.dashboard') }}"
                            class="px-3.5 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                            Reset Filter
                        </a>
                    @endif

                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm flex items-center gap-1.5 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Cari Kamar
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- DAFTAR KARTU KAMAR KOST --}}
    @if ($rooms->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($rooms as $room)
                @php
                    $coverUrl = null;
                    if ($room->photos->first()) {
                        $coverUrl = \App\Models\Room::resolvePhotoUrl($room->photos->first()->photo_path);
                    } elseif ($room->foto) {
                        $coverUrl = \App\Models\Room::resolvePhotoUrl($room->foto);
                    } elseif ($room->property && $room->property->photos->first()) {
                        $coverUrl = \App\Models\Room::resolvePhotoUrl($room->property->photos->first()->photo_path);
                    } elseif ($room->property && $room->property->foto) {
                        $coverUrl = \App\Models\Room::resolvePhotoUrl($room->property->foto);
                    }

                    $rawFasilitas = $room->fasilitas ?? $room->roomType->fasilitas ?? '';
                    $tags = array_slice(array_filter(array_map('trim', explode(',', $rawFasilitas))), 0, 3);
                @endphp

                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <a href="{{ route('penghuni.kamar.show', $room->id) }}" class="block relative h-48 bg-gray-100 overflow-hidden group">
                            @if ($coverUrl)
                                <img src="{{ $coverUrl }}"
                                    alt="Kamar {{ $room->nomor_kamar }}"
                                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">
                                    Belum ada foto
                                </div>
                            @endif

                            <div class="absolute top-3 right-3">
                                @if ($room->status === 'tersedia')
                                    <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-green-600 text-white shadow">
                                        Tersedia
                                    </span>
                                @elseif ($room->status === 'terisi')
                                    <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-red-600 text-white shadow">
                                        Terisi
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-amber-500 text-white shadow">
                                        Perbaikan
                                    </span>
                                @endif
                            </div>

                            <span class="absolute bottom-2.5 left-2.5 bg-black/65 backdrop-blur-sm text-white text-[11px] font-medium px-2.5 py-0.5 rounded-md">
                                {{ $room->property->nama_properti ?? 'KostWangi' }}
                            </span>
                        </a>

                        <div class="p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h3 class="text-base font-bold text-gray-800">
                                        Kamar {{ $room->nomor_kamar }}
                                    </h3>
                                    <p class="text-xs text-blue-600 font-medium">
                                        {{ $room->roomType->nama_tipe ?? 'Reguler' }} &bull; Lantai {{ $room->lantai ?? 1 }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-base font-bold text-blue-600">
                                        Rp{{ number_format($room->harga, 0, ',', '.') }}
                                    </p>
                                    <span class="text-[11px] text-gray-400">/ bulan</span>
                                </div>
                            </div>

                            <p class="text-xs text-gray-500 mt-2 line-clamp-1">
                                {{ $room->property->alamat ?? '-' }}
                            </p>

                            @if (count($tags) > 0)
                                <div class="flex flex-wrap gap-1.5 mt-3">
                                    @foreach ($tags as $tag)
                                        <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-[11px] rounded">
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="px-4 pb-4 pt-2 flex items-center gap-2">
                        <a href="{{ route('penghuni.kamar.show', $room->id) }}"
                            class="flex-1 text-center py-2 px-3 border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-semibold rounded-lg transition">
                            Lihat Detail
                        </a>

                        @if ($room->status === 'tersedia')
                            <a href="{{ route('penghuni.sewa.create', ['room_id' => $room->id]) }}"
                                class="flex-1 text-center py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition">
                                Ajukan Sewa
                            </a>
                        @else
                            <button type="button" disabled
                                class="flex-1 py-2 px-3 bg-gray-200 text-gray-500 text-xs font-semibold rounded-lg cursor-not-allowed">
                                Tidak Tersedia
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl border border-gray-200 p-10 text-center shadow-sm">
            <p class="text-sm font-semibold text-gray-700">Tidak ada kamar yang sesuai dengan kriteria pencarian Anda.</p>
            <p class="text-xs text-gray-500 mt-1">Coba ubah kata kunci, naikkan batas harga, atau tampilkan semua kost.</p>
            <a href="{{ route('penghuni.dashboard') }}"
                class="inline-block mt-4 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition">
                Tampilkan Semua Kamar
            </a>
        </div>
    @endif
@endsection