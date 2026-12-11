<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reportable_id',
        'reportable_type',
        'reason',
        'details',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    /**
     * Usuario que hizo el reporte.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Objeto reportado (WallPost, WallComment, etc.).
     */
    public function reportable()
    {
        return $this->morphTo();
    }

    /**
     * Usuario (admin) que revisó el reporte.
     */
    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * ¿Está pendiente de revisión?
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}