@extends('layouts.app')

@section('title', 'Login Admin | Portofolio')

@section('content')
    <main class="py-12">
        <div class="max-w-md mx-auto px-4">
            <div class="glass rounded-apple p-6">
                <h1 class="text-[28px] leading-[1.15] tracking-[-0.02em] font-bold">Login Admin</h1>
                <p class="text-[14px] opacity-60 mt-1">Masuk untuk mengelola kategori, proyek portofolio, dan pesan kontak.</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-apple border border-systemred/30 bg-systemred/10 p-4 text-[14px]" role="alert">
                        <ul class="list-disc list-inside text-systemred">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="post" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-[15px] font-medium mb-1.5">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="yoga@gmail.com" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" required autofocus>
                    </div>

                    <div>
                        <label for="password" class="block text-[15px] font-medium mb-1.5">Password</label>
                        <input type="password" id="password" name="password" placeholder="••••••••" class="input-apple w-full min-h-tap rounded-xl px-4 border border-black/10 dark:border-white/20 bg-white dark:bg-black" required>
                    </div>

                    <label class="flex items-center gap-2 text-[14px] opacity-80">
                        <input type="checkbox" name="remember" value="1" class="rounded">
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit" class="w-full min-h-tap rounded-full bg-systemblue text-white font-semibold">Masuk ke Panel Admin</button>
                </form>

                <p class="mt-4 text-[12px] opacity-60">
                    Akun default seeder: <strong>yoga@gmail.com</strong> / <strong>password</strong>
                </p>
            </div>
        </div>
    </main>
@endsection
