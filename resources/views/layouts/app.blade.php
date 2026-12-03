<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portofolio {{ $pribadi->nama ?? 'Portofolio' }} - {{ $pribadi->profesi ?? 'Web Developer' }}">
    <title>@yield('title', 'Portofolio')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'media',
            theme: {
                extend: {
                    colors: { systemblue: '#007AFF', systemgreen: '#34C759', systemred: '#FF3B30' },
                    fontFamily: { system: ['-apple-system', 'BlinkMacSystemFont', 'SF Pro', 'system-ui', 'Segoe UI', 'sans-serif'] },
                    borderRadius: { apple: '18px' },
                    minHeight: { tap: '44px' },
                    minWidth: { tap: '44px' }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body class="font-system">
    <header class="px-4 pt-4">
        <nav class="glass max-w-5xl mx-auto rounded-apple px-4 py-2">
            <div class="flex items-center justify-between min-h-tap">
                <a href="{{ route('beranda') }}" class="font-bold text-[17px] tracking-tight">{{ $pribadi->nama ?? 'Portofolio' }}</a>
                <button id="navToggle" class="lg:hidden min-w-tap min-h-tap flex items-center justify-center rounded-full" aria-label="Toggle navigation" aria-expanded="false">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div class="hidden lg:flex items-center gap-1">
                    <a href="{{ route('beranda') }}" @if (request()->routeIs('beranda')) aria-current="page" @endif class="min-h-tap inline-flex items-center px-4 rounded-full {{ request()->routeIs('beranda') ? 'font-semibold text-systemblue' : 'opacity-70 hover:opacity-100' }}">Beranda</a>
                    <a href="{{ route('beranda') }}#tentang" class="min-h-tap inline-flex items-center px-4 rounded-full opacity-70 hover:opacity-100">Tentang Saya</a>
                    <a href="{{ route('proyek') }}" @if (request()->routeIs('proyek*')) aria-current="page" @endif class="min-h-tap inline-flex items-center px-4 rounded-full {{ request()->routeIs('proyek*') ? 'font-semibold text-systemblue' : 'opacity-70 hover:opacity-100' }}">Proyek</a>
                    <a href="{{ route('kontak') }}" @if (request()->routeIs('kontak*')) aria-current="page" @endif class="min-h-tap inline-flex items-center px-4 rounded-full {{ request()->routeIs('kontak*') ? 'font-semibold text-systemblue' : 'opacity-70 hover:opacity-100' }}">Kontak</a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.*')) aria-current="page" @endif class="min-h-tap inline-flex items-center px-4 rounded-full {{ request()->routeIs('admin.*') ? 'font-semibold text-systemblue' : 'opacity-70 hover:opacity-100' }}">Admin</a>
                        <form action="{{ route('logout') }}" method="post" class="inline">
                            @csrf
                            <button type="submit" class="min-h-tap inline-flex items-center px-4 ml-1 rounded-full border border-black/10 dark:border-white/20 text-[15px] font-medium hover:opacity-80">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif class="min-h-tap inline-flex items-center px-4 rounded-full {{ request()->routeIs('login') ? 'font-semibold text-systemblue' : 'opacity-70 hover:opacity-100' }}">Admin</a>
                        <a href="{{ route('kontak') }}" class="min-h-tap inline-flex items-center px-6 ml-2 rounded-full bg-systemblue text-white font-semibold">Let's talk</a>
                    @endauth
                </div>
            </div>
            <div id="mobileMenu" class="hidden lg:hidden pb-3 flex-col gap-1">
                <a href="{{ route('beranda') }}" @if (request()->routeIs('beranda')) aria-current="page" @endif class="min-h-tap flex items-center px-4 rounded-xl {{ request()->routeIs('beranda') ? 'font-semibold text-systemblue' : '' }}">Beranda</a>
                <a href="{{ route('beranda') }}#tentang" class="min-h-tap flex items-center px-4 rounded-xl">Tentang Saya</a>
                <a href="{{ route('proyek') }}" @if (request()->routeIs('proyek*')) aria-current="page" @endif class="min-h-tap flex items-center px-4 rounded-xl {{ request()->routeIs('proyek*') ? 'font-semibold text-systemblue' : '' }}">Proyek</a>
                <a href="{{ route('kontak') }}" @if (request()->routeIs('kontak*')) aria-current="page" @endif class="min-h-tap flex items-center px-4 rounded-xl {{ request()->routeIs('kontak*') ? 'font-semibold text-systemblue' : '' }}">Kontak</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.*')) aria-current="page" @endif class="min-h-tap flex items-center px-4 rounded-xl {{ request()->routeIs('admin.*') ? 'font-semibold text-systemblue' : '' }}">Admin</a>
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="w-full min-h-tap flex items-center justify-center px-4 rounded-full border border-black/10 dark:border-white/20 font-semibold mt-1">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif class="min-h-tap flex items-center px-4 rounded-xl {{ request()->routeIs('login') ? 'font-semibold text-systemblue' : '' }}">Admin</a>
                    <a href="{{ route('kontak') }}" class="min-h-tap flex items-center justify-center px-4 rounded-full bg-systemblue text-white font-semibold mt-1">Let's talk</a>
                @endauth
            </div>
        </nav>
    </header>

    @yield('content')

    <footer class="text-center py-8 text-[13px] opacity-60">
        <p>&copy; {{ date('Y') }} {{ $pribadi->nama ?? 'Portofolio' }}</p>
    </footer>

    <script>
        const t = document.getElementById('navToggle'), m = document.getElementById('mobileMenu');
        t?.addEventListener('click', () => {
            const closed = m.classList.toggle('hidden');
            m.classList.toggle('flex', !closed);
            t.setAttribute('aria-expanded', String(!closed));
        });
    </script>
</body>
</html>
