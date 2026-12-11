<?php

namespace App\Http\Controllers;

use App\Models\User;

class FollowController extends Controller
{
    /**
     * Seguir a un usuario.
     */
    public function store(User $user)
    {
        $me = auth()->user();

        // No puedes seguirte a ti mismo
        if ($user->id === $me->id) {
            return back()->with('error', 'No puedes seguirte a ti mismo.');
        }

        // follow() ya maneja el firstOrCreate, así que no duplica
        $me->follow($user->id);

        return back()->with('status', "Ahora sigues a {$user->name}.");
    }

    /**
     * Dejar de seguir a un usuario.
     */
    public function destroy(User $user)
    {
        $me = auth()->user();

        $me->unfollow($user->id);

        return back()->with('status', "Has dejado de seguir a {$user->name}.");
    }
}