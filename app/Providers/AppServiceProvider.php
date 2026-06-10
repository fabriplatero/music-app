<?php

namespace App\Providers;

use App\Models\Comment;
use App\Models\Playlist;
use App\Models\Song;
use App\Policies\CommentPolicy;
use App\Policies\PlaylistPolicy;
use App\Policies\SongPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Song::class, SongPolicy::class);
        Gate::policy(Comment::class, CommentPolicy::class);
        Gate::policy(Playlist::class, PlaylistPolicy::class);
    }
}
