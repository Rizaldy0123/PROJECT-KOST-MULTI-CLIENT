<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - KostWangi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-transition {
            transition: width 240ms cubic-bezier(0.4, 0, 0.2, 1), transform 240ms cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex overflow-x-hidden">

    <div id="adminBackdrop"
        class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-xs hidden lg:hidden transition-opacity">
    </div>

    {{-- ===================================================================== --}}
    {{-- SIDEBAR ADMIN COLLAPSIBLE ALA GEMINI                                  --}}
    {{-- ===================================================================== --}}
    <aside id="adminSidebar"
        data-collapsed="false"
        class="sidebar-transition fixed lg:sticky top-0 left-0 z-40 h-screen w-64 -translate-x-full lg:translate-x-0 bg-[#f0f4f9] border-r border-slate-200/80 flex flex-col justify-between select-none shrink-0">

        <div>
            {{-- Header Sidebar: Tombol Toggle (☰) + Brand --}}
            <div class="flex items-center gap-3 px-4 h-16">
                <button type="button"
                    id="adminSidebarToggle"
                    title="Buka / Tutup Menu"
                    aria-label="Toggle Sidebar"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-slate-600 hover:bg-slate-200/80 active:scale-95 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <div class="admin-sidebar-label overflow-hidden whitespace-nowrap">
                    <span class="block text-lg font-bold tracking-tight text-blue-600 leading-none">KostWangi</span>
                    <span class="block text-[11px] font-medium text-slate-500 mt-0.5">Panel Pengelola</span>
                </div>
            </div>

            {{-- Daftar Menu Admin (Sesuai routes/web.php) --}}
            <nav class="px-3 mt-2 space-y-1.5">
                @php
                    $adminMenus = [
                        [
                            'label'  => 'Dashboard',
                            'route'  => 'admin.dashboard',
                            'active' => request()->routeIs('admin.dashboard'),
                            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />',
                        ],
                        [
                            'label'  => 'Properti Kost',
                            'route'  => 'admin.properties.index',
                            'active' => request()->routeIs('admin.properties.*'),
                            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21" />',
                        ],
                        [
                            'label'  => 'Tipe Kamar',
                            'route'  => 'admin.room-types.index',
                            'active' => request()->routeIs('admin.room-types.*'),
                            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />',
                        ],
                        [
                            'label'  => 'Unit Kamar',
                            'route'  => 'admin.rooms.index',
                            'active' => request()->routeIs('admin.rooms.*'),
                            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />',
                        ],
                        [
                            'label'  => 'Kontrak Sewa',
                            'route'  => 'admin.contracts.index',
                            'active' => request()->routeIs('admin.contracts.*'),
                            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />',
                        ],
                        [
                            'label'  => 'Tagihan',
                            'route'  => 'admin.invoices.index',
                            'active' => request()->routeIs('admin.invoices.*'),
                            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />',
                        ],
                        [
                            'label'  => 'Pembayaran',
                            'route'  => 'admin.payments.index',
                            'active' => request()->routeIs('admin.payments.*'),
                            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />',
                        ],
                        [
                            'label'  => 'Keluhan Masuk',
                            'route'  => 'admin.maintenance.index',
                            'active' => request()->routeIs('admin.maintenance.*'),
                            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085" />',
                        ],
                        [
                            'label'  => 'Notifikasi',
                            'route'  => 'admin.notifikasi.index',
                            'active' => request()->routeIs('admin.notifikasi.*'),
                            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />',
                        ],
                        [
                            'label'  => 'Profil & Pengaturan',
                            'route'  => 'admin.profil.edit',
                            'active' => request()->routeIs('admin.profil.*'),
                            'icon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />',
                        ],
                    ];
                @endphp

                @foreach ($adminMenus as $menu)
                    @if (Route::has($menu['route']))
                        <a href="{{ route($menu['route']) }}"
                            title="{{ $menu['label'] }}"
                            class="group flex items-center gap-3.5 rounded-full px-3.5 py-2.5 text-sm font-medium transition-all duration-150 {{ $menu['active'] ? 'bg-blue-100/90 text-blue-800 font-semibold' : 'text-slate-700 hover:bg-slate-200/70' }}">
                            <svg class="w-5 h-5 shrink-0 {{ $menu['active'] ? 'text-blue-700' : 'text-slate-500 group-hover:text-slate-800' }}"
                                fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                {!! $menu['icon'] !!}
                            </svg>
                            <span class="admin-sidebar-label truncate">
                                {{ $menu['label'] }}
                            </span>
                        </a>
                    @endif
                @endforeach
            </nav>
        </div>

        {{-- Bagian Bawah: Klik Akun Admin -> Langsung ke Halaman Profil + Logout --}}
        <div class="p-3 border-t border-slate-200/80 space-y-2.5">
            <a href="{{ route('admin.profil.edit') }}"
                title="Buka Profil Admin"
                class="flex items-center gap-3 px-2 py-1.5 rounded-xl hover:bg-slate-200/70 transition">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white font-bold text-sm shadow-xs">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="admin-sidebar-label overflow-hidden">
                    <p class="text-sm font-semibold text-slate-800 truncate">
                        {{ Auth::user()->name ?? 'Admin' }}
                    </p>
                    <p class="text-[11px] text-blue-600 font-medium truncate">
                        Lihat & Edit Profil &rarr;
                    </p>
                </div>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    title="Logout"
                    class="w-full flex items-center justify-center gap-2 rounded-full bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2.5 px-3 shadow-xs transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    <span class="admin-sidebar-label truncate">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- ===================================================================== --}}
    {{-- KONTEN UTAMA ADMIN                                                    --}}
    {{-- ===================================================================== --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Topbar Khusus Layar Mobile / Tablet --}}
        <header class="lg:hidden sticky top-0 z-20 flex items-center justify-between bg-white/90 backdrop-blur-md border-b border-slate-200 px-4 h-14">
            <div class="flex items-center gap-2.5">
                <button type="button"
                    id="adminMobileOpen"
                    aria-label="Buka Menu"
                    class="flex h-9 w-9 items-center justify-center rounded-full text-slate-700 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <span class="font-bold text-blue-600 text-base">KostWangi</span>
            </div>
            <a href="{{ route('admin.profil.edit') }}" class="text-xs font-semibold text-blue-600">Profil</a>
        </header>

        <main class="flex-1 p-5 sm:p-8 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');
            const toggleBtn = document.getElementById('adminSidebarToggle');
            const mobileOpenBtn = document.getElementById('adminMobileOpen');
            const backdrop = document.getElementById('adminBackdrop');
            const labels = document.querySelectorAll('.admin-sidebar-label');
            const STORAGE_KEY = 'kostwangi_admin_sidebar_collapsed';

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
                sidebar.classList.remove('-translate-x-full', 'w-[76px]');
                sidebar.classList.add('w-64');
                backdrop.classList.remove('hidden');
                labels.forEach(el => el.classList.remove('hidden'));
            }

            function closeMobileDrawer() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }

            if (window.innerWidth >= 1024) {
                applyDesktopState(localStorage.getItem(STORAGE_KEY) === 'true');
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
            backdrop?.addEventListener('click', closeMobileDrawer);

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024) {
                    backdrop.classList.add('hidden');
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