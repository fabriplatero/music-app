@extends('layouts.app')
@section('title', 'Register – SoundWave')

@section('content')
<div class="min-h-full flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md bg-gray-900 rounded-2xl p-8 shadow-xl">
        <h1 class="text-2xl font-bold mb-6 text-center">Create your account</h1>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm text-gray-400 mb-1">Display Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full bg-gray-800 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('name') ring-2 ring-red-500 @enderror">
                @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm text-gray-400 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}"
                    class="w-full bg-gray-800 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('username') ring-2 ring-red-500 @enderror">
                @error('username')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm text-gray-400 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full bg-gray-800 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('email') ring-2 ring-red-500 @enderror">
                @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm text-gray-400 mb-1">Password</label>
                <input type="password" name="password"
                    class="w-full bg-gray-800 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500 @error('password') ring-2 ring-red-500 @enderror">
                @error('password')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm text-gray-400 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full bg-gray-800 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
            </div>

            <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 font-semibold py-2 rounded-lg transition">
                Create Account
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-4">
            Already have an account? <a href="{{ route('login') }}" class="text-sky-400 hover:underline">Sign in</a>
        </p>
    </div>
</div>
@endsection
