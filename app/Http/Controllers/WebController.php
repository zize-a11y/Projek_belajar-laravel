<?php

namespace App\Http\Controllers;

use App\Models\Article;

class WebController extends Controller
{
    public function index()
    {
        $artikel = Article::with('tags')->get();
        return view('article.index', compact('artikel'));

    }
}
