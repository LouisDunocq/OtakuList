<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    // les oeuvres sur lesquelles cet utilisateur a donné un avis
    public function oeuvresNotees(): BelongsToMany
    {
        return $this->belongsToMany(Oeuvre::class, 'avis') // même table intermédiaire, vue de l'autre côté
        ->withPivot('content', 'note')                 // on récupère aussi le commentaire et la note
        ->withTimestamps();
    }

    // les oeuvres que l'utilisateur a vu
    public function oeuvresLu(): BelongsToMany
    {
        return $this->belongsToMany(Oeuvre::class, 'lectures') // même table intermédiaire, vue de l'autre côté
        ->withPivot('nb_episodes')                 // on récupère aussi le nombre d'épisode
        ->withTimestamps();
    }

    public function lectures(): BelongsToMany
    {
        return $this->belongsToMany(Oeuvre::class, 'lectures')
            ->using(Lecture::class)
            ->withPivot('nb_episodes')
            ->withTimestamps();
    }

    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class);
    }

    }


