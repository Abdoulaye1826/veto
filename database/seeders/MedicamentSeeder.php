<?php

namespace Database\Seeders;

use App\Models\Medicament;
use Illuminate\Database\Seeder;

class MedicamentSeeder extends Seeder
{
    public function run(): void
    {
       $medicaments = [
            // ANTIBIOTIQUES
            [
                'nom' => 'Amoxicilline 500mg',
                'categorie' => 'Antibiotique',
                'description' => 'Antibiotique à large spectre pour infections bactériennes. Posologie : 10-20mg/kg 2x par jour pendant 7-10 jours',
                'stock' => 50,
                'stock_alerte' => 10,
                'date_expiration' => now()->addMonths(8),
                'prix_unitaire' => 2500
            ],
            [
                'nom' => 'Céfalexine 250mg',
                'categorie' => 'Antibiotique',
                'description' => 'Céphalosporine de 1ère génération. Traitement des infections cutanées et urinaires',
                'stock' => 35,
                'stock_alerte' => 10,
                'date_expiration' => now()->addMonths(10),
                'prix_unitaire' => 3200
            ],
            [
                'nom' => 'Doxycycline 100mg',
                'categorie' => 'Antibiotique',
                'description' => 'Tétracycline à large spectre. Efficace contre les infections respiratoires',
                'stock' => 40,
                'stock_alerte' => 10,
                'date_expiration' => now()->addMonths(6),
                'prix_unitaire' => 2800
            ],
        ];
        foreach ($medicaments as $m) {
            Medicament::firstOrCreate(
                ['nom' => $m['nom']],
                $m
            );
        }
    }
}
