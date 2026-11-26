<?php

namespace App\Models\Concerns;

use App\Models\Review;

trait HasReviews
{
    /**
     * Todas las reseñas de la entidad.
     */
    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    /**
     * Reseñas aprobadas (relación, para usar con load/with).
     */
    public function approvedReviews()
    {
        return $this->morphMany(Review::class, 'reviewable')
            ->where('status', 'approved');
    }

    /**
     * Promedio de calificaciones (solo reseñas aprobadas con rating).
     */
    public function averageRating(): ?float
    {
        $avg = $this->approvedReviews()
            ->whereNotNull('rating')
            ->avg('rating');

        return $avg ? round($avg, 1) : null;
    }

    /**
     * Cantidad de reseñas aprobadas.
     */
    public function reviewsCount(): int
    {
        return $this->approvedReviews()->count();
    }

    /**
     * ¿El usuario ya dejó una reseña en esta entidad?
     */
    public function hasReviewedBy(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        return $this->reviews()->where('user_id', $userId)->exists();
    }
}