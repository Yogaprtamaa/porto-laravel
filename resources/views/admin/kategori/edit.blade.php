@extends('layouts.app')

@section('title', 'Edit Kategori | Admin')

@section('content')
    <main class="py-10">
        <div class="max-w-xl mx-auto px-4">
            @include('admin.partials.nav')

            <div class="glass rounded-apple p-6">
                <h1 class="text-[26px] font-bold">Edit Kategori</h1>
                <p class="text-[14px] opacity-60 mt-1">Perbarui nama kategori; slug akan ikut diperbarui otomatis.</p>

                <form action="{{ route('admin.kategori.update', $kategori) }}" method="post" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="nama" class="block text-[15px] font-medium mb-1.5">Nama Kategori</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $kategori->nama) }}" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" required>
                        @error('nama')
                            <p class="mt-1 text-[13px] text-systemred">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="min-h-tap px-6 rounded-full bg-systemblue text-white font-semibold">Perbarui</button>
                        <a href="{{ route('admin.kategori.index') }}" class="min-h-tap inline-flex items-center px-5 rounded-full border border-black/10 dark:border-white/20 font-medium">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection
