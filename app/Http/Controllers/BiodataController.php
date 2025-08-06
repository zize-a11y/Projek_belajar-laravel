<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View; 

class BiodataController extends Controller
{
    public function index()
    {
        $nama = 'Aurellia';
        $umur = 20; 
        $alamat = 'sumbawa, ntb';

        return view('biodata', compact('nama', 'umur', 'alamat'));
    }
}
