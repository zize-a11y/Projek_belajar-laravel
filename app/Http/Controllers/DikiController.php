<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Hadiah;

class DikiController extends Controller
{
    public function index()
    {
        // Ambil semua anggota beserta relasi hadiahnya
        $anggota = Anggota::with('hadiah')->get();

        return view('anggota', ['anggota' => $anggota]);
    }
}
