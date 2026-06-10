@extends('layouts.app')
@section('title', $playlist->title . ' – SoundWave')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

    {{-- ── Header ──────────────────────────────────────────────────── --}}
    <div class="flex gap-6 mb-8">
        <img src="{{ $playlist->cover_url }}" class="w-40 h-40 rounded-xl object-cover shrink-0" alt="{{ $playlist->title }}">
        <div>
            <p class="text-xs text-gray-500 uppercase tracking-wide">Playlist</p>
            <h1 class="text-3xl font-bold">{{ $playlist->title }}</h1>
            <a href="{{ route('profile.show', $playlist->user->username) }}" class="text-sky-400 hover:underline text-sm">{{ $playlist->user->name }}</a>
            @if($playlist->description)
                <p class="text-gray-400 text-sm mt-2">{{ $playlist->description }}</p>
            @endif
            <p class="text-xs text-gray-500 mt-1">{{ $playlist->songs->count() }} songs</p>

            @auth
                @if(auth()->id() === $playlist->user_id)
                    <div class="flex gap-3 mt-3">
                        <a href="{{ route('playlists.edit', $playlist) }}" class="text-sm text-gray-400 hover:text-white">Edit</a>
                        <form action="{{ route('playlists.destroy', $playlist) }}" method="POST"
                              onsubmit="return confirm('Delete this playlist?')">
                            @csrf @method('DELETE')
                            <button class="text-sm text-red-400 hover:text-red-300">Delete</button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>
    </div>

    {{-- ── Song list ───────────────────────────────────────────────── --}}
    <div class="space-y-2" id="playlist-songs">
        @forelse($playlist->songs as $i => $song)
            <div class="flex items-center gap-4 bg-gray-900 hover:bg-gray-800 rounded-xl px-4 py-3 group transition">
                <span class="text-gray-600 text-sm w-5 text-right">{{ $i + 1 }}</span>
                <img src="{{ $song->artwork_url }}" class="w-10 h-10 rounded object-cover" alt="">
                <div class="flex-1 min-w-0">
                    <a href="{{ route('songs.show', $song) }}" class="text-sm font-semibold truncate block hover:text-sky-400">{{ $song->title }}</a>
                    <a href="{{ route('profile.show', $song->user->username) }}" class="text-xs text-gray-400 hover:text-white">{{ $song->user->name }}</a>
                </div>
                <button
                    data-play-song
                    data-mp3="{{ $song->mp3_url }}"
                    data-title="{{ $song->title }}"
                    data-artist="{{ $song->user->name }}"
                    data-artwork="{{ $song->artwork_url }}"
                    data-play-url="{{ route('songs.play', $song) }}"
                    class="opacity-0 group-hover:opacity-100 bg-sky-500 hover:bg-sky-600 rounded-full p-2 transition"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
                        <path d="M8 5.14v14l11-7-11-7z"/>
                    </svg>
                </button>
                @auth
                    @if(auth()->id() === $playlist->user_id)
                        <form action="{{ route('playlists.songs.remove', [$playlist, $song]) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="text-gray-600 hover:text-red-400 text-xs">✕</button>
                        </form>
                    @endif
                @endauth
            </div>
        @empty
            <p class="text-gray-500">No songs in this playlist yet.</p>
        @endforelse
    </div>

    {{-- ── Add songs (owner only) ─────────────────────────────────── --}}
    @auth
        @if(auth()->id() === $playlist->user_id && $availableSongs->count())
            <div class="mt-10">
                <h2 class="text-lg font-semibold mb-3">Add songs</h2>
                <input id="song-search" type="text" placeholder="Search by title or artist…"
                       class="w-full bg-gray-800 rounded-full px-4 py-2 text-sm mb-4 focus:outline-none focus:ring-2 focus:ring-sky-500">
                <div id="songs-to-add" class="space-y-2">
                    @foreach($availableSongs as $s)
                        <div class="song-add-row flex items-center gap-3 bg-gray-900 hover:bg-gray-800 rounded-xl px-4 py-2 transition"
                             data-search="{{ strtolower($s->title . ' ' . $s->user->name) }}">
                            <img src="{{ $s->artwork_url }}" class="w-9 h-9 rounded object-cover shrink-0" alt="">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold truncate">{{ $s->title }}</p>
                                <p class="text-xs text-gray-400 truncate">{{ $s->user->name }}</p>
                            </div>
                            <form action="{{ route('playlists.songs.add', $playlist) }}" method="POST">
                                @csrf
                                <input type="hidden" name="song_id" value="{{ $s->id }}">
                                <button type="submit"
                                        class="text-xs bg-sky-500 hover:bg-sky-600 px-3 py-1.5 rounded-full font-medium transition whitespace-nowrap">
                                    + Add
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
            <script>
            document.getElementById('song-search').addEventListener('input', function() {
                const q = this.value.toLowerCase();
                document.querySelectorAll('.song-add-row').forEach(row => {
                    row.classList.toggle('hidden', q !== '' && !row.dataset.search.includes(q));
                });
            });
            </script>
        @elseif(auth()->id() === $playlist->user_id)
            <p class="mt-8 text-sm text-gray-500">All your songs are already in this playlist.</p>
        @endif
    @endauth
</div>
@endsection
