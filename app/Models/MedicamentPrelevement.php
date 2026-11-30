<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicamentPrelevement extends Model
{
    protected $fillable = [
        'medicament_id',
        'type_medicament',
        'statut',
        'quantite',
        'prix_unitaire',
        'valeur_totale',
        'comptabilise_ca',
        'date_comptabilisation',
        'user_id',
        'motif',
    ];

    protected function casts(): array
    {
        return [
            'quantite' => 'decimal:2',
            'prix_unitaire' => 'integer',
            'valeur_totale' => 'integer',
            'comptabilise_ca' => 'boolean',
            'date_comptabilisation' => 'datetime',
        ];
    }

    public function medicament(): BelongsTo
    {
        return $this->belongsTo(Medicament::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
