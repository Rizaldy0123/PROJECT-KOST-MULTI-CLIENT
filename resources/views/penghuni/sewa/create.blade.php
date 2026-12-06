@extends('layouts.penghuni')

@section('title', 'Pesan Banyak Kamar - KostWangi')

@section('content')

<div class="mb-6">
    <a href="{{ route('penghuni.dashboard') }}"
        class="text-sm text-blue-600 hover:underline">
        &larr; Kembali ke Dashboard
    </a>

    <h1 class="text-2xl font-bold text-gray-800 mt-2">
        Pemesanan Kamar
    </h1>

    <p class="text-sm text-gray-500 mt-1">
        Pilih satu atau beberapa kamar sekaligus.
    </p>
</div>

@if(session('error'))
    <div class="bg-red-50 text-red-700 border border-red-200 rounded-lg p-4 mb-5">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-red-50 text-red-700 border border-red-200 rounded-lg p-4 mb-5">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('penghuni.sewa.store') }}"
    method="POST">

    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">

        @foreach($rooms as $room)

            <label class="cursor-pointer block">

                <input
                    type="checkbox"
                    name="room_ids[]"
                    value="{{ $room->id }}"
                    class="peer sr-only pilihan-kamar"
                    data-harga="{{ $room->harga }}"
                    {{ in_array($room->id, old('room_ids', $selectedRoomId ? [(int) $selectedRoomId] : [])) ? 'checked' : '' }}
                >

                <div class="border-2 border-gray-200 rounded-xl p-5 bg-white
                    peer-checked:border-blue-600
                    peer-checked:bg-blue-50
                    hover:border-blue-400 transition">

                    <div class="flex justify-between items-start">

                        <div>
                            <p class="text-xs text-gray-500">
                                {{ $room->property->nama_properti }}
                            </p>

                            <h3 class="font-bold text-lg text-gray-800">
                                Kamar {{ $room->nomor_kamar }}
                            </h3>
                        </div>

                        <span class="text-blue-600 font-bold">
                            <input
                                type="checkbox"
                                disabled
                                class="w-5 h-5"
                            >
                        </span>

                    </div>

                    <p class="text-sm text-gray-500 mt-2">
                        Tipe:
                        {{ $room->roomType->nama_tipe ?? '-' }}
                    </p>

                    <p class="text-sm text-gray-500">
                        Kapasitas:
                        {{ $room->roomType->kapasitas ?? '-' }} orang
                    </p>

                    <p class="text-blue-600 font-bold text-lg mt-4">
                        Rp{{ number_format($room->harga, 0, ',', '.') }}
                        <span class="text-xs text-gray-500 font-normal">
                            / bulan
                        </span>
                    </p>

                    <div class="text-xs text-green-600 mt-2">
                        Tersedia
                    </div>

                </div>

            </label>

        @endforeach

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="font-bold text-lg mb-4">
            Informasi Penyewaan
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-medium mb-2">
                    Tanggal Mulai Sewa
                </label>

                <input
                    type="date"
                    name="start_date"
                    min="{{ now()->toDateString() }}"
                    value="{{ old('start_date', now()->toDateString()) }}"
                    class="w-full border rounded-lg p-3"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Durasi Sewa (Bulan)
                </label>

                <input
                    type="number"
                    id="durasi"
                    name="durasi_bulan"
                    min="1"
                    max="12"
                    value="{{ old('durasi_bulan', 1) }}"
                    class="w-full border rounded-lg p-3"
                    required
                >
            </div>

        </div>

        <div class="bg-blue-50 rounded-lg p-5 mt-5">

            <div class="flex justify-between mb-2">
                <span class="text-gray-600">
                    Jumlah kamar dipilih
                </span>

                <strong id="jumlah-kamar">0 kamar</strong>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-600">
                    Estimasi total sewa
                </span>

                <strong id="total" class="text-xl text-blue-600">
                    Rp0
                </strong>
            </div>

            <p class="text-xs text-gray-500 mt-2">
                Total dihitung dari seluruh kamar yang dipilih
                dikalikan durasi sewa.
            </p>

        </div>

        <div class="flex flex-wrap gap-3 mt-6">

            <button
                type="submit"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold"
            >
                Konfirmasi Pesanan
            </button>

            <a href="{{ route('penghuni.dashboard') }}"
                class="px-6 py-3 text-gray-600 hover:underline">
                Batal
            </a>

        </div>

    </div>

</form>

{{-- Perhitungan Estimasi Total --}}
<script>
    const pilihanKamar = document.querySelectorAll('.pilihan-kamar');
    const durasi = document.getElementById('durasi');

    const totalElement = document.getElementById('total');
    const jumlahElement = document.getElementById('jumlah-kamar');

    function hitungTotal() {

        let totalHarga = 0;
        let jumlahKamar = 0;

        pilihanKamar.forEach(kamar => {

            if (kamar.checked) {

                totalHarga += Number(kamar.dataset.harga);
                jumlahKamar++;

            }

        });

        const bulan = Math.max(
            1,
            parseInt(durasi.value) || 1
        );

        const total = totalHarga * bulan;

        jumlahElement.textContent = jumlahKamar + ' kamar';

        totalElement.textContent =
            'Rp' + total.toLocaleString('id-ID');
    }

    pilihanKamar.forEach(kamar => {
        kamar.addEventListener('change', hitungTotal);
    });

    durasi.addEventListener('input', hitungTotal);

    hitungTotal();
</script>

@endsection