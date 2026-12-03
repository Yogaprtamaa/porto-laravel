@extends('layouts.app')
@section('title', 'Portofolio | Beranda')
@section('content')

    <main>
        <!-- Beranda -->
        <section id="beranda" class="py-10">
            <div class="max-w-5xl mx-auto px-4">
                <div class="grid gap-8 md:grid-cols-2 items-center">
                    <div class="text-center md:text-left">
                        <p class="text-[15px] opacity-60 mb-2">Halo, selamat datang di portofolio saya</p>
                        <h1 class="text-[34px] leading-[1.15] tracking-[-0.02em] font-bold">Hi, I'm {{ $pribadi->nama }}</h1>
                        <p class="text-[17px] mt-1 opacity-80">{{ $pribadi->profesi }}</p>
                        <p class="mt-2 opacity-80">{{ $pribadi->deskripsi }}</p>
                        <div class="mt-4 flex gap-2 justify-center md:justify-start flex-wrap">
                            <a href="{{ route('proyek') }}" class="min-h-tap inline-flex items-center px-6 rounded-full bg-systemblue text-white font-semibold">Lihat Proyek</a>
                            <a href="{{ route('kontak') }}" class="min-h-tap inline-flex items-center px-6 rounded-full glass font-semibold">Let's talk</a>
                        </div>
                    </div>
                    <div class="text-center">
                        <img src="{{ asset($pribadi->foto ?: 'assets/image.png') }}" alt="Foto profil {{ $pribadi->nama }}" class="hero-img mx-auto">
                    </div>
                </div>
            </div>
        </section>

        <!-- Tentang Saya -->
        <section id="tentang" class="py-10 bg-white dark:bg-black">
            <div class="max-w-3xl mx-auto px-4">
                <h2 class="text-[22px] font-bold tracking-tight">Tentang Saya</h2>
                <p class="mt-2 opacity-80">{{ $pribadi->deskripsi }}</p>

                <h3 class="mt-8 text-[20px] font-semibold">Biodata</h3>
                <p class="text-[13px] opacity-60">Data diambil dari tabel <strong>tbl_data_pribadi</strong>.</p>
                <div class="mt-2 overflow-x-auto rounded-apple border border-black/10 dark:border-white/10">
                    <table class="w-full text-[16px]">
                        <thead>
                            <tr class="bg-[#F2F2F7] dark:bg-[#1C1C1E] text-left">
                                <th scope="col" class="px-4 py-3 min-h-tap">Keterangan</th>
                                <th scope="col" class="px-4 py-3 min-h-tap">Isi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/10 dark:divide-white/10">
                            <tr><td class="px-4 py-3">Nama</td><td class="px-4 py-3">{{ $pribadi->nama }}</td></tr>
                            <tr><td class="px-4 py-3">NIM</td><td class="px-4 py-3">{{ $pribadi->nim }}</td></tr>
                            <tr><td class="px-4 py-3">Profesi</td><td class="px-4 py-3">{{ $pribadi->profesi }}</td></tr>
                            <tr><td class="px-4 py-3">Lokasi</td><td class="px-4 py-3">{{ $pribadi->lokasi }}</td></tr>
                            <tr><td class="px-4 py-3">Email</td><td class="px-4 py-3">{{ $pribadi->email }}</td></tr>
                            <tr><td class="px-4 py-3">GitHub</td><td class="px-4 py-3"><a class="text-systemblue" href="https://github.com/{{ $pribadi->github }}">{{ $pribadi->github }}</a></td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="grid gap-8 md:grid-cols-2 mt-6">
                    <div>
                        <h3 class="text-[20px] font-semibold">Skill</h3>
                        <p class="text-[13px] opacity-60">Tabel <strong>tbl_skill</strong>.</p>
                        @if ($skills->isEmpty())
                            <p class="mt-2 opacity-60">Belum ada data skill.</p>
                        @else
                            <ul class="mt-2 rounded-apple overflow-hidden border border-black/10 dark:border-white/10 divide-y divide-black/10 dark:divide-white/10">
                                @foreach ($skills as $skill)
                                    <li class="min-h-tap flex items-center justify-between gap-2 px-4 py-3">
                                        <span>{{ $skill->nama_skill }}</span>
                                        <span class="text-[13px] px-2 py-0.5 rounded-full bg-black/10 dark:bg-white/15">{{ $skill->level }}{{ $skill->keterangan !== '' ? ' · ' . $skill->keterangan : '' }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-[20px] font-semibold">Hobi</h3>
                        <p class="text-[13px] opacity-60">Tabel <strong>tbl_hobi</strong>.</p>
                        @if ($hobi->isEmpty())
                            <p class="mt-2 opacity-60">Belum ada data hobi.</p>
                        @else
                            <ol class="mt-2 rounded-apple overflow-hidden border border-black/10 dark:border-white/10 divide-y divide-black/10 dark:divide-white/10 list-decimal list-inside">
                                @foreach ($hobi as $item)
                                    <li class="min-h-tap px-4 py-3">{{ $item->hobi }}</li>
                                @endforeach
                            </ol>
                        @endif
                    </div>
                </div>

                <h3 class="mt-8 text-[20px] font-semibold">Pendidikan</h3>
                <p class="text-[13px] opacity-60">Tabel <strong>tbl_pendidikan</strong>.</p>
                @if ($pendidikan->isEmpty())
                    <p class="mt-2 opacity-60">Belum ada data pendidikan.</p>
                @else
                    <div class="mt-2 rounded-apple overflow-hidden border border-black/10 dark:border-white/10 divide-y divide-black/10 dark:divide-white/10">
                        @foreach ($pendidikan as $riwayat)
                            <div class="px-4 py-3">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <p class="font-semibold">{{ $riwayat->jenjang }} · {{ $riwayat->institusi }}</p>
                                    <p class="text-[13px] opacity-60">{{ $riwayat->tahun_mulai }} – {{ $riwayat->tahun_selesai !== null ? $riwayat->tahun_selesai : 'Sekarang' }}</p>
                                </div>
                                <p class="text-[15px] opacity-80">{{ $riwayat->jurusan }}{{ $riwayat->keterangan !== '' ? ' · ' . $riwayat->keterangan : '' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection
