<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FactureItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'facture_id',
        'medicament_id',
        'type',
        'nom',
        'quantite',
        'prix_unitaire_vente',
        'prix_unitaire_achat',
        'total',
        // Compatibilite ascendante
        'prix_unitaire',
        'montant_total',
        'notes',
    ];

    protected $casts = [
        'quantite' => 'integer',
        'prix_unitaire_vente' => 'decimal:2',
        'prix_unitaire_achat' => 'decimal:2',
        'total' => 'decimal:2',
        'prix_unitaire' => 'decimal:2',
        'montant_total' => 'decimal:2',
    ];

    /**
     * Relation avec la facture
     */
    public function facture(): BelongsTo
    {
        return $this->belongsTo(Facture::class);
    }

    /**
     * Relation avec le medicament (nullable)
     */
    public function medicament(): BelongsTo
    {
        return $this->belongsTo(Medicament::class);
    }

    /**
     * Benefice de la ligne fige au moment de la vente.
     */
    public function getBeneficeLigneAttribute(): float
    {
        return ((float) $this->prix_unitaire_vente - (float) $this->prix_unitaire_achat) * (float) $this->quantite;
    }

    /**
     * Boot method pour figer les prix et calculer les totaux.
     */
    protected static function booted(): void
    {
        static::saving(function (FactureItem $item) {
            if ($item->prix_unitaire_vente === null) {
                $item->prix_unitaire_vente = (float) ($item->prix_unitaire ?? 0);
            }

            if ($item->prix_unitaire_achat === null) {
                $item->prix_unitaire_achat = 0;
            }

            if ($item->medicament_id && !$item->exists) {
                $medicament = Medicament::find($item->medicament_id);

                if ($medicament) {
                    if ((float) $item->prix_unitaire_vente <= 0) {
                        $item->prix_unitaire_vente = (float) $medicament->prix_unitaire;
                    }

                    if ((float) $item->prix_unitaire_achat <= 0) {
                        $item->prix_unitaire_achat = (float) ($medicament->prix_acquisition ?? 0);
                    }

                    if (empty($item->nom)) {
                        $item->nom = $medicament->nom;
                    }
                }
            }

            $item->total = (float) $item->quantite * (float) $item->prix_unitaire_vente;

            // Retro-compatibilite avec les anciens champs
            $item->prix_unitaire = $item->prix_unitaire_vente;
            $item->montant_total = $item->total;
        });
    }
}
