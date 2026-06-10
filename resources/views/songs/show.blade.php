@extends('layouts.app')
@section('title', $song->title . ' – SoundWave')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

    {{-- ── Song header ──────────────────────────────────────────── --}}
    <div class="flex gap-6 mb-8">
        <img src="{{ $song->artwork_url }}" alt="{{ $song->title }}"
             class="w-48 h-48 rounded-xl object-cover shrink-0">

        <div class="flex-1 min-w-0">
            <h1 class="text-3xl font-bold">{{ $song->title }}</h1>
            <a href="{{ route('profile.show', $song->user->username) }}"
               class="text-sky-400 hover:underline text-lg">{{ $song->user->name }}</a>

            <p class="text-gray-400 text-sm mt-1">{{ number_format($song->play_count) }} plays</p>

            @if($song->description)
                <p class="text-gray-300 text-sm mt-3">{{ $song->description }}</p>
            @endif

            <div class="flex items-center gap-3 mt-4">
                {{-- Play button --}}
                <button
                    data-play-song
                    data-mp3="{{ $song->mp3_url }}"
                    data-title="{{ $song->title }}"
                    data-artist="{{ $song->user->name }}"
                    data-artwork="{{ $song->artwork_url }}"
                    data-play-url="{{ route('songs.play', $song) }}"
                    class="bg-sky-500 hover:bg-sky-600 text-white px-5 py-2 rounded-full font-semibold flex items-center gap-2 transition"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                        <path d="M8 5.14v14l11-7-11-7z"/>
                    </svg>
                    Play
                </button>

                {{-- Like button --}}
                @auth
                    @if($song->isLikedBy(auth()->user()))
                        <form action="{{ route('likes.destroy', $song) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="flex items-center gap-1 text-sky-400 hover:text-white text-sm transition">
                                ♥ {{ $song->likes()->count() }}
                            </button>
                        </form>
                    @else
                        <form action="{{ route('likes.store', $song) }}" method="POST">
                            @csrf
                            <button class="flex items-center gap-1 text-gray-400 hover:text-sky-400 text-sm transition">
                                ♡ {{ $song->likes()->count() }}
                            </button>
                        </form>
                    @endif
                @else
                    <span class="text-gray-400 text-sm">♡ {{ $song->likes()->count() }}</span>
                @endauth

                {{-- Add to playlist --}}
                @auth
                    @if($userPlaylists->count())
                        <div class="relative">
                            <button id="btn-add-playlist"
                                    class="flex items-center gap-1 text-gray-400 hover:text-white text-sm transition">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6z"/></svg>
                                Playlist
                            </button>
                            <div id="playlist-dropdown"
                                 class="hidden absolute left-0 top-full mt-1 z-50 bg-gray-800 border border-gray-700 rounded-xl shadow-xl min-w-[190px] overflow-hidden">
                                <p class="px-4 pt-3 pb-1 text-xs text-gray-500 uppercase tracking-wide">Add to…</p>
                                @foreach($userPlaylists as $pl)
                                    <form action="{{ route('playlists.songs.add', $pl) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="song_id" value="{{ $song->id }}">
                                        <button type="submit"
                                                class="w-full text-left px-4 py-2 text-sm hover:bg-gray-700 transition truncate">
                                            {{ $pl->title }}
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ route('playlists.create') }}" class="text-sm text-gray-400 hover:text-white transition">+ New playlist</a>
                    @endif
                @endauth

                {{-- Owner actions --}}
                @auth
                    @if(auth()->id() === $song->user_id)
                        <a href="{{ route('songs.edit', $song) }}" class="text-sm text-gray-400 hover:text-white">Edit</a>
                        <form action="{{ route('songs.destroy', $song) }}" method="POST"
                              onsubmit="return confirm('Delete this song?')">
                            @csrf @method('DELETE')
                            <button class="text-sm text-red-400 hover:text-red-300">Delete</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    {{-- ── Comments ──────────────────────────────────────────────── --}}
    <section>
        <h2 class="text-xl font-bold mb-4">Comments ({{ $song->comments()->count() }})</h2>

        @auth
            <form action="{{ route('comments.store', $song) }}" method="POST" class="flex gap-3 mb-6">
                @csrf
                <img src="{{ auth()->user()->avatar_url }}" class="w-9 h-9 rounded-full object-cover shrink-0" alt="">
                <div class="flex-1 flex gap-2">
                    <input type="text" name="body" placeholder="Write a comment…" maxlength="500"
                           class="flex-1 bg-gray-800 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 @error('body') ring-2 ring-red-500 @enderror">
                    <button class="bg-sky-500 hover:bg-sky-600 px-4 py-2 rounded-full text-sm font-medium transition">Post</button>
                </div>
            </form>
        @endauth

        <div class="space-y-5">
            @foreach($comments as $comment)
                {{-- ── Top-level comment ── --}}
                <div class="flex gap-3">
                    <a href="{{ route('profile.show', $comment->user->username) }}" class="shrink-0">
                        <img src="{{ $comment->user->avatar_url }}" class="w-9 h-9 rounded-full object-cover" alt="">
                    </a>
                    <div class="flex-1 min-w-0">
                        <div class="bg-gray-900 rounded-xl px-4 py-3">
                            <div class="flex items-baseline gap-2 mb-1">
                                <a href="{{ route('profile.show', $comment->user->username) }}" class="text-sm font-semibold hover:text-sky-400">{{ $comment->user->name }}</a>
                                <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-gray-300">{{ $comment->body }}</p>
                        </div>

                        {{-- Action bar --}}
                        <div class="flex items-center gap-4 mt-1 px-1">
                            {{-- Like --}}
                            @auth
                                <button class="comment-like-btn flex items-center gap-1 text-xs transition {{ $comment->isLikedBy(auth()->user()) ? 'text-sky-400 hover:text-gray-400' : 'text-gray-500 hover:text-sky-400' }}"
                                    data-liked="{{ $comment->isLikedBy(auth()->user()) ? '1' : '0' }}"
                                    data-like-url="{{ route('comment.likes.store', $comment) }}"
                                    data-unlike-url="{{ route('comment.likes.destroy', $comment) }}"
                                    data-csrf="{{ csrf_token() }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4 {{ $comment->isLikedBy(auth()->user()) ? '' : 'hidden' }}"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 {{ $comment->isLikedBy(auth()->user()) ? 'hidden' : '' }}"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                                    <span class="like-count">{{ $comment->likes->count() }}</span>
                                </button>

                                {{-- Reply --}}
                                <button data-reply-toggle="reply-form-{{ $comment->id }}"
                                    class="text-xs text-gray-500 hover:text-white transition">Reply</button>

                                {{-- Delete (own comment only) --}}
                                @if(auth()->id() === $comment->user_id)
                                    <form action="{{ route('comments.destroy', $comment) }}" method="POST"
                                          onsubmit="return confirm('Delete this comment?')">
                                        @csrf @method('DELETE')
                                        <button class="flex items-center gap-1 text-gray-600 hover:text-red-400 transition" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 013.878.512.75.75 0 11-.256 1.478l-.209-.035-1.005 13.07a3 3 0 01-2.991 2.77H8.084a3 3 0 01-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 01-.256-1.478A48.567 48.567 0 017.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 013.369 0c1.603.051 2.815 1.387 2.815 2.951zm-6.136-1.452a51.196 51.196 0 013.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 00-6 0v-.113c0-.794.609-1.428 1.364-1.452zm-.355 5.945a.75.75 0 10-1.5.058l.347 9a.75.75 0 101.499-.058l-.346-9zm5.48.058a.75.75 0 10-1.498-.058l-.347 9a.75.75 0 001.5.058l.345-9z" clip-rule="evenodd"/></svg>
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="flex items-center gap-1 text-xs text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                                    {{ $comment->likes->count() }}
                                </span>
                            @endauth
                        </div>

                        {{-- Inline reply form (hidden) --}}
                        @auth
                            <form id="reply-form-{{ $comment->id }}"
                                  action="{{ route('comments.store', $song) }}" method="POST"
                                  class="ajax-reply-form hidden flex gap-2 mt-2 ml-1">
                                @csrf
                                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                <input type="text" name="body" placeholder="Write a reply…" maxlength="500"
                                       class="flex-1 bg-gray-800 rounded-full px-4 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
                                <button class="bg-sky-500 hover:bg-sky-600 px-3 py-1.5 rounded-full text-xs font-medium transition">Reply</button>
                            </form>
                        @endauth

                        {{-- Replies --}}
                        <div id="replies-{{ $comment->id }}" class="mt-3 space-y-3 border-l-2 border-gray-800 pl-4 ml-1 {{ $comment->replies->isEmpty() ? 'hidden' : '' }}">
                                @foreach($comment->replies as $reply)
                                    <div class="flex gap-2">
                                        <a href="{{ route('profile.show', $reply->user->username) }}" class="shrink-0">
                                            <img src="{{ $reply->user->avatar_url }}" class="w-7 h-7 rounded-full object-cover" alt="">
                                        </a>
                                        <div class="flex-1 min-w-0">
                                            <div class="bg-gray-800 rounded-xl px-3 py-2">
                                                <div class="flex items-baseline gap-2 mb-0.5">
                                                    <a href="{{ route('profile.show', $reply->user->username) }}" class="text-xs font-semibold hover:text-sky-400">{{ $reply->user->name }}</a>
                                                    <span class="text-xs text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="text-xs text-gray-300">{{ $reply->body }}</p>
                                            </div>
                                            {{-- Reply action bar --}}
                                            <div class="flex items-center gap-4 mt-1 px-1">
                                                @auth
                                                    <button class="comment-like-btn flex items-center gap-1 text-xs transition {{ $reply->isLikedBy(auth()->user()) ? 'text-sky-400 hover:text-gray-400' : 'text-gray-500 hover:text-sky-400' }}"
                                                        data-liked="{{ $reply->isLikedBy(auth()->user()) ? '1' : '0' }}"
                                                        data-like-url="{{ route('comment.likes.store', $reply) }}"
                                                        data-unlike-url="{{ route('comment.likes.destroy', $reply) }}"
                                                        data-csrf="{{ csrf_token() }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 {{ $reply->isLikedBy(auth()->user()) ? '' : 'hidden' }}"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5 {{ $reply->isLikedBy(auth()->user()) ? 'hidden' : '' }}"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                                                        <span class="like-count">{{ $reply->likes->count() }}</span>
                                                    </button>
                                                    @if(auth()->id() === $reply->user_id)
                                                        <form action="{{ route('comments.destroy', $reply) }}" method="POST"
                                                              onsubmit="return confirm('Delete this reply?')">
                                                            @csrf @method('DELETE')
                                                            <button class="flex items-center gap-1 text-gray-600 hover:text-red-400 transition" title="Delete">
                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5"><path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 013.878.512.75.75 0 11-.256 1.478l-.209-.035-1.005 13.07a3 3 0 01-2.991 2.77H8.084a3 3 0 01-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 01-.256-1.478A48.567 48.567 0 017.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 013.369 0c1.603.051 2.815 1.387 2.815 2.951zm-6.136-1.452a51.196 51.196 0 013.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 00-6 0v-.113c0-.794.609-1.428 1.364-1.452zm-.355 5.945a.75.75 0 10-1.5.058l.347 9a.75.75 0 101.499-.058l-.346-9zm5.48.058a.75.75 0 10-1.498-.058l-.347 9a.75.75 0 001.5.058l.345-9z" clip-rule="evenodd"/></svg>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @else
                                                    <span class="flex items-center gap-1 text-xs text-gray-600">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                                                        {{ $reply->likes->count() }}
                                                    </span>
                                                @endauth
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>

<script>
function esc(s) { const d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

// Add-to-playlist dropdown toggle
const btnAddPlaylist = document.getElementById('btn-add-playlist');
const playlistDropdown = document.getElementById('playlist-dropdown');
if (btnAddPlaylist && playlistDropdown) {
    btnAddPlaylist.addEventListener('click', (e) => {
        e.stopPropagation();
        playlistDropdown.classList.toggle('hidden');
    });
    document.addEventListener('click', () => playlistDropdown.classList.add('hidden'));
    playlistDropdown.addEventListener('click', (e) => e.stopPropagation());
}

// Reply toggle
document.querySelectorAll('[data-reply-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
        const form = document.getElementById(btn.dataset.replyToggle);
        form.classList.toggle('hidden');
        if (!form.classList.contains('hidden')) form.querySelector('input[name="body"]').focus();
    });
});

// Comment & reply like — AJAX
document.querySelectorAll('.comment-like-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
        const liked  = btn.dataset.liked === '1';
        const url    = liked ? btn.dataset.unlikeUrl : btn.dataset.likeUrl;
        const method = liked ? 'DELETE' : 'POST';
        try {
            const res  = await fetch(url, {
                method,
                headers: { 'X-CSRF-TOKEN': btn.dataset.csrf, 'Accept': 'application/json' },
            });
            if (!res.ok) return;
            const data = await res.json();
            btn.dataset.liked = data.liked ? '1' : '0';
            btn.querySelector('.like-count').textContent = data.count;
            const [filled, outline] = btn.querySelectorAll('svg');
            if (data.liked) {
                filled.classList.remove('hidden');
                outline.classList.add('hidden');
                btn.classList.remove('text-gray-500', 'hover:text-sky-400');
                btn.classList.add('text-sky-400', 'hover:text-gray-400');
            } else {
                filled.classList.add('hidden');
                outline.classList.remove('hidden');
                btn.classList.remove('text-sky-400', 'hover:text-gray-400');
                btn.classList.add('text-gray-500', 'hover:text-sky-400');
            }
        } catch (e) { console.error(e); }
    });
});

// Reply form — AJAX submit
document.querySelectorAll('.ajax-reply-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const input     = form.querySelector('input[name="body"]');
        if (!input.value.trim()) return;
        const submitBtn = form.querySelector('button');
        if (submitBtn) submitBtn.disabled = true;
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form),
            });
            if (!res.ok) { if (submitBtn) submitBtn.disabled = false; return; }
            const data = await res.json();
            const commentId  = form.id.replace('reply-form-', '');
            const repliesBox = document.getElementById('replies-' + commentId);
            if (repliesBox) {
                repliesBox.classList.remove('hidden');
                repliesBox.insertAdjacentHTML('beforeend', `
                    <div class="flex gap-2">
                        <a href="${esc(data.user.url)}" class="shrink-0">
                            <img src="${esc(data.user.avatar_url)}" class="w-7 h-7 rounded-full object-cover" alt="">
                        </a>
                        <div class="flex-1 min-w-0">
                            <div class="bg-gray-800 rounded-xl px-3 py-2">
                                <div class="flex items-baseline gap-2 mb-0.5">
                                    <a href="${esc(data.user.url)}" class="text-xs font-semibold hover:text-sky-400">${esc(data.user.name)}</a>
                                    <span class="text-xs text-gray-500">${esc(data.created_at)}</span>
                                </div>
                                <p class="text-xs text-gray-300">${esc(data.body)}</p>
                            </div>
                            <div class="flex items-center gap-4 mt-1 px-1">
                                <span class="flex items-center gap-1 text-xs text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                                    0
                                </span>
                            </div>
                        </div>
                    </div>`);
            }
            input.value = '';
            form.classList.add('hidden');
        } catch (err) { console.error(err); }
        if (submitBtn) submitBtn.disabled = false;
    });
});
</script>
@endsection
