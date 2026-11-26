<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'mediable_id',
        'mediable_type',
        'type',
        'title',
        'url',
    ];

    /**
     * Modelo dueño de la demo (Band, Venue, etc.).
     */
    public function mediable()
    {
        return $this->morphTo();
    }

    /**
     * Devuelve el HTML del iframe si es SoundCloud, o null.
     */
    public function soundCloudEmbed(): ?string
    {
        if ($this->type !== 'embed' || !str_contains($this->url, 'soundcloud.com')) {
            return null;
        }

        $encoded = urlencode($this->url);

        return '<iframe width="100%" height="166" scrolling="no" frameborder="no" allow="autoplay" '
            . 'src="https://w.soundcloud.com/player/?url=' . $encoded . '&color=%23e6007e&auto_play=false&hide_related=true&show_comments=false&show_user=true&show_reposts=false&show_teaser=false">'
            . '</iframe>';
    }

    /**
     * Devuelve el HTML del iframe si es YouTube, o null.
     */
    public function youtubeEmbed(): ?string
    {
        if ($this->type !== 'embed' || !str_contains($this->url, 'youtube.com') && !str_contains($this->url, 'youtu.be')) {
            return null;
        }

        preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $this->url, $matches);
        $videoId = $matches[1] ?? null;

        if (!$videoId) {
            return null;
        }

        return '<iframe width="100%" height="315" src="https://www.youtube.com/embed/' . $videoId . '" '
            . 'frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
    }
}