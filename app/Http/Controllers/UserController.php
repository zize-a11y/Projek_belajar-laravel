<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
class UserController extends Controller
{
    
    public function create()
    {
        return view('formulir');
    }


    public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email',
    ]);

    return view('hasil', ['data' => $validated]);
}

}
