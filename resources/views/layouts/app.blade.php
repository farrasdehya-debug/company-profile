<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'SDIT Nurhanifa') - Sekolah Dasar Islam Terpadu</title>

    <!-- Asset Lokal via Vite (Tanpa CDN) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen antialiased">

    <!-- Topbar Info -->
    <header class="bg-emerald-800 text-emerald-100 text-xs py-2 px-4 sm:px-8 border-b border-emerald-700/60">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-4 flex-wrap justify-center sm:justify-start">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    (021) 7890-1234
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    info@sdit-nurhanifa.sch.id
                </span>
            </div>
            <div class="flex items-center gap-2">
                <span class="bg-emerald-700/80 text-amber-300 font-semibold px-2 py-0.5 rounded text-[11px] tracking-wide uppercase">
                    Akreditasi A Unggul
                </span>
                <span class="hidden md:inline text-emerald-200">|</span>
                <span class="hidden md:inline text-emerald-200">NPSN: 20108945</span>
            </div>
        </div>
    </header>

    <!-- Main Navigation Bar (4 Menu Wajib) -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Brand / Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-700 flex items-center justify-center text-white shadow-md shadow-emerald-700/20 group-hover:scale-105 transition-transform">
                        <!-- School Emblem Icon -->
                        <svg class="w-7 h-7 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <div class="font-extrabold text-xl text-slate-900 tracking-tight leading-tight group-hover:text-emerald-700 transition-colors">
                            SDIT Nurhanifa
                        </div>
                        <div class="text-xs text-slate-500 font-medium">
                            Sekolah Dasar Islam Terpadu
                        </div>
                    </div>
                </a>

                <!-- Desktop 4 Menu -->
                <div class="hidden md:flex items-center gap-1">
                    <!-- Menu 1: Beranda -->
                    <a href="{{ route('home') }}"
                       class="px-4 py-2 rounded-lg font-medium text-sm transition-all {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700 font-semibold shadow-xs' : 'text-slate-600 hover:text-emerald-600 hover:bg-slate-50' }}">
                        1. Beranda
                    </a>

                    <!-- Menu 2: Tentang Kami -->
                    <a href="{{ route('about') }}"
                       class="px-4 py-2 rounded-lg font-medium text-sm transition-all {{ request()->routeIs('about') ? 'bg-emerald-50 text-emerald-700 font-semibold shadow-xs' : 'text-slate-600 hover:text-emerald-600 hover:bg-slate-50' }}">
                        2. Tentang Kami
                    </a>

                    <!-- Menu 3: Direktori Guru (Menu Objek Utama) -->
                    <a href="{{ route('teachers.index') }}"
                       class="relative px-4 py-2 rounded-lg font-medium text-sm transition-all {{ request()->routeIs('teachers.*') ? 'bg-emerald-600 text-white font-semibold shadow-md shadow-emerald-600/25' : 'text-slate-700 hover:text-emerald-600 hover:bg-slate-50' }}">
                        3. Direktori Guru
                    </a>

                    <!-- Menu 4: Kontak -->
                    <a href="{{ route('contact') }}"
                       class="px-4 py-2 rounded-lg font-medium text-sm transition-all {{ request()->routeIs('contact') ? 'bg-emerald-50 text-emerald-700 font-semibold shadow-xs' : 'text-slate-600 hover:text-emerald-600 hover:bg-slate-50' }}">
                        4. Kontak
                    </a>

                    <!-- PPDB Quick Action Button -->
                    <a href="{{ route('contact') }}#ppdb"
                       class="ml-3 inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-amber-500 hover:bg-amber-600 rounded-lg shadow-sm hover:shadow transition-all">
                        Daftar PPDB
                    </a>

                    <!-- Login Admin Button -->
                    <a href="{{ route('login') }}"
                       class="ml-2 inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg transition-all">
                        Login Admin
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobileMenuButton" type="button" aria-label="Buka Menu" class="p-2 rounded-lg text-slate-600 hover:text-emerald-600 hover:bg-slate-100 focus:outline-hidden">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Dropdown Menu -->
            <div id="mobileMenu" class="hidden md:hidden py-4 border-t border-slate-100 flex flex-col gap-1">
                <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                    1. Beranda
                </a>
                <a href="{{ route('about') }}" class="px-4 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('about') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                    2. Tentang Kami
                </a>
                <a href="{{ route('teachers.index') }}" class="px-4 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('teachers.*') ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                    3. Direktori Guru
                </a>
                <a href="{{ route('contact') }}" class="px-4 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('contact') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                    4. Kontak
                </a>
                <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-lg text-sm font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100">
                    Login Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 mt-16 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Col 1: Profil Sekolah -->
                <div class="md:col-span-1 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-emerald-600 flex items-center justify-center text-white">
                            <svg class="w-6 h-6 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-base">SDIT Nurhanifa</h4>
                            <p class="text-xs text-slate-400">Mencetak Generasi Rabbani</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Lembaga pendidikan Islam dasar terpadu yang memadukan kurikulum nasional dan penguatan nilai-nilai keislaman, tahfidz Al-Qur'an, serta karakter mandiri.
                    </p>
                </div>

                <!-- Col 2: 4 Menu Navigasi -->
                <div class="space-y-3">
                    <h5 class="text-sm font-semibold uppercase tracking-wider text-white">Navigasi Menu</h5>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-emerald-400 transition-colors">1. Beranda</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-emerald-400 transition-colors">2. Tentang Kami</a></li>
                        <li><a href="{{ route('teachers.index') }}" class="hover:text-emerald-400 transition-colors">3. Direktori Guru (Objek Utama)</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-emerald-400 transition-colors">4. Kontak Kami</a></li>
                    </ul>
                </div>

                <!-- Col 3: Jam Layanan -->
                <div class="space-y-3">
                    <h5 class="text-sm font-semibold uppercase tracking-wider text-white">Jam Operasional</h5>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li class="flex justify-between">
                            <span>Senin - Kamis:</span>
                            <span class="text-slate-200">07:00 - 15:30 WIB</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Jumat:</span>
                            <span class="text-slate-200">07:00 - 11:30 WIB</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Sabtu (Ekskul):</span>
                            <span class="text-slate-200">08:00 - 12:00 WIB</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Ahad / Libur:</span>
                            <span class="text-amber-400">Tutup</span>
                        </li>
                    </ul>
                </div>

                <!-- Col 4: Alamat & Kontak -->
                <div class="space-y-3">
                    <h5 class="text-sm font-semibold uppercase tracking-wider text-white">Sekretariat</h5>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Jl. Pendidikan Islam No. 45, Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12150
                    </p>
                    <p class="text-sm text-slate-400">
                        Telp: (021) 7890-1234<br>
                        WA: +62 812-3456-7801
                    </p>
                </div>
            </div>

            <div class="border-t border-slate-800 mt-10 pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-4">
                <p>&copy; {{ date('Y') }} SDIT Nurhanifa. Praktikum Rekayasa Web.</p>
                <p class="text-emerald-400 font-medium">Laravel Sail &bull; MySQL &bull; Tailwind CSS (No CDN)</p>
            </div>
        </div>
    </footer>

    <!-- Script Hamburger Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('mobileMenuButton');
            const menu = document.getElementById('mobileMenu');
            if (btn && menu) {
                btn.addEventListener('click', function () {
                    menu.classList.toggle('hidden');
                });
            }
        });
    </script>
</body>
</html>
