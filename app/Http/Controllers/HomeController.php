<?php

namespace App\Http\Controllers;

use App\Models\Song;

class HomeController extends Controller
{
    public function index()
    {
        $songs = Song::with('user')
            ->latest()
            ->paginate(12);

        return view('home.index', compact('songs'));
    }
}
