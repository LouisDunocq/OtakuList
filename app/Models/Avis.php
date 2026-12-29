<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avis extends Model
{

    use HasFactory;
    public $incrementing = false;
    protected $primaryKey = null;

    protected $fillable = [
        'user_id',  // utilisateur qui écrit l'avis
        'oeuvre_id',  // l'oeuvre sur lequel porte l'avis
        'content',  // le contenu de l'avis
        'note', // note attribué à l'oeuvre
    ];

    protected $table = 'avis';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function oeuvre(): BelongsTo
    {
        return $this->belongsTo(Oeuvre::class);
    }


}


