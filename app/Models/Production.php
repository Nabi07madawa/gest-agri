<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Production extends Model
{
    protected $fillable = [
        'parcelle_id',
        'campagne',
        'quantite',
        'unite',
        'date_recolte',
    ];

    protected $casts = [
        'date_recolte' => 'date',
    ];

    public function parcelle(): BelongsTo
    {
        return $this->belongsTo(Parcelle::class);
    }
}
