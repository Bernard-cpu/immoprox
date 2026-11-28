<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'annonce_id', 'date_visite', 'heure', 'message'
])]
class Visite extends Model
{
    use HasFactory;
    
    public function annonce():BelongsTo
    {
        return $this->belongsTo(Annonce::class);
    }

    public function locataire():BelongsTo
    {
        return $this->belongsTo(User::class, 'locataire_id');
    }
}
