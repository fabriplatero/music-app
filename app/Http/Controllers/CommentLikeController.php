<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentLikeController extends Controller
{
    public function store(Comment $comment)
    {
        $comment->likes()->syncWithoutDetaching([Auth::id()]);
        return response()->json(['liked' => true, 'count' => $comment->likes()->count()]);
    }

    public function destroy(Comment $comment)
    {
        $comment->likes()->detach(Auth::id());
        return response()->json(['liked' => false, 'count' => $comment->likes()->count()]);
    }
}
