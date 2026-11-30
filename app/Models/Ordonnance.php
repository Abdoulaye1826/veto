<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ordonnance extends Model
 
{
    protected $fillable = [
        'patient_id',
        'veterinaire_id',
        'date_ordonnance',
        'observations',
        'medicaments_hors_stock',
        'prix',
        'total_ordonnance',
        'currency_code',
        'currency_label',
        'currency_decimal_places',
        'document_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'date_ordonnance' => 'date',
            'prix' => 'decimal:2',
            'total_ordonnance' => 'decimal:2',
            'currency_decimal_places' => 'integer',
            'document_snapshot' => 'array',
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
       public function items(): HasMany
    {
        return $this->hasMany(OrdonnanceItem::class);
    }
}
