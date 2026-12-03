<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProyekRequest;
use App\Models\Kategori;
use App\Models\Portofolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProyekController extends Controller
{
    public function index(): View
    {
        $projects = Portofolio::with('kategori')
            ->withCount('ulasan')
            ->orderBy('urutan')
            ->orderByDesc('id_portofolio')
            ->paginate(10);

        return view('admin.proyek.index', compact('projects'));
    }

    public function create(): View
    {
        $categories = Kategori::orderBy('nama')->get();

        return view('admin.proyek.create', compact('categories'));
    }

    public function store(ProyekRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['tags'] = $data['tags'] ?? '';

        Portofolio::create($data);

        return redirect()
            ->route('admin.proyek.index')
            ->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function edit(Portofolio $portofolio): View
    {
        $categories = Kategori::orderBy('nama')->get();

        return view('admin.proyek.edit', [
            'project' => $portofolio,
            'categories' => $categories,
        ]);
    }

    public function update(ProyekRequest $request, Portofolio $portofolio): RedirectResponse
    {
        $data = $request->validated();
        $data['tags'] = $data['tags'] ?? '';

        $portofolio->update($data);

        return redirect()
            ->route('admin.proyek.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Portofolio $portofolio): RedirectResponse
    {
        $portofolio->delete();

        return redirect()
            ->route('admin.proyek.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }
}
