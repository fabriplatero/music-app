<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(Request $request, Song $song)
    {
        $data = $request->validate([
            'body'      => ['required', 'string', 'max:500'],
            'parent_id' => ['nullable', 'exists:comments,id'],
        ]);

        $comment = $song->comments()->create([
            'user_id'   => Auth::id(),
            'body'      => $data['body'],
            'parent_id' => $data['parent_id'] ?? null,
        ]);

        if ($request->expectsJson()) {
            $comment->load('user');
            return response()->json([
                'id'         => $comment->id,
                'body'       => e($comment->body),
                'created_at' => $comment->created_at->diffForHumans(),
                'user' => [
                    'name'       => $comment->user->name,
                    'username'   => $comment->user->username,
                    'avatar_url' => $comment->user->avatar_url,
                    'url'        => route('profile.show', $comment->user),
                ],
            ]);
        }

        return back();
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment);
        $comment->delete();
        return back();
    }
}
