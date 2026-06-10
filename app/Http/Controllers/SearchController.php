<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query   = $request->validate(['q' => ['required', 'string', 'max:100']])['q'];
        $artists = User::where('name', 'like', '%' . $query . '%')
            ->orWhere('username', 'like', '%' . $query . '%')
            ->limit(20)
            ->get();

        $songs = Song::with('user')
            ->where('title', 'like', '%' . $query . '%')
            ->latest()
            ->limit(20)
            ->get();

        return view('search.index', compact('artists', 'songs', 'query'));
    }
}
