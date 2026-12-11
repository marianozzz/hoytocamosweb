<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasVotes;

class WallComment extends Model
{
    use HasFactory, HasVotes;

    protected $fillable = [
        'wall_post_id',
        'user_id',
        'parent_id',
        'body',
    ];

    /**
     * Post al que pertenece el comentario.
     */
    public function wallPost()
    {
        return $this->belongsTo(WallPost::class);
    }

    /**
     * Autor del comentario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Comentario padre (si es una respuesta).
     */
    public function parent()
    {
        return $this->belongsTo(WallComment::class, 'parent_id');
    }

    /**
     * Respuestas a este comentario.
     */
    public function replies()
    {
        return $this->hasMany(WallComment::class, 'parent_id')->oldest();
    }

    /**
     * ¿Es una respuesta a otro comentario?
     */
    public function isReply(): bool
    {
        return $this->parent_id !== null;
    }
}