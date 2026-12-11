<?php

namespace App\Http\Controllers;

use App\Models\WallComment;
use App\Models\WallPost;
use Illuminate\Http\Request;

class WallCommentController extends Controller
{
    /**
     * Guarda un comentario o respuesta en un post del muro.
     */
    public function store(Request $request, WallPost $wallPost)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'integer', 'exists:wall_comments,id'],
        ]);

        // Si es una respuesta, verificar que el comentario padre pertenece al mismo post
        if (!empty($validated['parent_id'])) {
            $parentBelongsToPost = WallComment::where('id', $validated['parent_id'])
                ->where('wall_post_id', $wallPost->id)
                ->exists();

            if (!$parentBelongsToPost) {
                return back()->with('error', 'El comentario al que intentas responder no pertenece a este post.');
            }
        }

        $wallPost->comments()->create([
            'user_id' => auth()->id(),
            'parent_id' => $validated['parent_id'] ?? null,
            'body' => $validated['body'],
        ]);

        return back()->with('status', 'Comentario publicado.');
    }

    /**
     * Elimina un comentario (solo el autor o un admin).
     */
    public function destroy(WallComment $wallComment)
    {
        $user = auth()->user();

        if ($wallComment->user_id !== $user->id && !$user->hasRole('admin')) {
            abort(403);
        }

        $wallComment->delete();

        return back()->with('status', 'Comentario eliminado.');
    }
}