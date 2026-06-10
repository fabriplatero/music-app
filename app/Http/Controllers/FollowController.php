<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function store(User $user)
    {
        /** @var \App\Models\User $auth */
        $auth = Auth::user();

        if ($auth->id === $user->id) {
            return back();
        }

        $auth->following()->syncWithoutDetaching([$user->id]);

        return back();
    }

    public function destroy(User $user)
    {
        /** @var \App\Models\User $auth */
        $auth = Auth::user();

        $auth->following()->detach($user->id);

        return back();
    }
}
