<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class SongController extends Controller
{
    public function create()
    {
        return view('songs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'mp3'         => ['required', 'file', 'mimes:mp3,mpeg,audio/mpeg', 'max:51200'],
            'artwork'     => ['nullable', 'image', 'max:4096'],
        ]);

        $mp3Path     = $request->file('mp3')->store('songs', 'public');
        $artworkPath = $request->hasFile('artwork')
            ? $request->file('artwork')->store('artworks', 'public')
            : null;

        $song = Auth::user()->songs()->create([
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'mp3_path'     => $mp3Path,
            'artwork_path' => $artworkPath,
        ]);

        return redirect()->route('songs.show', $song)->with('success', 'Song uploaded!');
    }

    public function show(Song $song)
    {
        $song->load('user');
        $comments = $song->comments()
            ->whereNull('parent_id')
            ->with(['user', 'likes', 'replies.user', 'replies.likes'])
            ->latest()
            ->get();

        $userPlaylists = Auth::check()
            ? Auth::user()->playlists()->orderBy('title')->get()
            : collect();

        return view('songs.show', compact('song', 'comments', 'userPlaylists'));
    }

    public function edit(Song $song)
    {
        Gate::authorize('update', $song);
        return view('songs.edit', compact('song'));
    }

    public function update(Request $request, Song $song)
    {
        Gate::authorize('update', $song);

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'artwork'     => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('artwork')) {
            if ($song->artwork_path) {
                Storage::disk('public')->delete($song->artwork_path);
            }
            $data['artwork_path'] = $request->file('artwork')->store('artworks', 'public');
            unset($data['artwork']);
        }

        $song->update($data);

        return redirect()->route('songs.show', $song)->with('success', 'Song updated.');
    }

    public function destroy(Song $song)
    {
        Gate::authorize('delete', $song);

        Storage::disk('public')->delete($song->mp3_path);
        if ($song->artwork_path) {
            Storage::disk('public')->delete($song->artwork_path);
        }
        $song->delete();

        return redirect()->route('home')->with('success', 'Song deleted.');
    }

    public function play(Song $song)
    {
        $song->incrementPlayCount();
        return response()->json(['play_count' => $song->play_count]);
    }
}
