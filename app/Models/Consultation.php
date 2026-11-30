<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Consultation extends Model
{
    protected $fillable = [
        'date_consultation',
        'type_consultation',
        'symptomes',
        'diagnostic',
        'traitement',
        'montant',
        'patient_id',
        'veterinaire_id',
        'temperature',
        'frequence_cardiaque',
    ];

    protected function casts(): array
    {
        return [
            'date_consultation' => 'date',
            'montant' => 'decimal:2',
            'temperature' => 'decimal:2',
            'frequence_cardiaque' => 'integer',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function veterinaire(): BelongsTo
    {
        return $this->belongsTo(User::class, 'veterinaire_id');
    }

    public function facture(): HasOne
    {
        return $this->hasOne(Facture::class);
    }

    public static function typesConsultation(): array
    {
        return [
            'vaccination' => 'Vaccination',
            'urgence' => 'Urgence',
            'controle' => 'Contrôle',
            'chirurgie' => 'Chirurgie',
            'dentisterie' => 'Dentisterie',
            'dermatologie' => 'Dermatologie',
            'autre' => 'Autre',
        ];
    }
}
