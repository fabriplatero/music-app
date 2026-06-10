<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PlaylistController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user      = Auth::user();
        $playlists = $user->playlists()->withCount('songs')->latest()->get();
        return view('playlists.index', compact('playlists'));
    }

    public function create()
    {
        return view('playlists.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'cover'       => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('playlist-covers', 'public');
        }
        unset($data['cover']);

        $playlist = Auth::user()->playlists()->create($data);

        return redirect()->route('playlists.show', $playlist)->with('success', 'Playlist created.');
    }

    public function show(Playlist $playlist)
    {
        $playlist->load('songs.user', 'user');
        $availableSongs = (Auth::check() && Auth::id() === $playlist->user_id)
            ? Song::whereNotIn('id', $playlist->songs->pluck('id'))->with('user')->latest()->get()
            : collect();
        return view('playlists.show', compact('playlist', 'availableSongs'));
    }

    public function edit(Playlist $playlist)
    {
        Gate::authorize('update', $playlist);
        return view('playlists.edit', compact('playlist'));
    }

    public function update(Request $request, Playlist $playlist)
    {
        Gate::authorize('update', $playlist);

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'cover'       => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('cover')) {
            if ($playlist->cover_path) {
                Storage::disk('public')->delete($playlist->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('playlist-covers', 'public');
        }
        unset($data['cover']);

        $playlist->update($data);

        return redirect()->route('playlists.show', $playlist)->with('success', 'Playlist updated.');
    }

    public function destroy(Playlist $playlist)
    {
        Gate::authorize('delete', $playlist);

        if ($playlist->cover_path) {
            Storage::disk('public')->delete($playlist->cover_path);
        }
        $playlist->delete();

        return redirect()->route('playlists.index')->with('success', 'Playlist deleted.');
    }

    public function addSong(Request $request, Playlist $playlist)
    {
        Gate::authorize('update', $playlist);

        $data = $request->validate([
            'song_id' => ['required', 'exists:songs,id'],
        ]);

        $position = $playlist->songs()->count();
        $playlist->songs()->syncWithoutDetaching([
            $data['song_id'] => ['position' => $position],
        ]);

        return back()->with('success', 'Song added to playlist.');
    }

    public function removeSong(Request $request, Playlist $playlist, Song $song)
    {
        Gate::authorize('update', $playlist);
        $playlist->songs()->detach($song->id);
        return back()->with('success', 'Song removed from playlist.');
    }
}
