@extends('layouts.app')

@section('title', 'Portofolio | Proyek')

@section('content')
    <main class="py-10">
        <section id="proyek">
            <div class="max-w-5xl mx-auto px-4">
                <h1 class="text-[34px] leading-[1.15] tracking-[-0.02em] font-bold">Proyek Saya</h1>
                <p class="text-[15px] opacity-60 mt-1">Project yang datanya diambil dari tabel <strong>tbl_portofolio</strong> dan relasi <strong>tbl_kategori</strong>.</p>

                <form action="{{ route('proyek') }}" method="get" class="glass rounded-apple p-4 mt-4 flex flex-col sm:flex-row gap-2">
                    <label for="q" class="sr-only">Cari proyek</label>
                    <input type="search" id="q" name="q" value="{{ $q }}" placeholder="Cari proyek, mis. Tailwind, Solana..." class="input-apple flex-1 min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black">
                    <label for="kategori" class="sr-only">Filter kategori</label>
                    <select id="kategori" name="kategori" class="input-apple min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id_kategori }}" @selected($kategoriId === $category->id_kategori)>
                                {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="min-h-tap px-6 rounded-full bg-systemblue text-white font-semibold">Cari (GET)</button>
                    @if ($q !== '' || $kategoriId !== null)
                        <a href="{{ route('proyek') }}" class="min-h-tap inline-flex items-center justify-center px-6 rounded-full glass font-semibold">Reset</a>
                    @endif
                </form>

                @if ($q !== '' || $kategoriId !== null)
                    <p class="mt-3 text-[15px]">
                        Menampilkan <strong>{{ $projects->count() }} proyek</strong>
                        @if ($q !== '')
                            untuk kata kunci <strong>{{ $q }}</strong>
                        @endif
                        @if ($kategoriId !== null)
                            @php
                                $selectedCategory = $categories->firstWhere('id_kategori', $kategoriId);
                            @endphp
                            @if ($selectedCategory)
                                pada kategori <strong>{{ $selectedCategory->nama }}</strong>
                            @endif
                        @endif
                        .
                    </p>
                @endif

                @if ($projects->isEmpty())
                    <div class="glass rounded-apple p-6 mt-4 text-center">
                        <p class="font-semibold">Proyek tidak ditemukan.</p>
                        <p class="opacity-60 text-[15px] mt-1">Coba kata kunci atau kategori lain, misalnya "HTML", "Tailwind", atau "Solana".</p>
                    </div>
                @else
                    <div class="grid gap-4 md:grid-cols-3 mt-4">
                        @foreach ($projects as $project)
                            @php
                                $tags = array_filter(array_map('trim', explode(',', (string) $project->tags)));
                                $linkClass = $project->gaya_link === 'outline'
                                    ? 'border border-black/10 dark:border-white/20 text-systemblue'
                                    : 'bg-systemblue text-white';
                                $projectLink = $project->link === 'index.php#tentang'
                                    ? route('beranda').'#tentang'
                                    : $project->link;
                                $gambarUrl = str_starts_with((string) $project->gambar, 'http')
                                    ? $project->gambar
                                    : asset($project->gambar);
                            @endphp
                            <article class="glass rounded-apple overflow-hidden flex flex-col h-full">
                                <a href="{{ route('proyek.show', $project) }}" class="block">
                                    <img src="{{ $gambarUrl }}" class="w-full aspect-video object-cover" alt="Tampilan {{ $project->judul }}">
                                </a>
                                <div class="p-4 flex flex-col flex-1">
                                    <div class="flex items-center justify-between gap-2 text-[12px] mb-1">
                                        <span class="px-2.5 py-0.5 rounded-full bg-systemblue/10 text-systemblue font-medium">
                                            {{ $project->kategori?->nama ?? 'Tanpa kategori' }}
                                        </span>
                                        <span class="opacity-60">{{ $project->ulasan_count }} ulasan</span>
                                    </div>
                                    <h2 class="text-[20px] font-semibold">
                                        <a href="{{ route('proyek.show', $project) }}" class="hover:text-systemblue">{{ $project->judul }}</a>
                                    </h2>
                                    <p class="mt-1 text-[16px] opacity-80 flex-1">{{ $project->deskripsi }}</p>

                                    @if ($tags)
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach ($tags as $tag)
                                                <span class="text-[13px] px-2 py-0.5 rounded-full bg-black/10 dark:bg-white/15">{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="mt-4 flex flex-col gap-2">
                                        <a href="{{ route('proyek.show', $project) }}" class="min-h-tap inline-flex items-center justify-center px-6 rounded-full font-semibold border border-black/10 dark:border-white/20 hover:opacity-80">Detail &amp; Ulasan</a>
                                        <a href="{{ $projectLink }}" class="min-h-tap inline-flex items-center justify-center px-6 rounded-full font-semibold {{ $linkClass }}">{{ $project->label_link }}</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                <p class="mt-8">Lihat kode saya lainnya di <a class="text-systemblue" href="https://github.com/{{ $pribadi->github ?? '' }}">GitHub</a></p>
            </div>
        </section>
    </main>
@endsection
