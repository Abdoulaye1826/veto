<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTravailMedicament extends Model
{
    protected $table = 'stock_travail_medicaments';

    protected $fillable = [
        'medicament_id',
        'quantite_disponible',
    ];

    protected function casts(): array
    {
        return [
            'quantite_disponible' => 'decimal:2',
        ];
    }

    public function medicament(): BelongsTo
    {
        return $this->belongsTo(Medicament::class);
    }
}
