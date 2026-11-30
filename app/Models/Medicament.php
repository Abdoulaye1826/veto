<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Medicament extends Model
{
    protected $fillable = [
        'nom',
        'categorie',
        'description',
        'stock',
        'stock_alerte',
        'date_expiration',
        'prix_unitaire',
        'firme_id',
        'prix_acquisition',
    ];

    protected function casts(): array
    {
        return [
            'date_expiration' => 'date',
            'prix_unitaire' => 'integer',
            'prix_acquisition' => 'decimal:2',
            'stock' => 'integer',
            'stock_alerte' => 'integer',
        ];
    }

    public function firme(): BelongsTo
    {
        return $this->belongsTo(Firme::class);
    }

    public function prelevements(): HasMany
    {
        return $this->hasMany(MedicamentPrelevement::class);
    }

    public function stockTravail(): HasOne
    {
        return $this->hasOne(StockTravailMedicament::class);
    }

    public function isStockCritique(): bool
    {
        return $this->stock <= $this->stock_alerte;
    }

        /**
         * Calcul du coût unitaire selon la contenance
         */
        public function coutUnitaire()
        {
            if (!$this->contenance || $this->contenance == 0) {
                return $this->prix_acquisition;
            }
            return $this->prix_acquisition / $this->contenance;
        }
    

    public function isProcheExpiration(int $jours = 30): bool
    {
        if (!$this->date_expiration) {
            return false;
        }
        return $this->date_expiration->lte(now()->addDays($jours));
    }
}
