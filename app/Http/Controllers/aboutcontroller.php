<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function show($nama, $nim, $umur)
    {
        return view('about', [
            'nama' => $nama,
            'nim' => $nim,
            'umur' => $umur
        ]);
    }
}
