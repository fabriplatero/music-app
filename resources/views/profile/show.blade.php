@extends('layouts.app')
@section('title', $user->name . ' – SoundWave')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">

    {{-- ── Profile header ─────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row gap-6 mb-8 items-start">
        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
             class="w-28 h-28 rounded-full object-cover shrink-0 border-4 border-gray-800">

        <div class="flex-1">
            <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
            <p class="text-gray-400 text-sm">{{ '@' . $user->username }}</p>

            @if($user->bio)
                <p class="text-gray-300 text-sm mt-2 max-w-lg">{{ $user->bio }}</p>
            @endif

            <div class="flex gap-6 mt-3 text-sm text-gray-400">
                <a href="{{ route('profile.followers', $user->username) }}" class="hover:text-white">
                    <span class="font-semibold text-white">{{ $user->followers()->count() }}</span> Followers
                </a>
                <a href="{{ route('profile.following', $user->username) }}" class="hover:text-white">
                    <span class="font-semibold text-white">{{ $user->following()->count() }}</span> Following
                </a>
                <span><span class="font-semibold text-white">{{ $user->songs()->count() }}</span> Songs</span>
            </div>

            <div class="mt-4 flex gap-3">
                @auth
                    @if(auth()->id() !== $user->id)
                        @if(auth()->user()->isFollowing($user))
                            <form action="{{ route('follows.destroy', $user) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="bg-gray-700 hover:bg-gray-600 px-5 py-1.5 rounded-full text-sm font-medium transition">Following</button>
                            </form>
                        @else
                            <form action="{{ route('follows.store', $user) }}" method="POST">
                                @csrf
                                <button class="bg-sky-500 hover:bg-sky-600 px-5 py-1.5 rounded-full text-sm font-medium transition">Follow</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('profile.edit') }}" class="bg-gray-700 hover:bg-gray-600 px-5 py-1.5 rounded-full text-sm font-medium transition">Edit Profile</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    {{-- ── Songs grid ──────────────────────────────────────────────── --}}
    <h2 class="text-xl font-bold mb-4">Songs</h2>
    @if($songs->isEmpty())
        <p class="text-gray-500">No songs uploaded yet.</p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($songs as $song)
                @include('partials.song-card', ['song' => $song])
            @endforeach
        </div>
        <div class="mt-6">{{ $songs->links() }}</div>
    @endif
</div>
@endsection
