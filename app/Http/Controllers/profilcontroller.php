<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\View\View;


class profilcontroller extends Controller
{
    function show() {
        return view ('profil');
    }
}
