<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = [
        'nom',
        'espece',
        'race',
        'sexe',
        'date_naissance',
        'client_id',
        'notes',
        'poids',
        'numero_identification',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'poids' => 'decimal:2',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function ordonnances(): HasMany
    {
        return $this->hasMany(Ordonnance::class);
    }

    public function getAgeAttribute(): ?string
    {
        if (!$this->date_naissance || $this->date_naissance->isFuture()) {
            return null;
        }

        $ageInMonths = (int) $this->date_naissance
            ->copy()
            ->startOfDay()
            ->diffInMonths(now()->startOfDay());

        if ($ageInMonths < 24) {
            return $ageInMonths . ' mois';
        }

        return $this->date_naissance->age . ' an(s)';
    }
}
