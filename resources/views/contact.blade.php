@extends('layouts.app')

@section('title', 'Portofolio | Kontak')

@section('content')
    <main class="py-10">
        <section id="kontak">
            <div class="max-w-3xl mx-auto px-4">
                <h1 class="text-[34px] leading-[1.15] tracking-[-0.02em] font-bold">Hubungi Saya</h1>
                <p class="text-[15px] opacity-60 mt-1">Isi form di bawah ini untuk mengirim pesan.</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-apple border border-systemred/30 bg-systemred/10 p-4 text-[15px]" role="alert">
                        <p class="font-semibold text-systemred">Data belum valid:</p>
                        <ul class="mt-1 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @elseif (session('status') === 'sukses')
                    <div class="mt-4 rounded-apple border border-systemgreen/30 bg-systemgreen/10 p-4 text-[15px]" role="status">
                        <p class="font-semibold text-systemgreen">Pesan berhasil dikirim dan tersimpan di tabel tbl_kontak.</p>
                    </div>
                @endif

                <div class="grid gap-4 md:grid-cols-12 mt-4">
                    <aside class="glass rounded-apple p-4 md:col-span-5 h-full">
                        <h2 class="text-[20px] font-semibold">Info Kontak</h2>
                        <p class="text-[13px] opacity-60">Tabel <strong>tbl_data_pribadi</strong>.</p>
                        <ul class="mt-2 space-y-2 text-[16px]">
                            <li><strong>Email:</strong> {{ $pribadi->email ?: '-' }}</li>
                            <li><strong>GitHub:</strong> <a class="text-systemblue" href="https://github.com/{{ $pribadi->github ?? '' }}">{{ $pribadi->github ?: '-' }}</a></li>
                            <li><strong>Lokasi:</strong> {{ $pribadi->lokasi ?: '-' }}</li>
                        </ul>
                    </aside>
                    <form action="{{ route('kontak.store') }}" method="post" class="glass rounded-apple p-4 md:col-span-7">
                        @csrf
                        <div class="mb-4">
                            <label for="nama" class="block text-[16px] font-medium mb-2">Nama</label>
                            <input type="text" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" id="nama" name="nama" placeholder="Nama kamu" value="{{ old('nama') }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="email" class="block text-[16px] font-medium mb-2">Email</label>
                            <input type="email" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" id="email" name="email" placeholder="email@contoh.com" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="pesan" class="block text-[16px] font-medium mb-2">Pesan</label>
                            <textarea class="input-apple w-full rounded-xl px-4 py-3 border border-black/10 dark:border-white/20 bg-white dark:bg-black" id="pesan" name="pesan" rows="5" placeholder="Tulis pesan..." required>{{ old('pesan') }}</textarea>
                        </div>
                        <button type="submit" class="w-full min-h-tap rounded-full bg-systemblue text-white font-semibold">Kirim Pesan</button>
                        <p class="mt-2 text-[13px] opacity-60">Form ini menggunakan method <strong>POST</strong> dan disimpan ke MySQL (<strong>tbl_kontak</strong>). Contoh fitur <strong>GET</strong> ada di <a class="text-systemblue" href="{{ route('proyek') }}">pencarian proyek</a>.</p>
                    </form>
                </div>
            </div>
        </section>
    </main>
@endsection
