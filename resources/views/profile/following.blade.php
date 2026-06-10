@extends('layouts.app')
@section('title', $user->name . ' is following – SoundWave')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h2 class="text-xl font-bold mb-4">
        <a href="{{ route('profile.show', $user->username) }}" class="hover:text-sky-400">{{ $user->name }}</a> is Following
    </h2>

    @forelse($following as $person)
        @include('partials.user-row', ['person' => $person])
    @empty
        <p class="text-gray-500">Not following anyone yet.</p>
    @endforelse

    <div class="mt-6">{{ $following->links() }}</div>
</div>
@endsection
