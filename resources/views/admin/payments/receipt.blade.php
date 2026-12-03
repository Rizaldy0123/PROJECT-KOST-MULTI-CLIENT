
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi Pembayaran - {{ $payment->nomor_pembayaran }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }

            body {
                background: white !important;
                padding: 0 !important;
            }

            .receipt {
                max-width: 100% !important;
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gray-100 px-4 py-6 text-gray-800 sm:px-6 sm:py-10">

    <main class="receipt mx-auto w-full max-w-2xl rounded-2xl border border-gray-200 bg-white p-5 shadow-lg sm:p-8 lg:p-10">

        <!-- Header -->
        <div class="flex flex-col gap-5 border-b border-gray-200 pb-6 sm:flex-row sm:items-start sm:justify-between">

            <div>
                <div class="mb-2 flex items-center gap-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-lg font-bold text-white">
                        K
                    </div>

                    <div>
                        <h1 class="text-xl font-extrabold tracking-wide text-gray-900">
                            KOSTWANGI
                        </h1>
                        <p class="text-xs text-gray-500">
                            Platform Manajemen Properti & Kos
                        </p>
                    </div>
                </div>
            </div>

            <div class="sm:text-right">
                <p class="text-xs font-semibold uppercase tracking-widest text-blue-600">
                    Bukti Pembayaran
                </p>

                <h2 class="mt-1 text-xl font-bold text-gray-900">
                    Kuitansi
                </h2>

                <p class="mt-1 font-mono text-sm text-gray-500">
                    {{ $payment->nomor_pembayaran }}
                </p>
            </div>
        </div>

        <!-- Status -->
        <div class="my-6 flex flex-wrap items-center justify-between gap-3 rounded-xl bg-green-50 p-4">
            <div>
                <p class="text-xs font-medium text-green-700">
                    Status Pembayaran
                </p>

                <p class="mt-1 text-sm font-bold text-green-800">
                    {{ ucfirst(str_replace('_', ' ', $payment->status ?? 'diverifikasi')) }}
                </p>
            </div>

            <div class="rounded-full bg-green-100 px-4 py-2 text-xs font-bold text-green-700">
                PEMBAYARAN TERCATAT
            </div>
        </div>

        <!-- Informasi Pembayaran -->
        <section class="mb-7">
            <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-gray-800">
                Informasi Pembayaran
            </h3>

            <div class="space-y-4 text-sm">

                <div class="flex flex-col justify-between gap-1 border-b border-gray-100 pb-3 sm:flex-row sm:gap-4">
                    <span class="text-gray-500">Nomor Pembayaran</span>
                    <span class="font-mono font-semibold text-gray-800 sm:text-right">
                        {{ $payment->nomor_pembayaran }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 border-b border-gray-100 pb-3 sm:flex-row sm:gap-4">
                    <span class="text-gray-500">Tanggal Pembayaran</span>
                    <span class="font-semibold text-gray-800 sm:text-right">
                        {{ $payment->tanggal_bayar
                            ? \Carbon\Carbon::parse($payment->tanggal_bayar)->format('d F Y')
                            : '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 border-b border-gray-100 pb-3 sm:flex-row sm:gap-4">
                    <span class="text-gray-500">Nama Penghuni</span>
                    <span class="font-semibold text-gray-800 sm:text-right">
                        {{ $payment->invoice->contract->user->user->name
                            ?? $payment->invoice->contract->user->user->nama
                            ?? '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 border-b border-gray-100 pb-3 sm:flex-row sm:gap-4">
                    <span class="text-gray-500">Properti</span>
                    <span class="font-semibold text-gray-800 sm:text-right">
                        {{ $payment->invoice->contract->room->property->nama_properti ?? '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 border-b border-gray-100 pb-3 sm:flex-row sm:gap-4">
                    <span class="text-gray-500">Nomor Kamar</span>
                    <span class="font-semibold text-gray-800 sm:text-right">
                        {{ $payment->invoice->contract->room->nomor_kamar ?? '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 border-b border-gray-100 pb-3 sm:flex-row sm:gap-4">
                    <span class="text-gray-500">Nomor Tagihan</span>
                    <span class="font-mono font-semibold text-gray-800 sm:text-right">
                        {{ $payment->invoice->nomor_tagihan ?? '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 border-b border-gray-100 pb-3 sm:flex-row sm:gap-4">
                    <span class="text-gray-500">Metode Pembayaran</span>
                    <span class="font-semibold text-gray-800 sm:text-right">
                        {{ ucfirst(str_replace('_', ' ', $payment->metode_pembayaran ?? '-')) }}
                    </span>
                </div>

                @if($payment->catatan)
                    <div class="flex flex-col justify-between gap-1 border-b border-gray-100 pb-3 sm:flex-row sm:gap-4">
                        <span class="text-gray-500">Catatan</span>
                        <span class="font-semibold text-gray-800 sm:text-right">
                            {{ $payment->catatan }}
                        </span>
                    </div>
                @endif

            </div>
        </section>

        <!-- Total Pembayaran -->
        <section class="rounded-xl border border-blue-100 bg-blue-50 p-5 sm:p-6">
            <p class="text-xs font-bold uppercase tracking-wider text-blue-700">
                Total Pembayaran
            </p>

            <p class="mt-2 text-2xl font-extrabold text-blue-800 sm:text-3xl">
                Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}
            </p>

            <p class="mt-2 text-xs text-blue-600">
                Jumlah pembayaran yang tercatat pada sistem KostWangi.
            </p>
        </section>

        <!-- Footer -->
        <div class="mt-10 flex flex-col gap-8 border-t border-gray-200 pt-6 sm:flex-row sm:items-end sm:justify-between">

            <div class="text-xs leading-6 text-gray-400">
                <p class="font-medium text-gray-500">
                    KostWangi
                </p>

                <p>
                    Dokumen ini dicetak secara otomatis oleh sistem.
                </p>

                <p>
                    Tanggal cetak: {{ now()->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="w-48 text-center">
                <p class="text-sm text-gray-600">
                    Pengelola KostWangi
                </p>

                <div class="h-16"></div>

                <p class="border-t border-gray-400 pt-2 text-sm font-bold text-gray-800">
                    Admin KostWangi
                </p>
            </div>

        </div>

        <!-- Tombol Aksi -->
        <div class="no-print mt-8 flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-between">

            <a
                href="{{ route('admin.payments.index') }}"
                class="inline-flex items-center justify-center rounded-xl bg-gray-100 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-200"
            >
                Kembali ke Pembayaran
            </a>

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
            >
                Cetak / Simpan PDF
            </button>

        </div>

    </main>

</body>
</html>
