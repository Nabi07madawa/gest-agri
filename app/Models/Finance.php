<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Finance extends Model
{
    protected $fillable = [
        'parcelle_id',
        'campagne',
        'type',
        'description',
        'montant',
        'date_operation',
    ];

    protected $casts = [
        'date_operation' => 'date',
    ];

    public function parcelle(): BelongsTo
    {
        return $this->belongsTo(Parcelle::class);
    }
}
