<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function store(Song $song)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->likedSongs()->syncWithoutDetaching([$song->id]);

        return back();
    }

    public function destroy(Song $song)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->likedSongs()->detach($song->id);

        return back();
    }
}
