<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parcelle extends Model
{
    protected $fillable = [
        'code',
        'superficie',
        'localisation',
        'culture',
        'producteur_id',
    ];

    public function producteur(): BelongsTo
    {
        return $this->belongsTo(Producteur::class);
    }

    public function productions(): HasMany
    {
        return $this->hasMany(Production::class);
    }

    public function finances(): HasMany
    {
        return $this->hasMany(Finance::class);
    }
}
