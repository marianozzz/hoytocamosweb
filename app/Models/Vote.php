<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'votable_id',
        'votable_type',
        'value',
    ];

    protected $casts = [
        'value' => 'integer',
    ];

    /**
     * Usuario que emitió el voto.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Objeto votado (WallPost, WallComment, etc.).
     */
    public function votable()
    {
        return $this->morphTo();
    }
}