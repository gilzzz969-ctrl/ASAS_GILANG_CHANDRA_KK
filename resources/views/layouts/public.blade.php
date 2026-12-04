<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PPLG Portal Jurusan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-blue-700 text-white shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('public.dashboard') }}" class="flex items-center gap-2.5 font-bold text-lg tracking-tight">
                <span class="bg-white text-blue-700 font-extrabold text-sm px-2 py-1 rounded">PPLG</span>
                <span>Portal Jurusan</span>
            </a>

            <div class="flex items-center gap-2 sm:gap-6 text-sm font-medium">
                <a href="{{ route('public.dashboard') }}"
                   class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('public.dashboard') ? 'bg-blue-800 text-white font-semibold' : 'text-blue-100 hover:bg-blue-600' }}">
                    Dashboard
                </a>
                <a href="{{ route('public.guru') }}"
                   class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('public.guru') ? 'bg-blue-800 text-white font-semibold' : 'text-blue-100 hover:bg-blue-600' }}">
                    Data Guru
                </a>
                <a href="{{ route('public.about') }}"
                   class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('public.about') ? 'bg-blue-800 text-white font-semibold' : 'text-blue-100 hover:bg-blue-600' }}">
                    About / Profil
                </a>

                @auth
                    <a href="{{ route('admin.dashboard') }}"
                       class="ml-2 bg-white text-blue-700 hover:bg-blue-50 font-semibold px-3.5 py-1.5 rounded-lg transition">
                        Panel Admin
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="ml-2 border border-blue-300/60 hover:bg-blue-600 text-white font-semibold px-3.5 py-1.5 rounded-lg transition">
                        Login Admin
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8">
        @yield('content')
    </main>

</body>
</html>