<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdonnanceItem extends Model
{
    protected $fillable = [
        'ordonnance_id',
        'medicament_id',
        'dose_utilisee',
        'prix_vente_unitaire',
        'cout_unitaire_calcule',
        'cout_total_calcule',
        'marge_calculee',
        'instructions',
        'voie_administration',
        'frequence',
        'duree_traitement',
        'delai_attente',
        'quantite_totale',
    ];

    protected function casts(): array
    {
        return [
            'dose_utilisee' => 'decimal:2',
            'prix_vente_unitaire' => 'integer',
            'cout_unitaire_calcule' => 'decimal:2',
            'cout_total_calcule' => 'decimal:2',
            'marge_calculee' => 'decimal:2',
            'quantite_totale' => 'decimal:2',
        ];
    }

    public function medicament(): BelongsTo
    {
        return $this->belongsTo(Medicament::class);
    }

    public function ordonnance(): BelongsTo
    {
        return $this->belongsTo(Ordonnance::class);
    }

    public function calculerMontants(): void
    {
        $medicament = $this->medicament;
        $coutUnitaire = $medicament ? $medicament->coutUnitaire() : 0;

        $this->cout_unitaire_calcule = $coutUnitaire;
        $this->cout_total_calcule = $coutUnitaire * ($this->dose_utilisee ?? 0);

        $venteTotal = ($this->prix_vente_unitaire ?? 0) * ($this->dose_utilisee ?? 0);
        $this->marge_calculee = $venteTotal - $this->cout_total_calcule;
    }
}
