<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'country_id',
        'province_id',
        'city_id',
        'suspended_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'suspended_at' => 'datetime',
        ];
    }

    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }

    public function artist()
    {
        return $this->hasOne(Artist::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function avatarUrl(): ?string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::disk('public')->url($this->avatar);
        }

        return null;
    }

    /**
     * ¿El usuario está suspendido?
     */
    public function isSuspended(): bool
    {
        return $this->suspended_at !== null;
    }

    /**
     * Suspender al usuario (bloquear acceso, conservar datos).
     */
    public function suspend(): void
    {
        $this->forceFill(['suspended_at' => now()])->save();
    }

    /**
     * Reactivar al usuario.
     */
    public function reinstate(): void
    {
        $this->forceFill(['suspended_at' => null])->save();
    }
    /**
     * Posts del muro del usuario.
     */
    public function wallPosts()
    {
        return $this->hasMany(WallPost::class)->latest();
    }
    /**
 * Comentarios del usuario en el muro.
 */
    public function wallComments()
    {
        return $this->hasMany(WallComment::class)->latest();
    }

        /**
     * Reportes que ha hecho el usuario.
     */
    public function reports()
    {
        return $this->hasMany(Report::class);
    }

        /**
     * Usuarios que este usuario sigue.
     */
    public function following()
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'follower_id',
            'followed_id'
        )->withTimestamps();
    }

    /**
     * Usuarios que siguen a este usuario.
     */
    public function followers()
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'followed_id',
            'follower_id'
        )->withTimestamps();
    }

    /**
     * ¿Este usuario sigue al usuario dado?
     */
    public function isFollowing(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        return $this->following()->where('users.id', $userId)->exists();
    }

    /**
     * Cantidad de usuarios que sigue.
     */
    public function followingCount(): int
    {
        return $this->following()->count();
    }

    /**
     * Cantidad de seguidores.
     */
    public function followersCount(): int
    {
        return $this->followers()->count();
    }

        /**
     * Seguir a un usuario.
     */
    public function follow(int $userId): void
    {
        if ($userId === $this->id) {
            return;
        }

        Follow::firstOrCreate([
            'follower_id' => $this->id,
            'followed_id' => $userId,
        ]);
    }

    /**
     * Dejar de seguir a un usuario.
     */
    public function unfollow(int $userId): void
    {
        Follow::where('follower_id', $this->id)
            ->where('followed_id', $userId)
            ->delete();
    }
    
}