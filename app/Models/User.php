<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'is_active',
        'telephone',
        'numero_ordre',
        'signature_path',
        'cachet_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class, 'veterinaire_id');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role && $this->role->slug === Role::SUPER_ADMIN;
    }

    public function isVeterinaire(): bool
    {
        return $this->role && $this->role->slug === Role::VETERINAIRE;
    }

    public function isReceptionniste(): bool
    {
        return $this->role && $this->role->slug === Role::RECEPTIONNISTE;
    }

    public function canAccess(string $slug): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }
        return $this->role && $this->role->slug === $slug;
    }
}
