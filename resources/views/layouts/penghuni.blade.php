<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Area Penghuni') - KostWangi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Transisi halus ala Gemini */
        .sidebar-transition {
            transition: width 240ms cubic-bezier(0.4, 0, 0.2, 1), transform 240ms cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex overflow-x-hidden">

    {{-- Backdrop Gelap untuk Layar Mobile --}}
    <div id="mobileBackdrop"
        class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-xs hidden lg:hidden transition-opacity">
    </div>

    {{-- ===================================================================== --}}
    {{-- SIDEBAR COLLAPSIBLE ALA GEMINI                                        --}}
    {{-- ===================================================================== --}}
    <aside id="appSidebar"
        data-collapsed="false"
        class="sidebar-transition fixed lg:sticky top-0 left-0 z-40 h-screen w-64 -translate-x-full lg:translate-x-0 bg-[#f0f4f9] border-r border-slate-200/80 flex flex-col justify-between select-none shrink-0">

        {{-- Bagian Atas: Tombol Toggle (☰) + Brand KostWangi --}}
        <div>
            <div class="flex items-center gap-3 px-4 h-16">
                <button type="button"
                    id="sidebarToggleBtn"
                    title="Buka / Tutup Menu"
                    aria-label="Toggle Sidebar"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-slate-600 hover:bg-slate-200/80 active:scale-95 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <div class="sidebar-label overflow-hidden whitespace-nowrap transition-opacity duration-200">
                    <span class="block text-lg font-bold tracking-tight text-blue-600 leading-none">KostWangi</span>
                    <span class="block text-[11px] font-medium text-slate-500 mt-0.5">Area Penghuni</span>
                </div>
            </div>

            {{-- Navigasi Menu Utama --}}
            <nav class="px-3 mt-2 space-y-1.5">
                @php
                    $menus = [
                        [
                            'label' => 'Informasi & Sewa Kost',
                            'route' => 'penghuni.dashboard',
                            'active' => request()->routeIs('penghuni.dashboard') || request()->routeIs('penghuni.kamar.*') || request()->routeIs('penghuni.sewa.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />',
                        ],
                        [
                            'label' => 'Tagihan Saya',
                            'route' => 'penghuni.tagihan',
                            'active' => request()->routeIs('penghuni.tagihan*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />',
                        ],
                        [
                            'label' => 'Riwayat Pembayaran',
                            'route' => 'penghuni.pembayaran',
                            'active' => request()->routeIs('penghuni.pembayaran*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />',
                        ],
                        [
                            'label' => 'Keluhan & Pemeliharaan',
                            'route' => 'penghuni.keluhan',
                            'active' => request()->routeIs('penghuni.keluhan*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />',
                        ],
                        [
                            'label' => 'Notifikasi',
                            'route' => 'penghuni.notifikasi',
                            'active' => request()->routeIs('penghuni.notifikasi*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />',
                        ],
                    ];
                @endphp

                @foreach ($menus as $menu)
                    <a href="{{ route($menu['route']) }}"
                        title="{{ $menu['label'] }}"
                        class="group flex items-center gap-3.5 rounded-full px-3.5 py-2.5 text-sm font-medium transition-all duration-150 {{ $menu['active'] ? 'bg-blue-100/90 text-blue-800 font-semibold' : 'text-slate-700 hover:bg-slate-200/70' }}">
                        <svg class="w-5 h-5 shrink-0 {{ $menu['active'] ? 'text-blue-700' : 'text-slate-500 group-hover:text-slate-800' }}"
                            fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            {!! $menu['icon'] !!}
                        </svg>
                        <span class="sidebar-label truncate transition-opacity duration-200">
                            {{ $menu['label'] }}
                        </span>
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- Bagian Bawah: Info Akun Penghuni & Tombol Logout --}}
        <div class="p-3 border-t border-slate-200/80 space-y-2.5">
            <div class="flex items-center gap-3 px-2 py-1.5 rounded-xl">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white font-bold text-sm shadow-xs">
                    {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}
                </div>
                <div class="sidebar-label overflow-hidden transition-opacity duration-200">
                    <p class="text-sm font-semibold text-slate-800 truncate">
                        {{ Auth::user()->name ?? 'Penghuni' }}
                    </p>
                    <p class="text-xs text-slate-500 truncate">
                        {{ Auth::user()->email ?? '' }}
                    </p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    title="Logout"
                    class="w-full flex items-center justify-center gap-2 rounded-full bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2.5 px-3 shadow-xs transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    <span class="sidebar-label truncate">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- ===================================================================== --}}
    {{-- AREA KONTEN UTAMA                                                     --}}
    {{-- ===================================================================== --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Topbar Khusus Layar Mobile/Tablet --}}
        <header class="lg:hidden sticky top-0 z-20 flex items-center justify-between bg-white/90 backdrop-blur-md border-b border-slate-200 px-4 h-14">
            <div class="flex items-center gap-2.5">
                <button type="button"
                    id="mobileOpenBtn"
                    aria-label="Buka Menu"
                    class="flex h-9 w-9 items-center justify-center rounded-full text-slate-700 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <span class="font-bold text-blue-600 text-base">KostWangi</span>
            </div>
            <span class="text-xs font-medium text-slate-500">Area Penghuni</span>
        </header>

        <main class="flex-1 p-5 sm:p-8 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('appSidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const mobileOpenBtn = document.getElementById('mobileOpenBtn');
            const mobileBackdrop = document.getElementById('mobileBackdrop');
            const labels = document.querySelectorAll('.sidebar-label');
            const STORAGE_KEY = 'kostwangi_sidebar_collapsed';

            function applyDesktopState(collapsed) {
                sidebar.dataset.collapsed = collapsed ? 'true' : 'false';
                if (collapsed) {
                    sidebar.classList.remove('w-64');
                    sidebar.classList.add('w-[76px]');
                    labels.forEach(el => el.classList.add('hidden'));
                } else {
                    sidebar.classList.remove('w-[76px]');
                    sidebar.classList.add('w-64');
                    labels.forEach(el => el.classList.remove('hidden'));
                }
            }

            function openMobileDrawer() {
                sidebar.classList.remove('-translate-x-full');
                mobileBackdrop.classList.remove('hidden');
                // Pastikan label tampil penuh saat dibuka di layar HP
                sidebar.classList.remove('w-[76px]');
                sidebar.classList.add('w-64');
                labels.forEach(el => el.classList.remove('hidden'));
            }

            function closeMobileDrawer() {
                sidebar.classList.add('-translate-x-full');
                mobileBackdrop.classList.add('hidden');
            }

            // Pulihkan state terakhir dari localStorage saat halaman dimuat
            const savedState = localStorage.getItem(STORAGE_KEY) === 'true';
            if (window.innerWidth >= 1024) {
                applyDesktopState(savedState);
            }

            toggleBtn?.addEventListener('click', function () {
                if (window.innerWidth < 1024) {
                    closeMobileDrawer();
                    return;
                }
                const nextState = sidebar.dataset.collapsed !== 'true';
                localStorage.setItem(STORAGE_KEY, String(nextState));
                applyDesktopState(nextState);
            });

            mobileOpenBtn?.addEventListener('click', openMobileDrawer);
            mobileBackdrop?.addEventListener('click', closeMobileDrawer);

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024) {
                    mobileBackdrop.classList.add('hidden');
                    sidebar.classList.remove('-translate-x-full');
                    applyDesktopState(localStorage.getItem(STORAGE_KEY) === 'true');
                } else {
                    sidebar.classList.remove('w-[76px]');
                    sidebar.classList.add('w-64', '-translate-x-full');
                    labels.forEach(el => el.classList.remove('hidden'));
                }
            });
        });
    </script>
</body>
</html>