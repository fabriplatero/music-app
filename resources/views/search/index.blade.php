@extends('layouts.app')
@section('title', 'Search: ' . $query . ' – SoundWave')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-8">
        Results for <span class="text-sky-400">"{{ $query }}"</span>
    </h1>

    {{-- ── Artists ─────────────────────────────────────────────────── --}}
    @if($artists->isNotEmpty())
        <section class="mb-10">
            <h2 class="text-lg font-semibold mb-4">Artists</h2>
            <div class="space-y-1">
                @foreach($artists as $artist)
                    @include('partials.user-row', ['person' => $artist])
                @endforeach
            </div>
        </section>
    @endif

    {{-- ── Songs ───────────────────────────────────────────────────── --}}
    @if($songs->isNotEmpty())
        <section>
            <h2 class="text-lg font-semibold mb-4">Songs</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($songs as $song)
                    @include('partials.song-card', ['song' => $song])
                @endforeach
            </div>
        </section>
    @endif

    @if($artists->isEmpty() && $songs->isEmpty())
        <p class="text-gray-500">No results found.</p>
    @endif
</div>
@endsection
