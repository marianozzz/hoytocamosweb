<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\Concerns\HasVotes;
use App\Models\Concerns\HasReports;

class WallPost extends Model
{
    use HasFactory, HasVotes, HasReports;

    protected $fillable = [
        'user_id',
        'body',
        'image',
        'visibility',
    ];

    /**
     * Autor del post.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * URL pública de la imagen, o null si no tiene.
     */
    public function imageUrl(): ?string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return Storage::disk('public')->url($this->image);
        }

        return null;
    }

    /**
     * ¿El post es público?
     */
    public function isPublic(): bool
    {
        return $this->visibility === 'public';
    }
    /**
     * Comentarios de primer nivel del post (sin respuestas).
     */
    public function comments()
    {
        return $this->hasMany(WallComment::class)->whereNull('parent_id')->oldest();
    }

}