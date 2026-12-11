<?php

namespace App\Models\Concerns;

use App\Models\Report;

trait HasReports
{
    /**
     * Reportes recibidos por esta entidad.
     */
    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    /**
     * ¿El usuario ya reportó esta entidad?
     */
    public function hasReportedBy(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        return $this->reports()->where('user_id', $userId)->exists();
    }
}