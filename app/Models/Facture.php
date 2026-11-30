<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facture extends Model
{
    protected $fillable = [
        'numero',
        'consultation_id',
        'montant_total',
        'mode_paiement',
        'statut',
        'montant_verse',
        'date_paiement',
        'tax_enabled',
        'tax_rate',
        'currency_code',
        'currency_label',
        'currency_decimal_places',
        'document_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'montant_total' => 'decimal:2',
            'montant_verse' => 'decimal:2',
            'date_paiement' => 'datetime',
            'tax_enabled' => 'boolean',
            'tax_rate' => 'decimal:2',
            'currency_decimal_places' => 'integer',
            'document_snapshot' => 'array',
        ];
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function isPayee(): bool
    {
        return $this->statut === 'payee';
    }

    public function isIssued(): bool
    {
        return in_array($this->statut, ['payee', 'partielle'], true);
    }

    public static function modesPaiement(): array
    {
        return [
            'cash' => 'Espèces',
            'mobile_money' => 'Mobile Money',
            'carte' => 'Carte bancaire',
            'virement' => 'Virement',
            'wave' => 'Wave',
            'orange_money' => 'Orange Money',
            'free' => 'Free',
        ];
    }

    public static function statuts(): array
    {
        return [
            'payee' => 'Payée',
            'non_payee' => 'Non payée',
            'partielle' => 'Partielle',
        ];
    }
    /**
    * Relation avec les items de la facture
    */
    public function items(): HasMany
    {
        return $this->hasMany(FactureItem::class);
    }

    /**
     * Calculer le montant total incluant les items
     */
    public function getMontantTotalAvecItemsAttribute(): float
    {
        $montantBase = $this->montant_total;
        $montantItems = $this->items->sum('montant_total');
        
        return $montantBase + $montantItems;
    }
}
