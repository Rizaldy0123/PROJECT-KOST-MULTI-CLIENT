
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'KostWangi Multi Client')</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    {{-- Master Navbar Header --}}
    <header class="bg-white shadow sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-4 py-4">

            {{-- Header Utama --}}
            <div class="flex justify-between items-center gap-3">

                {{-- Logo sekaligus Tombol Beranda --}}
                <div class="flex items-center flex-shrink-0">
                    <a href="{{ route('admin.dashboard') }}"
                       title="Kembali ke Beranda"
                       class="text-xl font-bold text-gray-800 hover:text-blue-600 transition whitespace-nowrap">

                        KostWangi Admin

                    </a>
                </div>

                {{-- Navigasi Desktop --}}
                <nav class="hidden lg:flex items-center gap-1 flex-1 justify-center">

                    <a href="{{ route('admin.dashboard') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition whitespace-nowrap
                       {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('admin.properties.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition whitespace-nowrap
                       {{ request()->routeIs('admin.properties.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        Data Properti
                    </a>

                    <a href="{{ route('admin.room-types.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition whitespace-nowrap
                       {{ request()->routeIs('admin.room-types.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        Tipe Kamar
                    </a>

                    <a href="{{ route('admin.rooms.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition whitespace-nowrap
                       {{ request()->routeIs('admin.rooms.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        Data Kamar
                    </a>

                    <a href="{{ route('admin.contracts.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition whitespace-nowrap
                       {{ request()->routeIs('admin.contracts.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        Kontrak
                    </a>

                    <a href="{{ route('admin.invoices.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition whitespace-nowrap
                       {{ request()->routeIs('admin.invoices.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        Tagihan
                    </a>

                    <a href="{{ route('admin.payments.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition whitespace-nowrap
                       {{ request()->routeIs('admin.payments.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        Pembayaran
                    </a>

                    <a href="{{ route('admin.maintenance.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition whitespace-nowrap
                       {{ request()->routeIs('admin.maintenance.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        Perbaikan
                    </a>

                    <a href="{{ route('admin.notifikasi.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition whitespace-nowrap
                       {{ request()->routeIs('admin.notifikasi.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        Notifikasi
                    </a>

                </nav>

                {{-- Tombol Logout dan Hamburger --}}
                <div class="flex items-center gap-2 flex-shrink-0">

                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                            class="bg-red-500 text-white px-3 sm:px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-600 transition">
                            Logout
                        </button>
                    </form>

                    {{-- Hamburger Mobile --}}
                    <button
                        type="button"
                        id="mobile-menu-button"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        aria-controls="mobile-menu"
                        class="lg:hidden p-2 rounded-lg text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">

                        {{-- Icon Menu --}}
                        <svg id="menu-open-icon"
                             xmlns="http://www.w3.org/2000/svg"
                             class="w-7 h-7"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M4 6h16M4 12h16M4 18h16" />
                        </svg>

                        {{-- Icon Close --}}
                        <svg id="menu-close-icon"
                             xmlns="http://www.w3.org/2000/svg"
                             class="w-7 h-7 hidden"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M6 18L18 6M6 6l12 12" />
                        </svg>

                    </button>

                </div>

            </div>

            {{-- Navigasi Mobile --}}
            <nav id="mobile-menu"
                 class="hidden lg:hidden mt-4 pt-3 border-t border-gray-200 space-y-1">

                <a href="{{ route('admin.dashboard') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition
                   {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.properties.index') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition
                   {{ request()->routeIs('admin.properties.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    Data Properti
                </a>

                <a href="{{ route('admin.room-types.index') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition
                   {{ request()->routeIs('admin.room-types.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    Tipe Kamar
                </a>

                <a href="{{ route('admin.rooms.index') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition
                   {{ request()->routeIs('admin.rooms.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    Data Kamar
                </a>

                <a href="{{ route('admin.contracts.index') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition
                   {{ request()->routeIs('admin.contracts.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    Kontrak
                </a>

                <a href="{{ route('admin.invoices.index') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition
                   {{ request()->routeIs('admin.invoices.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    Tagihan
                </a>

                <a href="{{ route('admin.payments.index') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition
                   {{ request()->routeIs('admin.payments.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    Pembayaran
                </a>

                <a href="{{ route('admin.maintenance.index') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition
                   {{ request()->routeIs('admin.maintenance.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    Perbaikan
                </a>

                <a href="{{ route('admin.notifikasi.index') }}"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition
                   {{ request()->routeIs('admin.notifikasi.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    Notifikasi
                </a>

            </nav>

        </div>

    </header>

    {{-- Main Content Area --}}
    <main class="max-w-7xl mx-auto px-4 py-8">

        {{-- Notifikasi Berhasil --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi Error --}}
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

    {{-- JavaScript Hamburger Menu --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const menuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const openIcon = document.getElementById('menu-open-icon');
            const closeIcon = document.getElementById('menu-close-icon');

            if (!menuButton || !mobileMenu) {
                return;
            }

            menuButton.addEventListener('click', function () {

                const isHidden = mobileMenu.classList.contains('hidden');

                mobileMenu.classList.toggle('hidden');

                openIcon.classList.toggle('hidden');
                closeIcon.classList.toggle('hidden');

                menuButton.setAttribute(
                    'aria-expanded',
                    isHidden ? 'true' : 'false'
                );

                menuButton.setAttribute(
                    'aria-label',
                    isHidden ? 'Tutup menu navigasi' : 'Buka menu navigasi'
                );

            });

            // Tutup menu setelah memilih halaman
            mobileMenu.querySelectorAll('a').forEach(function (link) {

                link.addEventListener('click', function () {

                    mobileMenu.classList.add('hidden');
                    openIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');

                    menuButton.setAttribute('aria-expanded', 'false');
                    menuButton.setAttribute('aria-label', 'Buka menu navigasi');

                });

            });

        });
    </script>

</body>
</html>
