<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\DataPribadi;
use App\Models\Kontak;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $pribadi = DataPribadi::orderBy('id_data')->first() ?? new DataPribadi;

        return view('contact', [
            'pribadi' => $pribadi,
        ]);
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        Kontak::create($request->validated());

        return redirect()
            ->route('kontak')
            ->with('status', 'sukses');
    }
}
