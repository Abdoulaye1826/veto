<?php

namespace App\Services;

use App\Models\Medicament;
use App\Models\MedicamentPrelevement;
use DomainException;
use Illuminate\Support\Facades\DB;

class MedicamentPrelevementService
{
    public function effectuerPrelevement(int $medicamentId, string $typeMedicament, ?string $motif, int $userId): MedicamentPrelevement
    {
        return DB::transaction(function () use ($medicamentId, $typeMedicament, $motif, $userId) {
            $medicament = Medicament::query()->lockForUpdate()->findOrFail($medicamentId);

            $prelevementActif = MedicamentPrelevement::query()
                ->where('medicament_id', $medicament->id)
                ->where('statut', 'actif')
                ->lockForUpdate()
                ->first();

            if ($prelevementActif) {
                throw new DomainException('Un prelevement actif existe deja pour ce medicament. Terminez-le avant d en creer un autre.');
            }

            // Sans quantite saisie, un prelevement consomme 1 unite de stock central.
            if ((float) $medicament->stock < 1) {
                throw new DomainException('Stock central insuffisant pour ce medicament.');
            }

            $medicament->decrement('stock', 1);

            $prixUnitaire = (int) round((float) ($medicament->prix_acquisition ?? 0));

            return MedicamentPrelevement::create([
                'medicament_id' => $medicament->id,
                'type_medicament' => $typeMedicament,
                'statut' => 'actif',
                // quantite conservée pour compatibilité schéma, valeur figée à 1
                'quantite' => 1,
                'prix_unitaire' => $prixUnitaire,
                'valeur_totale' => $prixUnitaire,
                'user_id' => $userId,
                'motif' => $motif,
            ]);
        });
    }

    public function decrementerStockTravailPourOrdonnance(int $medicamentId, float $quantite): void
    {
        // Désactivé: plus de gestion de stock de travail.
    }

    public function incrementerStockTravail(int $medicamentId, float $quantite): void
    {
        // Désactivé: plus de gestion de stock de travail.
    }
}
