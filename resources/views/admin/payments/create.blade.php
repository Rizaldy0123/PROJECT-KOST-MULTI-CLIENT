
@extends('layouts.app')

@section('title', 'Catat Pembayaran - KostWangi')

@section('content')
<div class="w-full max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('admin.payments.index') }}"
           class="inline-flex items-center text-sm text-gray-500 hover:text-blue-600 mb-3">
            ← Kembali ke Daftar Pembayaran
        </a>

        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
            Pencatatan Pembayaran
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Catat pembayaran penghuni berdasarkan tagihan yang belum lunas.
        </p>
    </div>

    {{-- Pesan Validasi --}}
    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
            <p class="font-semibold text-sm mb-2">
                Terdapat kesalahan pada pengisian formulir:
            </p>

            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Informasi --}}
    <div class="flex items-start gap-3 p-4 bg-blue-50 border border-blue-100 rounded-xl">
        <span class="text-xl">ℹ️</span>
        <div>
            <p class="text-sm font-semibold text-blue-800">
                Informasi Pencatatan Pembayaran
            </p>
            <p class="text-xs text-blue-700 mt-1 leading-relaxed">
                Pilih tagihan yang belum lunas, kemudian lengkapi tanggal,
                jumlah, metode, dan bukti pembayaran jika tersedia.
            </p>
        </div>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.payments.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        @csrf

        <div class="p-4 sm:p-6 lg:p-8 space-y-6">

            {{-- Bagian Tagihan --}}
            <div class="border-b border-gray-100 pb-4">
                <h2 class="font-bold text-gray-800">
                    Informasi Tagihan
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Pilih tagihan penghuni yang akan dicatat pembayarannya.
                </p>
            </div>

            <div>
                <label for="invoice_id"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Pilih Tagihan (Belum Lunas)
                    <span class="text-red-500">*</span>
                </label>

                <select name="invoice_id"
                        id="invoice_id"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">

                    <option value="">-- Pilih Tagihan Penghuni --</option>

                    @foreach($invoices as $invoice)
                        <option value="{{ $invoice->id }}"
                            {{ old('invoice_id') == $invoice->id ? 'selected' : '' }}>
                            {{ $invoice->nomor_tagihan }}
                            -
                            {{ $invoice->contract->user->user->name ?? 'Tanpa Nama' }}
                            (Kamar {{ $invoice->contract->room->nomor_kamar ?? '-' }})
                            - Rp {{ number_format($invoice->jumlah, 0, ',', '.') }}
                        </option>
                    @endforeach

                </select>

                @error('invoice_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

                @if($invoices->isEmpty())
                    <p class="text-sm text-amber-600 mt-2">
                        Belum ada tagihan yang dapat dipilih.
                    </p>
                @endif
            </div>

            {{-- Bagian Pembayaran --}}
            <div class="border-b border-gray-100 pb-4 pt-2">
                <h2 class="font-bold text-gray-800">
                    Detail Pembayaran
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Masukkan informasi transaksi pembayaran.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                {{-- Tanggal Bayar --}}
                <div>
                    <label for="tanggal_bayar"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Tanggal Bayar
                        <span class="text-red-500">*</span>
                    </label>

                    <input type="date"
                           name="tanggal_bayar"
                           id="tanggal_bayar"
                           value="{{ old('tanggal_bayar', date('Y-m-d')) }}"
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">

                    @error('tanggal_bayar')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jumlah Bayar --}}
                <div>
                    <label for="jumlah_bayar"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Jumlah Bayar (Rp)
                        <span class="text-red-500">*</span>
                    </label>

                    <input type="number"
                           name="jumlah_bayar"
                           id="jumlah_bayar"
                           value="{{ old('jumlah_bayar') }}"
                           min="0"
                           step="any"
                           required
                           placeholder="Contoh: 850000"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">

                    @error('jumlah_bayar')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Metode Pembayaran --}}
            <div>
                <label for="metode_pembayaran"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Metode Pembayaran
                    <span class="text-red-500">*</span>
                </label>

                <select name="metode_pembayaran"
                        id="metode_pembayaran"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white text-sm focus:ring-2 focus:ring-blue-500 outline-none">

                    <option value="Transfer Bank"
                        {{ old('metode_pembayaran', 'Transfer Bank') == 'Transfer Bank' ? 'selected' : '' }}>
                        Transfer Bank
                    </option>

                    <option value="Tunai"
                        {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>
                        Tunai
                    </option>

                    <option value="QRIS"
                        {{ old('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>
                        QRIS
                    </option>

                </select>

                @error('metode_pembayaran')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Bukti Transfer --}}
            <div>
                <label for="bukti_transfer"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Unggah Bukti Transfer
                    <span class="text-gray-400 font-normal">(Opsional)</span>
                </label>

                <div class="p-4 sm:p-5 bg-gray-50 border border-dashed border-gray-300 rounded-xl">

                    <input type="file"
                           name="bukti_transfer"
                           id="bukti_transfer"
                           accept="image/png,image/jpeg,image/jpg"
                           class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">

                    <p class="text-xs text-gray-500 mt-3">
                        Format JPG, JPEG, PNG. Ukuran maksimal 2 MB.
                    </p>

                    <div id="preview-container" class="hidden mt-4">
                        <p class="text-xs font-semibold text-gray-600 mb-2">
                            Preview bukti pembayaran:
                        </p>

                        <img id="preview-bukti"
                             src=""
                             alt="Preview bukti pembayaran"
                             class="w-full max-w-sm h-56 object-contain bg-white rounded-lg border border-gray-200">
                    </div>
                </div>

                @error('bukti_transfer')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Catatan --}}
            <div>
                <label for="catatan"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Catatan / Keterangan
                    <span class="text-gray-400 font-normal">(Opsional)</span>
                </label>

                <textarea name="catatan"
                          id="catatan"
                          rows="4"
                          maxlength="500"
                          placeholder="Catatan tambahan mengenai pembayaran..."
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-y">{{ old('catatan') }}</textarea>

                @error('catatan')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Tombol --}}
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 p-4 sm:px-8 sm:py-5 bg-gray-50 border-t border-gray-100">

            <a href="{{ route('admin.payments.index') }}"
               class="inline-flex justify-center items-center px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex justify-center items-center px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition disabled:opacity-50"
                    {{ $invoices->isEmpty() ? 'disabled' : '' }}>
                Simpan Pembayaran
            </button>

        </div>

    </form>
</div>

<script>
    document.getElementById('bukti_transfer').addEventListener('change', function (event) {
        const file = event.target.files[0];
        const container = document.getElementById('preview-container');
        const preview = document.getElementById('preview-bukti');

        if (file && file.type.startsWith('image/')) {
            preview.src = URL.createObjectURL(file);
            container.classList.remove('hidden');
        } else {
            preview.src = '';
            container.classList.add('hidden');
        }
    });
</script>
@endsection
