<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Intrant extends Model
{
    protected $fillable = [
        'nom',
        'type',
        'quantite',
        'unite',
        'prix_unitaire',
        'partenaire_id',
    ];

    public function partenaire(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class);
    }

    public function distributions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Distribution::class);
    }
}
