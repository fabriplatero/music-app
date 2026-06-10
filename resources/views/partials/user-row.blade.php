<div class="flex items-center justify-between py-3 border-b border-gray-800">
    <a href="{{ route('profile.show', $person->username) }}" class="flex items-center gap-3">
        <img src="{{ $person->avatar_url }}" class="w-10 h-10 rounded-full object-cover" alt="">
        <div>
            <p class="font-semibold text-sm">{{ $person->name }}</p>
            <p class="text-xs text-gray-400">{{ '@' . $person->username }}</p>
        </div>
    </a>

    @auth
        @if(auth()->id() !== $person->id)
            @if(auth()->user()->isFollowing($person))
                <form action="{{ route('follows.destroy', $person) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="text-sm bg-gray-700 hover:bg-gray-600 px-4 py-1 rounded-full transition">Following</button>
                </form>
            @else
                <form action="{{ route('follows.store', $person) }}" method="POST">
                    @csrf
                    <button class="text-sm bg-sky-500 hover:bg-sky-600 px-4 py-1 rounded-full transition">Follow</button>
                </form>
            @endif
        @endif
    @endauth
</div>
