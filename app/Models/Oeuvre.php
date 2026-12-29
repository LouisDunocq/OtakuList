<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class Oeuvre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'type_oeuvre',
        'annee',
        'status',
        'nb_episodes_tomes',
        'studio_id',
        'image',
        'synopsis',
        'note',
    ];

    protected $casts = [
        'note' => 'float',
    ];
    #[Scope]
    public function ofTitre(Builder $query, ?string $titre): Builder
    {
        return $query->when($titre, function (Builder $query, string $titre) {
            return $query->where('titre', 'like', '%' . $titre . '%');
        });
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->image) { // si pas d'image -> null (la vue mets le placeholder)
                return null;
            }


            if (Str::startsWith($this->image, ['http://', 'https://', '/'])) {  // Lien externe (http ou https)
                return $this->image;
            }

            // Sinon fichier uploadé (storage/app/public)
            return asset('storage/' . $this->image);
        });
    }

    // vrai si fichier uploader ou faux si lien externe
    public function hasUploadedImage(): bool
    {
        return $this->image && ! Str::startsWith($this->image, ['http://', 'https://', '/']);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class)->withTimestamps();
    }


    // les utilisateurs qui ont donné un avis sur cette oeuvre
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'avis')  // 'avis' = nom de la table intermédiaire (pas devinable par Laravel)
        ->withPivot('content', 'note')                // colonnes propres à l'avis, pour pouvoir les lire
        ->withTimestamps();                           // le pivot a created_at et updated_at
    }

    // les utilisateurs qui ont vu cette oeuvre
    public function viewers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'lectures')  // 'oeuvre' = nom de la table intermédiaire (pas devinable par Laravel)
        ->withPivot('nb_episodes')                // colonnes propres à lecture, pour pouvoir les lire
        ->withTimestamps();                           // le pivot a created_at et updated_at
    }

    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class);
    }
}


