<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MalasngodingController extends Controller
{
    public function input()
    {
        return view('input');
    }

    public function proses(Request $request)
{
    $messages = [
        'required' => ':attribute wajib diisi woy!!!',
        'min' => ':attribute harus diisi minimal :min karakter woy!!!',
        'max' => ':attribute harus diisi maksimal :max karakter woy!!!',
        'numeric' => ':attribute harus berupa angka woy!!!'
    ];

    $validated = $request->validate([
        'nama' => 'required|min:5|max:20',
        'pekerjaan' => 'required',
        'usia' => 'required|numeric'
    ], $messages);

    return view('proses', ['data' => $validated]);
}

}
