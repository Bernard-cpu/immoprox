<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nom'
])]
class Quartier extends Model
{
    use HasFactory;
    public function annonces():hasMany
    {
        return $this->HasMany(Annonce::class);
    }
}
