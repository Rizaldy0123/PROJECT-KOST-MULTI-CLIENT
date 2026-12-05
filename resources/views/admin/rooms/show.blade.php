@extends('layouts.app')

@section('title', 'Detail Kamar ' . $room->nomor_kamar . ' - KostWangi')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('admin.rooms.index') }}" class="text-sm text-blue-600 hover:underline">
            &larr; Kembali ke Data Kamar
        </a>
        <a href="{{ route('admin.rooms.edit', $room->id) }}"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 transition">
            Edit Kamar
        </a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        {{-- Galeri Foto Utama & Thumbnail --}}
        <div class="p-6 border-b bg-gray-50">
            @if($room->photos->count())
                <div class="w-full h-80 bg-gray-200 rounded-xl overflow-hidden mb-3">
                    <img id="mainRoomPhoto" src="{{ asset('storage/' . $room->photos->first()->photo_path) }}"
                        alt="Foto Kamar {{ $room->nomor_kamar }}" class="w-full h-full object-cover">
                </div>
                @if($room->photos->count() > 1)
                    <div class="flex gap-3 overflow-x-auto pb-1">
                        @foreach($room->photos as $photo)
                            <img src="{{ asset('storage/' . $photo->photo_path) }}"
                                onclick="document.getElementById('mainRoomPhoto').src = this.src"
                                class="w-24 h-16 object-cover rounded-lg border-2 border-transparent hover:border-blue-600 cursor-pointer transition">
                        @endforeach
                    </div>
                @endif
            @elseif($room->cover_photo_url)
                <img src="{{ $room->cover_photo_url }}" alt="Foto Kamar {{ $room->nomor_kamar }}" class="w-full h-80 object-cover rounded-xl">
            @else
                <div class="w-full h-56 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 text-sm">
                    Belum ada foto untuk kamar ini
                </div>
            @endif
        </div>

        {{-- Detail Informasi Kamar --}}
        <div class="p-6 space-y-6">
            <div class="flex flex-wrap justify-between items-start gap-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                        {{ $room->property->nama_properti ?? 'Properti' }} &bull; Lantai {{ $room->lantai ?? 1 }}
                    </span>
                    <h1 class="text-2xl font-bold text-gray-800 mt-1">
                        Kamar {{ $room->nomor_kamar }} ({{ $room->roomType->nama_tipe ?? '-' }})
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">{{ $room->property->alamat ?? '' }}</p>
                </div>

                <div class="text-left sm:text-right">
                    @if($room->status === 'tersedia')
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800">Tersedia</span>
                    @elseif($room->status === 'terisi')
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-800">Terisi</span>
                    @else
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800">Perbaikan</span>
                    @endif
                    <p class="text-2xl font-bold text-gray-900 mt-2">
                        Rp {{ number_format($room->harga, 0, ',', '.') }}<span class="text-xs font-normal text-gray-500"> / bulan</span>
                    </p>
                </div>
            </div>

            <div class="border-t pt-4">
                <h2 class="text-sm font-bold text-gray-700 mb-2">Fasilitas Kamar</h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    {{ $room->fasilitas ?? $room->roomType->fasilitas ?? 'Belum ada rincian fasilitas.' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection