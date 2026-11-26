<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Guarda una nueva reseña para un evento.
     */
    public function store(Request $request, Event $event)
    {
        $user = auth()->user();

        // Evitar que el autor del evento se reseñe a sí mismo
        if ($event->user_id === $user->id) {
            return back()->with('error', 'No puedes reseñar tu propio evento.');
        }

        // Evitar reseñas duplicadas
        if ($event->hasReviewedBy($user->id)) {
            return back()->with('error', 'Ya dejaste una reseña en este evento.');
        }

        $validated = $request->validate([
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        // Al menos uno de los dos debe estar presente
        if (empty($validated['rating']) && empty($validated['comment'])) {
            return back()->with('error', 'Debes dejar una calificación o un comentario.');
        }

        $event->reviews()->create([
            'user_id' => $user->id,
            'rating' => $validated['rating'] ?? null,
            'comment' => $validated['comment'] ?? null,
            'status' => 'approved', // por ahora se aprueba automáticamente
        ]);

        return back()->with('status', '¡Gracias por tu reseña!');
    }

    /**
     * Elimina una reseña (solo el autor o un admin).
     */
    public function destroy(Review $review)
    {
        $user = auth()->user();

        if ($review->user_id !== $user->id && !$user->hasRole('admin')) {
            abort(403);
        }

        $review->delete();

        return back()->with('status', 'Reseña eliminada.');
    }
}