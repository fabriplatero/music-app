@extends('layouts.app')
@section('title', 'SoundWave – Discover Music')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold mb-6">Recent Uploads</h2>

    @if($songs->isEmpty())
        <p class="text-gray-500">No songs yet. <a href="{{ route('songs.create') }}" class="text-sky-400 hover:underline">Upload the first one!</a></p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($songs as $song)
                @include('partials.song-card', ['song' => $song])
            @endforeach
        </div>

        <div class="mt-8">{{ $songs->links() }}</div>
    @endif
</div>
@endsection
