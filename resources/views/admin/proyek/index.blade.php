@extends('layouts.app')

@section('title', 'Kelola Proyek | Admin')

@section('content')
    <main class="py-10">
        <div class="max-w-5xl mx-auto px-4">
            @include('admin.partials.nav')

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-[30px] leading-[1.15] tracking-[-0.02em] font-bold">Kelola Proyek</h1>
                    <p class="text-[14px] opacity-60 mt-1">CRUD tabel <strong>tbl_portofolio</strong> dengan Form Request, relasi kategori, dan pagination.</p>
                </div>
                <a href="{{ route('admin.proyek.create') }}" class="min-h-tap inline-flex items-center px-5 rounded-full bg-systemblue text-white font-semibold">+ Tambah Proyek</a>
            </div>

            <div class="mt-5 glass rounded-apple overflow-hidden">
                @if ($projects->isEmpty())
                    <p class="p-6 text-center opacity-60">Belum ada proyek.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-[15px]">
                            <thead>
                                <tr class="bg-black/5 dark:bg-white/5 text-left">
                                    <th class="px-4 py-3">Urutan</th>
                                    <th class="px-4 py-3">Judul</th>
                                    <th class="px-4 py-3">Kategori</th>
                                    <th class="px-4 py-3">Ulasan</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/10 dark:divide-white/10">
                                @foreach ($projects as $project)
                                    <tr>
                                        <td class="px-4 py-3">{{ $project->urutan }}</td>
                                        <td class="px-4 py-3">
                                            <a href="{{ route('proyek.show', $project) }}" class="font-medium hover:text-systemblue">{{ $project->judul }}</a>
                                            <p class="text-[12px] opacity-60">{{ $project->tags }}</p>
                                        </td>
                                        <td class="px-4 py-3">{{ $project->kategori?->nama ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $project->ulasan_count }}</td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                            <a href="{{ route('admin.proyek.edit', $project) }}" class="inline-flex items-center px-3 py-1.5 rounded-full border border-black/10 dark:border-white/20 text-[13px] font-medium text-systemblue">Edit</a>
                                            <form action="{{ route('admin.proyek.destroy', $project) }}" method="post" class="inline" onsubmit="return confirm('Hapus proyek ini beserta ulasannya?')">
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

            <div class="mt-4">
                {{ $projects->links() }}
            </div>
        </div>
    </main>
@endsection
