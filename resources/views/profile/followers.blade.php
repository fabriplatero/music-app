@extends('layouts.app')
@section('title', 'Followers of ' . $user->name . ' – SoundWave')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h2 class="text-xl font-bold mb-4">
        <a href="{{ route('profile.show', $user->username) }}" class="hover:text-sky-400">{{ $user->name }}</a>'s Followers
    </h2>

    @forelse($followers as $follower)
        @include('partials.user-row', ['person' => $follower])
    @empty
        <p class="text-gray-500">No followers yet.</p>
    @endforelse

    <div class="mt-6">{{ $followers->links() }}</div>
</div>
@endsection
