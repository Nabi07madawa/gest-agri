<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partenaire extends Model
{
    protected $fillable = [
        'nom',
        'type',
        'telephone',
        'email',
        'adresse',
        'description',
    ];

    public function intrants(): HasMany
    {
        return $this->hasMany(Intrant::class);
    }
}
