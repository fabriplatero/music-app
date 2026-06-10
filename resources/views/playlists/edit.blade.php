@extends('layouts.app')
@section('title', 'Edit Playlist – SoundWave')

@section('content')
<div class="max-w-xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Edit Playlist</h1>

    <form action="{{ route('playlists.update', $playlist) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PATCH')

        <div>
            <label class="block text-sm text-gray-400 mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title', $playlist->title) }}" maxlength="255"
                class="w-full bg-gray-800 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('title') ring-2 ring-red-500 @enderror">
            @error('title')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Description</label>
            <textarea name="description" rows="3" maxlength="500"
                class="w-full bg-gray-800 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">{{ old('description', $playlist->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Replace Cover</label>
            @if($playlist->cover_path)
                <img src="{{ $playlist->cover_url }}" class="w-24 h-24 rounded-lg object-cover mb-2" alt="">
            @endif
            <input type="file" name="cover" accept="image/*"
                class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-gray-700 file:text-white hover:file:bg-gray-600">
        </div>

        <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 font-semibold py-2 rounded-lg transition">
            Save Changes
        </button>
    </form>
</div>
@endsection
