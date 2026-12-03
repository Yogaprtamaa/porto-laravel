<?php

namespace App\Http\Controllers;

use App\Models\DataPribadi;
use App\Models\Kategori;
use App\Models\Portofolio;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProyekController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategoriId = $request->filled('kategori') ? (int) $request->query('kategori') : null;

        $projects = Portofolio::query()
            ->with('kategori')
            ->withCount('ulasan')
            ->when($q !== '', function ($query) use ($q): void {
                $cari = '%'.$q.'%';

                $query->where(function ($sub) use ($cari): void {
                    $sub->where('judul', 'like', $cari)
                        ->orWhere('deskripsi', 'like', $cari)
                        ->orWhere('tags', 'like', $cari);
                });
            })
            ->when($kategoriId !== null, function ($query) use ($kategoriId): void {
                $query->where('kategori_id', $kategoriId);
            })
            ->orderBy('urutan')
            ->orderBy('id_portofolio')
            ->get();

        $categories = Kategori::orderBy('nama')->get();
        $pribadi = DataPribadi::orderBy('id_data')->first() ?? new DataPribadi;

        return view('proyek', [
            'q' => $q,
            'kategoriId' => $kategoriId,
            'projects' => $projects,
            'categories' => $categories,
            'pribadi' => $pribadi,
        ]);
    }

    public function show(Portofolio $portofolio): View
    {
        $portofolio->load([
            'kategori',
            'ulasan' => fn ($query) => $query->latest('id_ulasan'),
        ]);

        $rataRating = $portofolio->ulasan->isNotEmpty()
            ? round((float) $portofolio->ulasan->avg('rating'), 1)
            : null;

        return view('proyek.show', [
            'project' => $portofolio,
            'rataRating' => $rataRating,
        ]);
    }
}
