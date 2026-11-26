<?php

namespace App\Models\Concerns;

use App\Models\Media;

trait HasMedia
{
    /**
     * Demos multimedia del modelo.
     */
    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }
}