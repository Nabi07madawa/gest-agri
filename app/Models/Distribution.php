<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Distribution extends Model
{
    protected $fillable = [
        'intrant_id',
        'producteur_id',
        'quantite',
        'date_distribution',
        'campagne',
        'observations',
    ];

    protected $casts = [
        'date_distribution' => 'date',
    ];

    public function intrant(): BelongsTo
    {
        return $this->belongsTo(Intrant::class);
    }

    public function producteur(): BelongsTo
    {
        return $this->belongsTo(Producteur::class);
    }
}
