<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\WallComment;
use App\Models\WallPost;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    /**
     * Crea, cambia o elimina un voto.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'votable_type' => ['required', 'string', 'in:post,comment'],
            'votable_id' => ['required', 'integer'],
            'value' => ['required', 'integer', 'in:1,-1'],
        ]);

        // Mapeo de alias a clases reales
        $typeMap = [
            'post' => WallPost::class,
            'comment' => WallComment::class,
        ];

        $modelClass = $typeMap[$validated['votable_type']];
        $votable = $modelClass::findOrFail($validated['votable_id']);

        $userId = auth()->id();

        // No puedes votar tu propio contenido
        if ($votable->user_id === $userId) {
            return back()->with('error', 'No puedes votar tu propio contenido.');
        }

        // Buscar voto existente del usuario para este objeto
        $existing = Vote::where('user_id', $userId)
            ->where('votable_id', $votable->id)
            ->where('votable_type', $modelClass)
            ->first();

        $author = $votable->user;

        if ($existing) {
            if ($existing->value === $validated['value']) {
                // Mismo voto → quitarlo (toggle off)
                $author->decrement('karma', $existing->value);
                $existing->delete();
            } else {
                // Cambiar de voto (+1 → -1 o viceversa)
                $author->increment('karma', $validated['value'] - $existing->value);
                $existing->update(['value' => $validated['value']]);
            }
        } else {
            // Voto nuevo
            Vote::create([
                'user_id' => $userId,
                'votable_id' => $votable->id,
                'votable_type' => $modelClass,
                'value' => $validated['value'],
            ]);

            $author->increment('karma', $validated['value']);
        }

        return back();
    }
}