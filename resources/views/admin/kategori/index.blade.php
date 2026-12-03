@extends('layouts.app')

@section('title', 'Kelola Kategori | Admin')

@section('content')
    <main class="py-10">
        <div class="max-w-5xl mx-auto px-4">
            @include('admin.partials.nav')

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-[30px] leading-[1.15] tracking-[-0.02em] font-bold">Kelola Kategori</h1>
                    <p class="text-[14px] opacity-60 mt-1">CRUD tabel <strong>tbl_kategori</strong> (Bab 4.3 – Resource Controller).</p>
                </div>
                <a href="{{ route('admin.kategori.create') }}" class="min-h-tap inline-flex items-center px-5 rounded-full bg-systemblue text-white font-semibold">+ Tambah Kategori</a>
            </div>

            <div class="mt-5 glass rounded-apple overflow-hidden">
                @if ($categories->isEmpty())
                    <p class="p-6 text-center opacity-60">Belum ada kategori.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-[15px]">
                            <thead>
                                <tr class="bg-black/5 dark:bg-white/5 text-left">
                                    <th class="px-4 py-3">No</th>
                                    <th class="px-4 py-3">Nama</th>
                                    <th class="px-4 py-3">Slug</th>
                                    <th class="px-4 py-3">Jumlah Proyek</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/10 dark:divide-white/10">
                                @foreach ($categories as $category)
                                    <tr>
                                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 font-medium">{{ $category->nama }}</td>
                                        <td class="px-4 py-3 opacity-70">{{ $category->slug }}</td>
                                        <td class="px-4 py-3">{{ $category->portofolios_count }}</td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                            <a href="{{ route('admin.kategori.edit', $category) }}" class="inline-flex items-center px-3 py-1.5 rounded-full border border-black/10 dark:border-white/20 text-[13px] font-medium text-systemblue">Edit</a>
                                            <form action="{{ route('admin.kategori.destroy', $category) }}" method="post" class="inline" onsubmit="return confirm('Hapus kategori ini? Proyek terkait akan menjadi tanpa kategori.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-full border border-systemred/30 text-[13px] font-medium text-systemred">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </main>
@endsection
