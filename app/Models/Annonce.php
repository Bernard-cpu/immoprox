<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'quartier_id', 'titre', 'description', 'type_bien', 
    'loyer', 'caution', 'nb_pieces', 'adresse', 'latitude', 'longitude'
])]
class Annonce extends Model
{
    use HasFactory, SoftDeletes;

    public function bailleur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bailleur_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function quartier(): BelongsTo
    {
        return $this->belongsTo(Quartier::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }

    public function visites(): HasMany
    {
        return $this->hasMany(Visite::class);
    }

    public function commodites(): BelongsToMany
    {
        return $this->belongsToMany(Commodite::class);
    }
}
