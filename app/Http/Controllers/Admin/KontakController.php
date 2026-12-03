<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KontakController extends Controller
{
    public function index(): View
    {
        $messages = Kontak::orderByDesc('id_kontak')->paginate(10);

        return view('admin.kontak.index', compact('messages'));
    }

    public function destroy(Kontak $kontak): RedirectResponse
    {
        $kontak->delete();

        return redirect()
            ->route('admin.kontak.index')
            ->with('success', 'Pesan kontak berhasil dihapus.');
    }
}
