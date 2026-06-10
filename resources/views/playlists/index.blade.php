@extends('layouts.app')
@section('title', 'My Playlists – SoundWave')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">My Playlists</h1>
        <a href="{{ route('playlists.create') }}" class="bg-sky-500 hover:bg-sky-600 px-4 py-2 rounded-full text-sm font-medium transition">+ New Playlist</a>
    </div>

    @if($playlists->isEmpty())
        <p class="text-gray-500">No playlists yet.</p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach($playlists as $playlist)
                <a href="{{ route('playlists.show', $playlist) }}" class="bg-gray-900 rounded-xl overflow-hidden group hover:bg-gray-800 transition">
                    <img src="{{ $playlist->cover_url }}" alt="{{ $playlist->title }}"
                         class="w-full aspect-square object-cover">
                    <div class="p-3">
                        <p class="font-semibold text-sm truncate">{{ $playlist->title }}</p>
                        <p class="text-xs text-gray-400">{{ $playlist->songs_count }} songs</p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
