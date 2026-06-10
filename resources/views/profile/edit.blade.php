@extends('layouts.app')
@section('title', 'Edit Profile – SoundWave')

@section('content')
<div class="max-w-xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Edit Profile</h1>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PATCH')

        <div class="flex items-center gap-4">
            <img src="{{ $user->avatar_url }}" class="w-16 h-16 rounded-full object-cover" alt="">
            <div>
                <label class="block text-sm text-gray-400 mb-1">Profile Picture</label>
                <input type="file" name="avatar" accept="image/*"
                    class="text-sm file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:bg-gray-700 file:text-white hover:file:bg-gray-600">
                @error('avatar')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Display Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="255"
                class="w-full bg-gray-800 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('name') ring-2 ring-red-500 @enderror">
            @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Bio</label>
            <textarea name="bio" rows="3" maxlength="500"
                class="w-full bg-gray-800 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">{{ old('bio', $user->bio) }}</textarea>
            @error('bio')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 font-semibold py-2 rounded-lg transition">
            Save
        </button>
    </form>
</div>
@endsection
