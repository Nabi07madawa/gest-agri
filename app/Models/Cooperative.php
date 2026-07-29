<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cooperative extends Model
{
    protected $fillable = [
        'nom',
        'siege',
        'telephone',
        'email',
        'responsable',
        'description',
    ];

    public function producteurs(): HasMany
    {
        return $this->hasMany(Producteur::class);
    }
}
