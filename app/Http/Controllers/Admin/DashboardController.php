<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Kontak;
use App\Models\Portofolio;
use App\Models\Ulasan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalKategori' => Kategori::count(),
            'totalProyek' => Portofolio::count(),
            'totalUlasan' => Ulasan::count(),
            'totalKontak' => Kontak::count(),
            'ulasanTerbaru' => Ulasan::with('portofolio')->latest('id_ulasan')->take(5)->get(),
            'kontakTerbaru' => Kontak::orderByDesc('id_kontak')->take(5)->get(),
        ]);
    }
}
