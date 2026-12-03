<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUlasanRequest;
use App\Models\Portofolio;
use Illuminate\Http\RedirectResponse;

class UlasanController extends Controller
{
    public function store(StoreUlasanRequest $request, Portofolio $portofolio): RedirectResponse
    {
        $portofolio->ulasan()->create($request->validated());

        return redirect()
            ->route('proyek.show', $portofolio)
            ->with('status', 'Ulasan berhasil dikirim.');
    }
}
