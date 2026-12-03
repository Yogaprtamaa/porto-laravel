@extends('layouts.app')

@section('title', $project->judul.' | Portofolio')

@section('content')
    @php
        $tags = array_filter(array_map('trim', explode(',', (string) $project->tags)));
        $projectLink = $project->link === 'index.php#tentang'
            ? route('beranda').'#tentang'
            : $project->link;
        $gambarUrl = str_starts_with((string) $project->gambar, 'http')
            ? $project->gambar
            : asset($project->gambar);
    @endphp

    <main class="py-10">
        <div class="max-w-4xl mx-auto px-4">
            <a href="{{ route('proyek') }}" class="inline-flex items-center text-[15px] text-systemblue font-medium mb-4">&larr; Kembali ke Daftar Proyek</a>

            <article class="glass rounded-apple overflow-hidden">
                <img src="{{ $gambarUrl }}" alt="Tampilan {{ $project->judul }}" class="w-full max-h-[380px] object-cover">
                <div class="p-6">
                    <div class="flex flex-wrap items-center gap-2 text-[13px] mb-2">
                        <span class="px-3 py-1 rounded-full bg-systemblue/10 text-systemblue font-semibold">
                            {{ $project->kategori?->nama ?? 'Tanpa kategori' }}
                        </span>
                        @if ($rataRating !== null)
                            <span class="px-3 py-1 rounded-full bg-black/5 dark:bg-white/10 font-medium">
                                Rating {{ number_format($rataRating, 1) }} / 5 ({{ $project->ulasan->count() }} ulasan)
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-black/5 dark:bg-white/10 opacity-70">Belum ada ulasan</span>
                        @endif
                    </div>

                    <h1 class="text-[30px] leading-[1.15] tracking-[-0.02em] font-bold">{{ $project->judul }}</h1>
                    <p class="mt-3 text-[17px] opacity-85">{{ $project->deskripsi }}</p>

                    @if ($tags)
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach ($tags as $tag)
                                <span class="text-[13px] px-3 py-1 rounded-full bg-black/10 dark:bg-white/15">{{ $tag }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ $projectLink }}" class="min-h-tap inline-flex items-center justify-center px-6 rounded-full bg-systemblue text-white font-semibold">{{ $project->label_link }}</a>
                        <a href="{{ route('kontak') }}" class="min-h-tap inline-flex items-center justify-center px-6 rounded-full border border-black/10 dark:border-white/20 font-semibold">Diskusi Proyek Ini</a>
                    </div>
                </div>
            </article>

            <!-- Bagian Ulasan Pengunjung (Proyek Mini) -->
            <section id="ulasan" class="mt-8">
                <h2 class="text-[24px] font-bold tracking-tight">Ulasan Pengunjung</h2>
                <p class="text-[14px] opacity-60 mt-1">Beri rating dan komentar untuk proyek ini tanpa perlu login (tabel <strong>tbl_ulasan</strong>).</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-apple border border-systemred/30 bg-systemred/10 p-4 text-[15px]" role="alert">
                        <p class="font-semibold text-systemred">Data ulasan belum valid:</p>
                        <ul class="mt-1 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @elseif (session('status'))
                    <div class="mt-4 rounded-apple border border-systemgreen/30 bg-systemgreen/10 p-4 text-[15px]" role="status">
                        <p class="font-semibold text-systemgreen">{{ session('status') }}</p>
                    </div>
                @endif

                <div class="grid gap-6 md:grid-cols-12 mt-4">
                    <form action="{{ route('proyek.ulasan.store', $project) }}" method="post" class="glass rounded-apple p-5 md:col-span-5 self-start">
                        @csrf
                        <h3 class="text-[18px] font-semibold mb-4">Tulis Ulasan</h3>

                        <div class="mb-4">
                            <label for="nama_pengulas" class="block text-[15px] font-medium mb-1.5">Nama</label>
                            <input type="text" id="nama_pengulas" name="nama_pengulas" value="{{ old('nama_pengulas') }}" placeholder="Nama kamu" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" required>
                            @error('nama_pengulas')
                                <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="rating" class="block text-[15px] font-medium mb-1.5">Rating (1 – 5)</label>
                            <select id="rating" name="rating" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" required>
                                <option value="">Pilih rating</option>
                                @for ($star = 5; $star >= 1; $star--)
                                    <option value="{{ $star }}" @selected((string) old('rating') === (string) $star)>
                                        {{ $star }} / 5 {{ str_repeat('★', $star) }}
                                    </option>
                                @endfor
                            </select>
                            @error('rating')
                                <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="komentar" class="block text-[15px] font-medium mb-1.5">Komentar <span class="opacity-60 font-normal">(opsional)</span></label>
                            <textarea id="komentar" name="komentar" rows="4" placeholder="Tulis masukan atau komentar..." class="input-apple w-full rounded-xl px-4 py-3 border border-black/10 dark:border-white/20 bg-white dark:bg-black">{{ old('komentar') }}</textarea>
                            @error('komentar')
                                <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full min-h-tap rounded-full bg-systemblue text-white font-semibold">Kirim Ulasan</button>
                    </form>

                    <div class="md:col-span-7 space-y-3">
                        @if ($project->ulasan->isEmpty())
                            <div class="glass rounded-apple p-6 text-center">
                                <p class="font-semibold">Belum ada ulasan untuk proyek ini.</p>
                                <p class="text-[14px] opacity-60 mt-1">Jadilah yang pertama memberikan ulasan!</p>
                            </div>
                        @else
                            @foreach ($project->ulasan as $review)
                                <article class="glass rounded-apple p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold">{{ $review->nama_pengulas }}</p>
                                        <span class="text-[14px] font-semibold text-systemblue">
                                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }} ({{ $review->rating }}/5)
                                        </span>
                                    </div>
                                    @if ($review->komentar)
                                        <p class="mt-2 text-[15px] opacity-85">{{ $review->komentar }}</p>
                                    @endif
                                    @if ($review->created_at)
                                        <p class="mt-2 text-[12px] opacity-50">{{ $review->created_at->format('d M Y, H:i') }}</p>
                                    @endif
                                </article>
                            @endforeach
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </main>
@endsection
