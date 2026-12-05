@extends('layouts.penghuni')
@section('title', 'Ajukan Sewa Kamar')

@section('content')
    <div class="mb-6">
        <a href="{{ route('penghuni.dashboard') }}" class="text-sm text-blue-600 hover:underline">
            &larr; Kembali ke Daftar Kost & Kamar
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Form Penyewaan Kamar</h1>
        <p class="text-sm text-gray-500 mt-1">Pilih unit kamar, tanggal mulai menempati, dan durasi sewa Anda.</p>
    </div>

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as$error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $minDate =$minStartDate ?? now()->toDateString();
        $maxDate =$maxStartDate ?? now()->addDays(30)->toDateString();
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form Pengajuan Sewa --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
            @if ($rooms->count())
                <form action="{{ route('penghuni.sewa.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="room_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Pilih Unit Kamar Tersedia
                        </label>
                        <select name="room_id" id="room_id" required
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="" data-harga="0" data-detail-url="">-- Pilih Kamar --</option>
                            @foreach ($rooms as$room)
                                <option value="{{ $room->id }}"
                                    data-harga="{{ $room->harga }}"
                                    data-nama="Kamar {{ $room->nomor_kamar }} ({{$room->roomType->nama_tipe ?? 'Reguler' }})"
                                    data-properti="{{ $room->property->nama_properti ?? '-' }}"
                                    data-detail-url="{{ route('penghuni.kamar.show', $room->id) }}"
                                    {{ (string) old('room_id', $selectedRoomId) === (string)$room->id ? 'selected' : '' }}>
                                    {{ $room->property->nama_properti ?? 'Properti' }} - Kamar {{ $room->nomor_kamar }}
                                    ({{ $room->roomType->nama_tipe ?? 'Reguler' }}) &mdash; Rp{{ number_format($room->harga, 0, ',', '.') }}/bulan
                                </option>
                            @endforeach
                        </select>
                        <div id="detailLinkWrapper" class="mt-2 hidden">
                            <a id="detailRoomLink" href="#" class="text-xs font-medium text-blue-600 hover:underline">
                                Lihat foto, fasilitas & detail kamar ini &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="start_date" class="block text-sm font-semibold text-gray-700 mb-2">
                                Tanggal Mulai Sewa
                            </label>
                            <input type="date"
                                name="start_date"
                                id="start_date"
                                value="{{ old('start_date', $minDate) }}"
                                min="{{ $minDate }}"
                                max="{{ $maxDate }}"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <p class="text-xs text-gray-500 mt-1">
                                Maksimal 30 hari ke depan (s.d. {{ \Carbon\Carbon::parse($maxDate)->format('d M Y') }}).
                            </p>
                        </div>

                        <div>
                            <label for="durasi_bulan" class="block text-sm font-semibold text-gray-700 mb-2">
                                Durasi Sewa (Bulan)
                            </label>
                            <input type="number"
                                name="durasi_bulan"
                                id="durasi_bulan"
                                value="{{ old('durasi_bulan', 1) }}"
                                min="1"
                                max="12"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <p class="text-xs text-gray-500 mt-1">
                                Minimal 1 bulan dan maksimal 12 bulan.
                            </p>
                        </div>