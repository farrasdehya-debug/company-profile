<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - SDIT Nurhanifa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex">
    <aside class="w-64 bg-slate-900 text-slate-100 flex flex-col shrink-0">
        <div class="p-5 border-b border-slate-800">
            <h1 class="text-lg font-bold text-emerald-400">SDIT Nurhanifa</h1>
            <p class="text-xs text-slate-400">Administrator Panel</p>
        </div>

        <nav class="flex-1 p-4 space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}"
                class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.profile.index') }}"
                class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.profile.*') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                Profil Perusahaan
            </a>
            <a href="{{ route('admin.articles.index') }}"
                class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.articles.*') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                Artikel / Berita
            </a>
            <a href="{{ route('admin.services.index') }}"
                class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.services.*') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                Produk / Layanan
            </a>
            <a href="{{ route('admin.galleries.index') }}"
                class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.galleries.*') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                Galeri
            </a>
            <a href="{{ route('admin.teachers.index') }}"
                class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.teachers.*') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                Data Guru
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800 space-y-2 text-sm">
            <a href="{{ route('home') }}" target="_blank"
                class="block text-center px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200">
                Lihat Website
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full px-3 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-medium">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800">@yield('header', 'Dashboard')</h2>
            <div class="text-sm text-slate-600">
                Halo, <span class="font-semibold">{{ session('admin_name', 'Admin') }}</span>
            </div>
        </header>

        <main class="p-6 flex-1">
            @if (session('success'))
                <div class="mb-4 p-3 rounded-lg bg-emerald-50 text-emerald-700 text-sm border border-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-lg bg-rose-50 text-rose-700 text-sm border border-rose-200">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
