<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Lecture extends Pivot
{

    use HasFactory;
    protected $table = 'lectures';

    protected $fillable = [
        'user_id',  // utilisateur qui a vu les épisodes
        'oeuvre_id',  // l'oeuvre sur lequel porte le visionnage
        'nb_episodes',  // nombres d'épisodes vues
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function oeuvre(): BelongsTo
    {
        return $this->belongsTo(Oeuvre::class);
    }


}


