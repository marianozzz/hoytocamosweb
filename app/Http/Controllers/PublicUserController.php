<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WallPost;

class PublicUserController extends Controller
{
    /**
     * Muestra el perfil público de un usuario.
     */
    public function show(User $user)
    {
        $viewer = auth()->user();

        // Cargar relaciones básicas del perfil
        $user->load(['genres', 'country', 'province', 'city']);

        // Posts visibles según quién mira
        $posts = WallPost::with('user')
            ->where('user_id', $user->id)
            ->where(function ($query) use ($user, $viewer) {
                // Posts públicos: los ve todo el mundo
                $query->where('visibility', 'public');

                // Posts para seguidores: solo si el visitante sigue al autor
                if ($viewer && $viewer->id !== $user->id && $viewer->isFollowing($user->id)) {
                    $query->orWhere('visibility', 'followers');
                }

                // Posts privados: solo el propio autor
                if ($viewer && $viewer->id === $user->id) {
                    $query->orWhere('visibility', 'private');
                }
            })
            ->latest()
            ->paginate(10);

        // ¿El visitante ya sigue a este usuario?
        $isFollowing = $viewer ? $viewer->isFollowing($user->id) : false;

        // Contadores
        $followersCount = $user->followersCount();
        $followingCount = $user->followingCount();

        return view('users.public.show', compact(
            'user',
            'posts',
            'isFollowing',
            'followersCount',
            'followingCount'
        ));
    }
}