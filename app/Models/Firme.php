<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Firme extends Model
{
    protected $fillable = [
        'nom',
        'pays',
    ];

    public function medicaments(): HasMany
    {
        return $this->hasMany(Medicament::class);
    }
}
