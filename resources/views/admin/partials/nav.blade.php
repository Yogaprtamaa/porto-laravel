<div class="glass rounded-apple p-2 mb-6 flex flex-wrap items-center justify-between gap-2">
    <div class="flex flex-wrap items-center gap-1">
        <a href="{{ route('admin.dashboard') }}" class="min-h-tap inline-flex items-center px-4 rounded-full text-[15px] {{ request()->routeIs('admin.dashboard') ? 'bg-systemblue text-white font-semibold' : 'opacity-75 hover:opacity-100' }}">Dashboard</a>
        <a href="{{ route('admin.kategori.index') }}" class="min-h-tap inline-flex items-center px-4 rounded-full text-[15px] {{ request()->routeIs('admin.kategori.*') ? 'bg-systemblue text-white font-semibold' : 'opacity-75 hover:opacity-100' }}">Kategori</a>
        <a href="{{ route('admin.proyek.index') }}" class="min-h-tap inline-flex items-center px-4 rounded-full text-[15px] {{ request()->routeIs('admin.proyek.*') ? 'bg-systemblue text-white font-semibold' : 'opacity-75 hover:opacity-100' }}">Proyek</a>
        <a href="{{ route('admin.kontak.index') }}" class="min-h-tap inline-flex items-center px-4 rounded-full text-[15px] {{ request()->routeIs('admin.kontak.*') ? 'bg-systemblue text-white font-semibold' : 'opacity-75 hover:opacity-100' }}">Pesan Kontak</a>
    </div>
    <span class="px-3 text-[13px] opacity-60">{{ auth()->user()->name }}</span>
</div>

@if (session('success'))
    <div class="mb-6 rounded-apple border border-systemgreen/30 bg-systemgreen/10 p-4 text-[15px]" role="status">
        <p class="font-semibold text-systemgreen">{{ session('success') }}</p>
    </div>
@endif
