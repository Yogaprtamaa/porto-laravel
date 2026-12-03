@extends('layouts.app')

@section('title', 'Pesan Kontak | Admin')

@section('content')
    <main class="py-10">
        <div class="max-w-5xl mx-auto px-4">
            @include('admin.partials.nav')

            <h1 class="text-[30px] leading-[1.15] tracking-[-0.02em] font-bold">Pesan Kontak Masuk</h1>
            <p class="text-[14px] opacity-60 mt-1">Pesan dari form kontak publik (tabel <strong>tbl_kontak</strong>).</p>

            <div class="mt-5 glass rounded-apple overflow-hidden">
                @if ($messages->isEmpty())
                    <p class="p-6 text-center opacity-60">Belum ada pesan masuk.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-[15px]">
                            <thead>
                                <tr class="bg-black/5 dark:bg-white/5 text-left">
                                    <th class="px-4 py-3">Pengirim</th>
                                    <th class="px-4 py-3">Pesan</th>
                                    <th class="px-4 py-3">Waktu</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/10 dark:divide-white/10">
                                @foreach ($messages as $pesan)
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <p class="font-medium">{{ $pesan->nama }}</p>
                                            <p class="text-[13px] opacity-60">{{ $pesan->email }}</p>
                                        </td>
                                        <td class="px-4 py-3">{{ $pesan->pesan }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-[13px] opacity-60">{{ $pesan->dibuat_pada }}</td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            <form action="{{ route('admin.kontak.destroy', $pesan) }}" method="post" onsubmit="return confirm('Hapus pesan ini?')">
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
                {{ $messages->links() }}
            </div>
        </div>
    </main>
@endsection
