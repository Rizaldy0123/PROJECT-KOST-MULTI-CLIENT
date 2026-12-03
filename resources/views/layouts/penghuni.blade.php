<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Penghuni - KostWangi')</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

@php
    $menus = [
        [
            'route' => 'penghuni.dashboard',
            'match' => ['penghuni.dashboard', 'penghuni.sewa.*'],
            'label' => 'Informasi & Sewa Kost',
            'icon' => 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'
        ],
        [
            'route' => 'penghuni.tagihan',
            'match' => ['penghuni.tagihan'],
            'label' => 'Tagihan Saya',
            'icon' => 'M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-3-2-2 2-2-2-2 2-2-2-3 2V6a2 2 0 012-2z'
        ],
        [
            'route' => 'penghuni.pembayaran',
            'match' => ['penghuni.pembayaran'],
            'label' => 'Riwayat Pembayaran',
            'icon' => 'M3 10h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z'
        ],
        [
            'route' => 'penghuni.keluhan',
            'match' => ['penghuni.keluhan'],
            'label' => 'Keluhan & Pemeliharaan',
            'icon' => 'M10.3 4.3l-7 12A2 2 0 005 19h14a2 2 0 001.7-3l-7-12a2 2 0 00-3.4 0zM12 9v4m0 4h.01'
        ],
        [
            'route' => 'penghuni.notifikasi',
            'match' => ['penghuni.notifikasi'],
            'label' => 'Notifikasi',
            'icon' => 'M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 11-6 0'
        ],
    ];
@endphp

<div class="flex min-h-screen">

    {{-- Overlay Mobile --}}
    <div
        id="sidebar-overlay"
        class="fixed inset-0 bg-black/40 z-30 hidden md:hidden"
        onclick="toggleSidebar()"
        aria-hidden="true"
    ></div>

    {{-- Sidebar --}}
    <aside
        id="sidebar"
        class="fixed inset-y-0 left-0 z-40 w-64 max-w-[85vw] bg-white shadow-lg
               flex flex-col transform -translate-x-full md:translate-x-0
               transition-transform duration-200 ease-in-out"
        aria-label="Navigasi penghuni"
    >

        {{-- Logo --}}
        <div class="px-6 py-5 border-b border-gray-100">
            <h1 class="text-xl font-bold text-blue-700">KostWangi</h1>
            <p class="text-xs text-gray-500 mt-1">Area Penghuni</p>
        </div>

        {{-- Menu Navigasi --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">

            @foreach($menus as $menu)
                @php
                    $active = request()->routeIs(...$menu['match']);
                @endphp

                <a
                    href="{{ route($menu['route']) }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition
                        {{ $active
                            ? 'bg-blue-50 text-blue-700 font-semibold'
                            : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }}"
                    @if($active) aria-current="page" @endif
                >
                    <svg
                        class="w-5 h-5 shrink-0"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="{{ $menu['icon'] }}"
                        />
                    </svg>

                    <span>{{ $menu['label'] }}</span>
                </a>
            @endforeach

        </nav>

        {{-- Identitas Pengguna dan Logout --}}
        <div class="border-t border-gray-100 p-4">

            <p class="text-sm font-semibold text-gray-800 truncate">
                {{ $user->nama ?? 'Penghuni' }}
            </p>

            <p class="text-xs text-gray-500 truncate mb-3">
                {{ $user->email ?? '-' }}
            </p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="w-full bg-red-500 text-white px-4 py-2.5 rounded-lg
                           text-sm font-medium hover:bg-red-600 transition
                           focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2"
                >
                    Logout
                </button>
            </form>

        </div>

    </aside>

    {{-- Area Konten --}}
    <div class="flex-1 md:ml-64 min-w-0">

        {{-- Topbar Mobile --}}
        <header class="md:hidden bg-white shadow-sm sticky top-0 z-20
                       px-4 py-3 flex items-center gap-3">

            <button
                type="button"
                onclick="toggleSidebar()"
                class="p-2 rounded-lg hover:bg-gray-100 transition
                       focus:outline-none focus:ring-2 focus:ring-blue-500"
                aria-label="Buka atau tutup menu"
                aria-controls="sidebar"
                aria-expanded="false"
                id="sidebar-toggle"
            >
                <svg
                    class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 6h16M4 12h16M4 18h16"
                    />
                </svg>
            </button>

            <span class="font-bold text-blue-700">KostWangi</span>

        </header>

        {{-- Konten Utama --}}
        <main class="max-w-6xl mx-auto px-4 sm:px-6 md:px-8 py-6 sm:py-8">

            {{-- Pesan Berhasil --}}
            @if(session('success'))
                <div
                    class="bg-green-50 border border-green-200 text-green-700
                           px-4 py-3 rounded-lg mb-6 text-sm"
                    role="alert"
                >
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan Error --}}
            @if(session('error'))
                <div
                    class="bg-red-50 border border-red-200 text-red-700
                           px-4 py-3 rounded-lg mb-6 text-sm"
                    role="alert"
                >
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validasi Error --}}
            @if($errors->any())
                <div
                    class="bg-red-50 border border-red-200 text-red-700
                           px-4 py-3 rounded-lg mb-6 text-sm"
                    role="alert"
                >
                    <p class="font-semibold mb-2">
                        Terdapat kesalahan pada pengisian data:
                    </p>

                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Isi Halaman --}}
            @yield('content')

        </main>

    </div>
</div>

{{-- Script Sidebar --}}
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const toggleButton = document.getElementById('sidebar-toggle');

        const isClosed = sidebar.classList.contains('-translate-x-full');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');

        if (toggleButton) {
            toggleButton.setAttribute('aria-expanded', isClosed ? 'true' : 'false');
        }

        document.body.classList.toggle('overflow-hidden', isClosed);
    }

    // Tutup sidebar ketika menu dipilih pada tampilan mobile
    document.querySelectorAll('#sidebar nav a').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 768) {
                document.getElementById('sidebar').classList.add('-translate-x-full');
                document.getElementById('sidebar-overlay').classList.add('hidden');

                const toggleButton = document.getElementById('sidebar-toggle');

                if (toggleButton) {
                    toggleButton.setAttribute('aria-expanded', 'false');
                }

                document.body.classList.remove('overflow-hidden');
            }
        });
    });

    // Tutup sidebar menggunakan tombol Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const sidebar = document.getElementById('sidebar');

            if (window.innerWidth < 768 &&
                !sidebar.classList.contains('-translate-x-full')) {
                toggleSidebar();
            }
        }
    });

    // Pastikan sidebar kembali normal ketika ukuran layar berubah ke desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) {
            document.getElementById('sidebar').classList.remove('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');

            const toggleButton = document.getElementById('sidebar-toggle');

            if (toggleButton) {
                toggleButton.setAttribute('aria-expanded', 'false');
            }
        } else {
            document.getElementById('sidebar').classList.add('-translate-x-full');
        }
    });
</script>

</body>
</html>
