<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = Pengguna::with('telepon')->get(); // <== eager load relasi
        return view('pengguna.index', ['pengguna' => $pengguna]);
    }
}
