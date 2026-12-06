@extends('layouts.penghuni')

@section('title', 'Bayar Tagihan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="space-y-2">
        <a href="{{ route('penghuni.tagihan') }}"
            class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-800 hover:underline">
            &larr; Kembali ke Tagihan Saya
        </a>

        <h1 class="text-2xl font-bold text-gray-800">Pembayaran Tagihan</h1>
        <p class="text-sm text-gray-500">
            Pilih metode pembayaran dan unggah bukti transfer Anda.
        </p>
    </div>

    {{-- Pesan Error dari Server --}}
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm" role="alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- Pembayaran Menunggu Verifikasi --}}
    @if (!empty($hasPendingPayment))
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-xl text-sm">
            Saat ini masih ada pembayaran yang menunggu verifikasi admin untuk tagihan ini.
        </div>
    @endif

    {{-- Informasi Kolom --}}
    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-gray-500">
        <span><span class="text-red-500 font-bold">*</span> Wajib diisi</span>
    </div>

    {{-- Ringkasan Error Validasi --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-4 rounded-xl text-sm"
            role="alert">
            <p class="font-semibold mb-2">Pembayaran belum dapat dikirim.</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Ringkasan Tagihan --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6 h-fit">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                Rincian Tagihan
            </p>

            <h2 class="text-lg font-bold text-gray-800 mt-2 break-words">
                {{ $invoice->contract->room->property->nama_properti ?? 'Properti Kost' }}
            </h2>

            <p class="text-sm text-gray-600 mt-1">
                Kamar {{ $invoice->contract->room->nomor_kamar ?? '-' }}
                ({{ $invoice->contract->room->roomType->nama_tipe ?? '-' }})
            </p>

            <div class="border-t my-4 pt-4 space-y-3 text-sm">
                <div class="flex flex-wrap justify-between gap-2">
                    <span class="text-gray-500">Jenis Tagihan</span>
                    <span class="font-semibold text-gray-800 uppercase">
                        {{ $invoice->jenis_tagihan }}
                    </span>
                </div>

                <div class="flex flex-wrap justify-between gap-2">
                    <span class="text-gray-500">Jatuh Tempo</span>
                    <span class="font-medium text-gray-800">
                        {{ \Carbon\Carbon::parse($invoice->tanggal_jatuh_tempo)->format('d M Y') }}
                    </span>
                </div>
            </div>

            <div class="border-t pt-4 space-y-2 text-sm">
                <div class="flex flex-wrap justify-between gap-2">
                    <span class="text-gray-500">Total Tagihan</span>
                    <span class="font-bold text-gray-800">
                        Rp{{ number_format($invoice->jumlah, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex flex-wrap justify-between gap-2">
                    <span class="text-gray-500">Sisa Tagihan</span>
                    <span class="font-bold text-blue-600 text-base">
                        Rp{{ number_format($sisa, 0, ',', '.') }}
                    </span>
                </div>

                @if ($pembayaranPertama)
                    <div class="flex flex-wrap justify-between gap-2 text-green-600">
                        <span>Minimal DP ({{ $persentaseDp }}%)</span>
                        <span class="font-bold">
                            Rp{{ number_format($minimalDp, 0, ',', '.') }}
                        </span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Form Upload Bukti Pembayaran --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-5 sm:p-6">

            <div class="mb-5">
                <h2 class="text-lg font-bold text-gray-800">Form Pembayaran</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Lengkapi informasi pembayaran dan lampirkan bukti transfer.
                </p>
            </div>

            <form
                action="{{ route('penghuni.tagihan.bayar.store', $invoice->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-6">

                @csrf

                {{-- Metode Pembayaran --}}
                <div>
                    <label for="metode_pembayaran"
                        class="block text-sm font-semibold text-gray-700 mb-2">
                        Metode Pembayaran
                        <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="metode_pembayaran"
                        id="metode_pembayaran"
                        required
                        aria-invalid="{{ $errors->has('metode_pembayaran') ? 'true' : 'false' }}"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm
                        @error('metode_pembayaran') border-red-500 @enderror">

                        <option value="">-- Pilih Metode Pembayaran --</option>

                        <option value="Transfer Bank BCA"
                            {{ old('metode_pembayaran') === 'Transfer Bank BCA' ? 'selected' : '' }}>
                            Transfer Bank BCA (1234567890 a.n. Pengelola KostWangi)
                        </option>

                        <option value="Transfer Bank BRI"
                            {{ old('metode_pembayaran') === 'Transfer Bank BRI' ? 'selected' : '' }}>
                            Transfer Bank BRI (0987654321 a.n. Pengelola KostWangi)
                        </option>

                        <option value="Transfer Bank Mandiri"
                            {{ old('metode_pembayaran') === 'Transfer Bank Mandiri' ? 'selected' : '' }}>
                            Transfer Bank Mandiri (1122334455 a.n. Pengelola KostWangi)
                        </option>

                        <option value="QRIS"
                            {{ old('metode_pembayaran') === 'QRIS' ? 'selected' : '' }}>
                            QRIS KostWangi
                        </option>

                        <option value="E-Wallet (DANA / GoPay / OVO)"
                            {{ old('metode_pembayaran') === 'E-Wallet (DANA / GoPay / OVO)' ? 'selected' : '' }}>
                            E-Wallet (DANA / GoPay / OVO)
                        </option>
                    </select>

                    @error('metode_pembayaran')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jumlah Pembayaran --}}
                <div>
                    <label for="jumlah"
                        class="block text-sm font-semibold text-gray-700 mb-2">
                        Jumlah Pembayaran
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="jumlah"
                        id="jumlah"
                        min="{{ $minimalDp }}"
                        max="{{ $sisa }}"
                        value="{{ old('jumlah', $minimalDp) }}"
                        required
                        aria-invalid="{{ $errors->has('jumlah') ? 'true' : 'false' }}"
                        placeholder="Masukkan jumlah pembayaran"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm p-3
                        @error('jumlah') border-red-500 @enderror">

                    <p class="text-xs text-gray-500 mt-2">
                        @if ($pembayaranPertama)
                            Minimal DP ({{ $persentaseDp }}% dari total tagihan):
                        @else
                            Minimal pembayaran lanjutan:
                        @endif

                        Rp{{ number_format($minimalDp, 0, ',', '.') }}
                    </p>

                    @error('jumlah')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Bukti Pembayaran --}}
                <div>
                    <label for="bukti_pembayaran"
                        class="block text-sm font-semibold text-gray-700 mb-2">
                        Bukti Pembayaran
                        <span class="text-red-500">*</span>
                    </label>

                    <p class="text-xs text-gray-500 mb-2">
                        Format JPG, JPEG, atau PNG. Ukuran maksimal 2 MB.
                    </p>

                    <input
                        type="file"
                        name="bukti_pembayaran"
                        id="bukti_pembayaran"
                        accept="image/jpeg,image/png,image/jpg"
                        required
                        aria-invalid="{{ $errors->has('bukti_pembayaran') ? 'true' : 'false' }}"
                        class="w-full text-sm text-gray-600
                        file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0
                        file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700
                        hover:file:bg-blue-100 border rounded-lg p-2
                        @error('bukti_pembayaran') border-red-500 @else border-gray-300 @enderror">

                    @error('bukti_pembayaran')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="pt-4 border-t flex flex-col-reverse sm:flex-row sm:items-center gap-3">

                    <a href="{{ route('penghuni.tagihan') }}"
                        class="w-full sm:w-auto text-center px-5 py-2.5 text-sm font-medium
                        text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                        Batal
                    </a>

                    <button
                        type="submit"
                        @disabled(!empty($hasPendingPayment))
                        class="w-full sm:w-auto px-5 py-2.5 bg-blue-600 hover:bg-blue-700
                        disabled:opacity-50 disabled:cursor-not-allowed
                        text-white text-sm font-semibold rounded-lg transition">
                        Kirim Pembayaran
                    </button>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection
