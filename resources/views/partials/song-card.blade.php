<div class="bg-gray-900 rounded-xl overflow-hidden group">
    <div class="relative">
        <img src="{{ $song->artwork_url }}" alt="{{ $song->title }}"
             class="w-full aspect-square object-cover">

        <button
            data-play-song
            data-mp3="{{ $song->mp3_url }}"
            data-title="{{ $song->title }}"
            data-artist="{{ $song->user->name }}"
            data-artwork="{{ $song->artwork_url }}"
            data-play-url="{{ route('songs.play', $song) }}"
            class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition"
        >
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-12 h-12 text-white drop-shadow">
                <path d="M8 5.14v14l11-7-11-7z"/>
            </svg>
        </button>
    </div>

    <div class="p-3">
        <a href="{{ route('songs.show', $song) }}" class="block font-semibold text-sm truncate hover:text-sky-400">{{ $song->title }}</a>
        <a href="{{ route('profile.show', $song->user->username) }}" class="text-xs text-gray-400 hover:text-white truncate">{{ $song->user->name }}</a>
        <p class="text-xs text-gray-500 mt-1">{{ number_format($song->play_count) }} plays</p>
    </div>
</div>
