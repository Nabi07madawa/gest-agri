<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Producteur extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'numero_cni',
        'genre',
        'date_naissance',
        'statut',
        'photo',
        'adresse',
        'latitude',
        'longitude',
        'cooperative_id',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    public function cooperative(): BelongsTo
    {
        return $this->belongsTo(Cooperative::class);
    }

    public function parcelles(): HasMany
    {
        return $this->hasMany(Parcelle::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    public function productions(): HasManyThrough
    {
        return $this->hasManyThrough(Production::class, Parcelle::class);
    }

    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getSuperficieTotaleAttribute(): float
    {
        return $this->parcelles()->sum('superficie');
    }
}
