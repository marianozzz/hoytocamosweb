<?php

namespace App\Models\Concerns;

use App\Models\Vote;

trait HasVotes
{
    /**
     * Votos recibidos por esta entidad.
     */
    public function votes()
    {
        return $this->morphMany(Vote::class, 'votable');
    }

    /**
     * Suma de votos recibidos (karma que aporta al autor).
     */
    public function votesSum(): int
    {
        return (int) $this->votes()->sum('value');
    }

    /**
     * Voto del usuario actual (si existe).
     */
    public function voteBy(?int $userId): ?int
    {
        if (!$userId) {
            return null;
        }

        $vote = $this->votes()->where('user_id', $userId)->first();

        return $vote?->value;
    }
}