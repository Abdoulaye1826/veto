<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'slug'];

    public const SUPER_ADMIN = 'superadmin';
    public const VETERINAIRE = 'veterinaire';
    public const RECEPTIONNISTE = 'receptionniste';

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->slug === self::SUPER_ADMIN;
    }

    public function isVeterinaire(): bool
    {
        return $this->slug === self::VETERINAIRE;
    }

    public function isReceptionniste(): bool
    {
        return $this->slug === self::RECEPTIONNISTE;
    }
}
