@extends('layouts.app')

@section('title', 'Edit Proyek | Admin')

@section('content')
    <main class="py-10">
        <div class="max-w-2xl mx-auto px-4">
            @include('admin.partials.nav')

            <div class="glass rounded-apple p-6">
                <h1 class="text-[26px] font-bold">Edit Proyek</h1>
                <p class="text-[14px] opacity-60 mt-1">Perbarui data proyek <strong>{{ $project->judul }}</strong>.</p>

                <form action="{{ route('admin.proyek.update', $project) }}" method="post" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="judul" class="block text-[15px] font-medium mb-1.5">Judul Proyek</label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul', $project->judul) }}" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" required>
                        @error('judul') <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="kategori_id" class="block text-[15px] font-medium mb-1.5">Kategori</label>
                        <select id="kategori_id" name="kategori_id" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black">
                            <option value="">-- Tanpa kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id_kategori }}" @selected((string) old('kategori_id', $project->kategori_id) === (string) $category->id_kategori)>
                                    {{ $category->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id') <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-[15px] font-medium mb-1.5">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="input-apple w-full rounded-xl px-4 py-3 border border-black/10 dark:border-white/20 bg-white dark:bg-black" required>{{ old('deskripsi', $project->deskripsi) }}</textarea>
                        @error('deskripsi') <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="gambar" class="block text-[15px] font-medium mb-1.5">Path / URL Gambar</label>
                            <input type="text" id="gambar" name="gambar" value="{{ old('gambar', $project->gambar) }}" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" required>
                            @error('gambar') <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="tags" class="block text-[15px] font-medium mb-1.5">Tags (pisahkan koma)</label>
                            <input type="text" id="tags" name="tags" value="{{ old('tags', $project->tags) }}" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black">
                            @error('tags') <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="link" class="block text-[15px] font-medium mb-1.5">Link Proyek</label>
                            <input type="text" id="link" name="link" value="{{ old('link', $project->link) }}" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" required>
                            @error('link') <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="label_link" class="block text-[15px] font-medium mb-1.5">Label Tombol</label>
                            <input type="text" id="label_link" name="label_link" value="{{ old('label_link', $project->label_link) }}" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" required>
                            @error('label_link') <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="gaya_link" class="block text-[15px] font-medium mb-1.5">Gaya Tombol</label>
                            <select id="gaya_link" name="gaya_link" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" required>
                                <option value="primary" @selected(old('gaya_link', $project->gaya_link) === 'primary')>Primary (Biru)</option>
                                <option value="outline" @selected(old('gaya_link', $project->gaya_link) === 'outline')>Outline</option>
                            </select>
                            @error('gaya_link') <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="urutan" class="block text-[15px] font-medium mb-1.5">Urutan Tampil</label>
                            <input type="number" id="urutan" name="urutan" min="0" value="{{ old('urutan', $project->urutan) }}" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" required>
                            @error('urutan') <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="min-h-tap px-6 rounded-full bg-systemblue text-white font-semibold">Perbarui Proyek</button>
                        <a href="{{ route('admin.proyek.index') }}" class="min-h-tap inline-flex items-center px-5 rounded-full border border-black/10 dark:border-white/20 font-medium">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection
