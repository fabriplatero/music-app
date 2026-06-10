<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-950 text-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SoundWave')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex flex-col">

{{-- ── Navbar ──────────────────────────────────────────────────────── --}}
<nav class="bg-gray-900 border-b border-gray-800 px-6 py-3 flex items-center gap-6 shrink-0">
    <a href="{{ route('home') }}" class="text-xl font-bold text-sky-500 tracking-tight">SoundWave</a>

    <form action="{{ route('search') }}" method="GET" class="flex-1 max-w-md">
        <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="Search songs or artists…"
            class="w-full bg-gray-800 rounded-full px-4 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500"
        >
    </form>

    <div class="ml-auto flex items-center gap-4 text-sm">
        @auth
            <a href="{{ route('songs.create') }}" class="bg-sky-500 hover:bg-sky-600 text-white px-4 py-1.5 rounded-full font-medium transition">Upload</a>
            <a href="{{ route('playlists.index') }}" class="text-gray-300 hover:text-white">Playlists</a>
            <a href="{{ route('profile.show', auth()->user()->username) }}" class="flex items-center gap-2">
                <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-full object-cover" alt="avatar">
                <span class="text-gray-300 hover:text-white">{{ auth()->user()->username }}</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="text-gray-400 hover:text-white">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="text-gray-300 hover:text-white">Login</a>
            <a href="{{ route('register') }}" class="bg-sky-500 hover:bg-sky-600 text-white px-4 py-1.5 rounded-full font-medium transition">Sign Up</a>
        @endauth
    </div>
</nav>

{{-- ── Flash messages ──────────────────────────────────────────────── --}}
@if(session('success'))
    <div class="bg-green-700 text-white text-sm text-center py-2 px-4">{{ session('success') }}</div>
@endif

{{-- ── Main content ─────────────────────────────────────────────────── --}}
<main class="flex-1 overflow-y-auto">
    @yield('content')
</main>

{{-- ── Persistent audio player ─────────────────────────────────────── --}}
<div id="player" class="hidden bg-gray-900 border-t border-gray-800 px-4 py-3 items-center gap-4 shrink-0">

    {{-- Artwork + info --}}
    <div class="flex items-center gap-3 w-56 shrink-0 min-w-0">
        <img id="player-artwork" src="" class="w-12 h-12 rounded object-cover shrink-0" alt="">
        <div class="min-w-0">
            <p id="player-title" class="text-sm font-semibold truncate"></p>
            <p id="player-artist" class="text-xs text-gray-400 truncate"></p>
        </div>
    </div>

    {{-- Controls + waveform --}}
    <div class="flex-1 flex flex-col gap-1 min-w-0">
        <div class="flex items-center justify-center gap-5">
            {{-- Previous --}}
            <button id="btn-prev" title="Previous" class="text-gray-400 hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                    <path d="M6 6h2v12H6zm3.5 6 8.5 6V6z"/>
                </svg>
            </button>

            {{-- Play / Pause --}}
            <button id="btn-play-pause" title="Play/Pause"
                class="bg-sky-500 hover:bg-sky-600 text-white rounded-full w-10 h-10 flex items-center justify-center transition">
                <svg id="icon-play" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                    <path d="M8 5.14v14l11-7-11-7z"/>
                </svg>
                <svg id="icon-pause" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 hidden">
                    <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                </svg>
            </button>

            {{-- Next --}}
            <button id="btn-next" title="Next" class="text-gray-400 hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                    <path d="M6 18l8.5-6L6 6v12zm8.5-6v6H17V6h-2.5v6z"/>
                </svg>
            </button>
        </div>

        <div id="waveform"></div>
    </div>
</div>

<audio id="audio-el"></audio>

<script src="https://unpkg.com/wavesurfer.js@7/dist/wavesurfer.min.js"></script>
<script>
(function () {
    const player      = document.getElementById('player');
    const audioEl     = document.getElementById('audio-el');
    const titleEl     = document.getElementById('player-title');
    const artistEl    = document.getElementById('player-artist');
    const artworkEl   = document.getElementById('player-artwork');
    const btnPlayPause = document.getElementById('btn-play-pause');
    const iconPlay    = document.getElementById('icon-play');
    const iconPause   = document.getElementById('icon-pause');
    const btnPrev     = document.getElementById('btn-prev');
    const btnNext     = document.getElementById('btn-next');

    let ws       = null;
    let queue    = [];   // array of song data objects gathered from the page
    let queueIdx = -1;

    // ── Build / refresh queue from all [data-play-song] buttons on the page ──
    function buildQueue() {
        queue = Array.from(document.querySelectorAll('[data-play-song]')).map(btn => ({
            mp3:      btn.dataset.mp3,
            title:    btn.dataset.title,
            artist:   btn.dataset.artist,
            artwork:  btn.dataset.artwork,
            playUrl:  btn.dataset.playUrl,
        }));
    }

    function setPlayingIcons(playing) {
        iconPlay.classList.toggle('hidden', playing);
        iconPause.classList.toggle('hidden', !playing);
    }

    function initWaveSurfer(mp3Url) {
        if (ws) ws.destroy();
        ws = WaveSurfer.create({
            container:     '#waveform',
            waveColor:     '#6b7280',
            progressColor: '#0ea5e9',
            height:        36,
            media:         audioEl,
        });
        ws.load(mp3Url);
        ws.on('play',  () => setPlayingIcons(true));
        ws.on('pause', () => setPlayingIcons(false));
        ws.on('finish', () => goNext());
    }

    function loadTrack(idx, autoplay) {
        if (idx < 0 || idx >= queue.length) return;
        queueIdx = idx;
        const track = queue[idx];

        player.classList.remove('hidden');
        player.classList.add('flex');

        titleEl.textContent  = track.title;
        artistEl.textContent = track.artist;
        artworkEl.src        = track.artwork;

        initWaveSurfer(track.mp3);

        if (autoplay) {
            // WaveSurfer needs a moment to decode before playing
            ws.once('ready', () => ws.play());
        }

        if (track.playUrl) {
            fetch(track.playUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                }
            });
        }
    }

    function goNext() {
        if (queue.length === 0) return;
        loadTrack((queueIdx + 1) % queue.length, true);
    }

    function goPrev() {
        if (queue.length === 0) return;
        // If more than 3 s in, restart current track; otherwise go back
        if (audioEl.currentTime > 3) {
            ws && ws.seekTo(0);
        } else {
            loadTrack((queueIdx - 1 + queue.length) % queue.length, true);
        }
    }

    // ── Button events ────────────────────────────────────────────────
    btnPlayPause.addEventListener('click', () => {
        if (!ws) return;
        ws.playPause();
    });

    btnPrev.addEventListener('click', goPrev);
    btnNext.addEventListener('click', goNext);

    // ── Song card / play button clicks ───────────────────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-play-song]');
        if (!btn) return;
        e.preventDefault();

        buildQueue();

        const clickedMp3 = btn.dataset.mp3;
        const idx = queue.findIndex(t => t.mp3 === clickedMp3);
        loadTrack(idx !== -1 ? idx : 0, true);
    });

    // Build initial queue on load
    buildQueue();
})();
</script>
</body>
</html>
