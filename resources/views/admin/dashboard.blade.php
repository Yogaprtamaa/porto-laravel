@extends('layouts.app')

@section('title', 'Admin Dashboard | Portofolio')

@section('content')
    <main class="py-10">
        <div class="max-w-5xl mx-auto px-4">
            @include('admin.partials.nav')

            <h1 class="text-[30px] leading-[1.15] tracking-[-0.02em] font-bold">Panel Admin</h1>
            <p class="text-[15px] opacity-60 mt-1">Ringkasan data portofolio yang terhubung ke database MySQL.</p>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mt-5">
                <a href="{{ route('admin.kategori.index') }}" class="glass rounded-apple p-5 block hover:opacity-90">
                    <p class="text-[13px] opacity-60">Kategori Proyek</p>
                    <p class="text-[32px] font-bold mt-1">{{ $totalKategori }}</p>
                    <p class="text-[13px] text-systemblue mt-2">Kelola kategori &rarr;</p>
                </a>
                <a href="{{ route('admin.proyek.index') }}" class="glass rounded-apple p-5 block hover:opacity-90">
                    <p class="text-[13px] opacity-60">Total Proyek</p>
                    <p class="text-[32px] font-bold mt-1">{{ $totalProyek }}</p>
                    <p class="text-[13px] text-systemblue mt-2">Kelola proyek &rarr;</p>
                </a>
                <div class="glass rounded-apple p-5">
                    <p class="text-[13px] opacity-60">Ulasan Pengunjung</p>
                    <p class="text-[32px] font-bold mt-1">{{ $totalUlasan }}</p>
                    <p class="text-[13px] opacity-60 mt-2">Dari halaman detail proyek</p>
                </div>
                <a href="{{ route('admin.kontak.index') }}" class="glass rounded-apple p-5 block hover:opacity-90">
                    <p class="text-[13px] opacity-60">Pesan Kontak</p>
                    <p class="text-[32px] font-bold mt-1">{{ $totalKontak }}</p>
                    <p class="text-[13px] text-systemblue mt-2">Lihat pesan &rarr;</p>
                </a>
            </div>

            <div class="grid gap-6 md:grid-cols-2 mt-8">
                <section class="glass rounded-apple p-5">
                    <h2 class="text-[18px] font-semibold">Ulasan Terbaru</h2>
                    @if ($ulasanTerbaru->isEmpty())
                        <p class="mt-3 text-[14px] opacity-60">Belum ada ulasan.</p>
                    @else
                        <ul class="mt-3 divide-y divide-black/10 dark:divide-white/10">
                            @foreach ($ulasanTerbaru as $review)
                                <li class="py-3">
                                    <div class="flex items-center justify-between gap-2 text-[14px]">
                                        <span class="font-semibold">{{ $review->nama_pengulas }}</span>
                                        <span class="text-systemblue font-semibold">{{ $review->rating }}/5</span>
                                    </div>
                                    <p class="text-[13px] opacity-60">{{ $review->portofolio?->judul ?? '-' }}</p>
                                    @if ($review->komentar)
                                        <p class="text-[14px] opacity-85 mt-1">{{ $review->komentar }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <section class="glass rounded-apple p-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-[18px] font-semibold">Pesan Kontak Terbaru</h2>
                        <a href="{{ route('admin.kontak.index') }}" class="text-[13px] text-systemblue">Semua &rarr;</a>
                    </div>
                    @if ($kontakTerbaru->isEmpty())
                        <p class="mt-3 text-[14px] opacity-60">Belum ada pesan masuk.</p>
                    @else
                        <ul class="mt-3 divide-y divide-black/10 dark:divide-white/10">
                            @foreach ($kontakTerbaru as $pesan)
                                <li class="py-3">
                                    <div class="flex items-center justify-between gap-2 text-[14px]">
                                        <span class="font-semibold">{{ $pesan->nama }}</span>
                                        <span class="text-[12px] opacity-60">{{ $pesan->email }}</span>
                                    </div>
                                    <p class="text-[14px] opacity-85 mt-1">{{ $pesan->pesan }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>
        </div>
    </main>
@endsection
