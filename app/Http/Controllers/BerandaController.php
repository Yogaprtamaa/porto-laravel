<?php

namespace App\Http\Controllers;

use App\Models\DataPribadi;
use App\Models\Hobi;
use App\Models\Pendidikan;
use App\Models\Skill;

class BerandaController extends Controller
{
    public function index()
    {
        return view('beranda', [
            'pribadi' => DataPribadi::orderBy('id_data')->first() ?? new DataPribadi,
            'pendidikan' => Pendidikan::orderByDesc('tahun_mulai')->orderByDesc('id_pendidikan')->get(),
            'skills' => Skill::orderBy('urutan')->orderBy('id_skill')->get(),
            'hobi' => Hobi::orderBy('urutan')->orderBy('id_hobi')->get(),
        ]);
    }
}
