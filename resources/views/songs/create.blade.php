@extends('layouts.app')
@section('title', 'Upload Song – SoundWave')

@section('content')
<div class="max-w-xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Upload a Song</h1>

    <form action="{{ route('songs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm text-gray-400 mb-1">Title <span class="text-red-400">*</span></label>
            <input type="text" name="title" value="{{ old('title') }}" maxlength="255"
                class="w-full bg-gray-800 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('title') ring-2 ring-red-500 @enderror">
            @error('title')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Description</label>
            <textarea name="description" rows="3" maxlength="1000"
                class="w-full bg-gray-800 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">{{ old('description') }}</textarea>
            @error('description')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">MP3 File <span class="text-red-400">*</span></label>
            <input type="file" name="mp3" accept="audio/mpeg,.mp3"
                class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-sky-500 file:text-white file:font-medium hover:file:bg-sky-600 @error('mp3') ring-2 ring-red-500 rounded-lg @enderror">
            @error('mp3')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Artwork (optional)</label>
            <input type="file" name="artwork" accept="image/*"
                class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-gray-700 file:text-white file:font-medium hover:file:bg-gray-600 @error('artwork') ring-2 ring-red-500 rounded-lg @enderror">
            @error('artwork')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 font-semibold py-2 rounded-lg transition">
            Upload
        </button>
    </form>
</div>
@endsection
