<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Consultation;
use App\Models\Facture;
use App\Models\FactureItem;
use App\Models\Firme;
use App\Models\Medicament;
use App\Models\MedicamentPrelevement;
use App\Models\Ordonnance;
use App\Models\OrdonnanceItem;
use App\Models\Patient;
use App\Models\Role;
use App\Models\StockTravailMedicament;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            throw new \RuntimeException('Les données de démonstration ne peuvent être seedées qu’en environnement local.');
        }

        $role = Role::where('slug', Role::VETERINAIRE)->firstOrFail();
        $veterinaire = User::firstOrCreate(
            ['email' => 'demo.veterinaire@example.test'],
            [
                'name' => 'Dr. Démonstration',
                'password' => Hash::make(Str::random(48)),
                'role_id' => $role->id,
                'is_active' => true,
            ]
        );

        $clients = [];
        foreach ([
            'awa' => [
                'prenom' => 'Awa',
                'nom' => 'Ndiaye',
                'telephone' => '770000001',
                'email' => 'awa.ndiaye@example.test',
                'adresse' => 'Rue de la Clinique',
                'region' => 'Dakar',
                'ville' => 'Dakar',
            ],
            'moussa' => [
                'prenom' => 'Moussa',
                'nom' => 'Diop',
                'telephone' => '770000002',
                'email' => 'moussa.diop@example.test',
                'adresse' => 'Quartier du Marché',
                'region' => 'Thiès',
                'ville' => 'Thiès',
            ],
            'fatou' => [
                'prenom' => 'Fatou',
                'nom' => 'Sarr',
                'telephone' => '770000003',
                'email' => 'fatou.sarr@example.test',
                'adresse' => 'Avenue du Fleuve',
                'region' => 'Saint-Louis',
                'ville' => 'Saint-Louis',
            ],
            'mariama' => [
                'prenom' => 'Mariama',
                'nom' => 'Ba',
                'telephone' => '770000004',
                'email' => 'mariama.ba@example.test',
                'adresse' => 'Route de Rufisque',
                'region' => 'Dakar',
                'ville' => 'Rufisque',
            ],
        ] as $key => $attributes) {
            $clients[$key] = Client::firstOrCreate(
                ['email' => $attributes['email']],
                $attributes
            );
        }

        $patients = [];
        foreach ([
            'nala' => [
                'client' => 'awa',
                'nom' => 'Nala',
                'espece' => 'Canine',
                'race' => 'Labrador',
                'sexe' => 'F',
                'date_naissance' => now()->subYears(4)->toDateString(),
                'notes' => 'Donnée fictive de démonstration.',
            ],
            'rex' => [
                'client' => 'awa',
                'nom' => 'Rex',
                'espece' => 'Canine',
                'race' => 'Berger',
                'sexe' => 'M',
                'date_naissance' => now()->subYears(6)->toDateString(),
                'notes' => 'Donnée fictive de démonstration.',
            ],
            'mimi' => [
                'client' => 'moussa',
                'nom' => 'Mimi',
                'espece' => 'Féline',
                'race' => 'Européen',
                'sexe' => 'F',
                'date_naissance' => now()->subYears(2)->toDateString(),
                'notes' => 'Donnée fictive de démonstration.',
            ],
            'samba' => [
                'client' => 'fatou',
                'nom' => 'Samba',
                'espece' => 'Bovine',
                'race' => 'Locale',
                'sexe' => 'M',
                'date_naissance' => now()->subYears(3)->toDateString(),
                'notes' => 'Donnée fictive de démonstration.',
            ],
            'luna' => [
                'client' => 'mariama',
                'nom' => 'Luna',
                'espece' => 'Caprine',
                'race' => 'Locale',
                'sexe' => 'F',
                'date_naissance' => now()->subYears(1)->toDateString(),
                'notes' => 'Donnée fictive de démonstration.',
            ],
        ] as $key => $attributes) {
            $clientKey = $attributes['client'];
            unset($attributes['client']);
            $attributes['client_id'] = $clients[$clientKey]->id;

            $patients[$key] = Patient::firstOrCreate(
                ['client_id' => $attributes['client_id'], 'nom' => $attributes['nom']],
                $attributes
            );
        }

        $firmes = [
            'Bayer' => Firme::where('nom', 'Bayer')->firstOrFail(),
            'Ceva' => Firme::where('nom', 'Ceva')->firstOrFail(),
            'Merial' => Firme::where('nom', 'Merial')->firstOrFail(),
        ];

        $medicaments = [];
        $catalogue = [
            'Amoxicilline 500mg' => ['firme' => 'Bayer', 'unite' => 'comprimé', 'contenance' => 1],
            'Céfalexine 250mg' => ['firme' => 'Ceva', 'unite' => 'comprimé', 'contenance' => 1],
            'Doxycycline 100mg' => ['firme' => 'Merial', 'unite' => 'comprimé', 'contenance' => 1],
        ];

        foreach ($catalogue as $nom => $metadata) {
            $medicament = Medicament::where('nom', $nom)->firstOrFail();
            $medicament->forceFill([
                'firme_id' => $medicament->firme_id ?? $firmes[$metadata['firme']]->id,
                'prix_acquisition' => $medicament->prix_acquisition ?? round((float) $medicament->prix_unitaire * 0.6),
            ])->save();

            DB::table('medicaments')
                ->where('id', $medicament->id)
                ->whereNull('unite_mesure')
                ->update([
                    'unite_mesure' => $metadata['unite'],
                    'contenance' => $metadata['contenance'],
                ]);

            $medicaments[$nom] = $medicament->fresh();
        }

        $medicamentDemo = Medicament::firstOrCreate(
            ['nom' => 'Solution de démonstration'],
            [
                'categorie' => 'Soin',
                'description' => 'Produit fictif pour les données de démonstration.',
                'stock' => 4,
                'stock_alerte' => 8,
                'date_expiration' => now()->addDays(18)->toDateString(),
                'prix_unitaire' => 4000,
                'firme_id' => $firmes['Ceva']->id,
                'prix_acquisition' => 2500,
            ]
        );
        DB::table('medicaments')
            ->where('id', $medicamentDemo->id)
            ->whereNull('unite_mesure')
            ->update(['unite_mesure' => 'flacon', 'contenance' => 1]);
        $medicaments[$medicamentDemo->nom] = $medicamentDemo->fresh();

        $consultations = [];
        foreach ([
            'nala' => ['patient' => 'nala', 'jours' => 0, 'type' => 'vaccination', 'montant' => 12500],
            'samba' => ['patient' => 'samba', 'jours' => 2, 'type' => 'controle', 'montant' => 15000],
            'mimi' => ['patient' => 'mimi', 'jours' => 7, 'type' => 'urgence', 'montant' => 25000],
            'rex' => ['patient' => 'rex', 'jours' => 15, 'type' => 'chirurgie', 'montant' => 45000],
            'luna' => ['patient' => 'luna', 'jours' => 24, 'type' => 'controle', 'montant' => 10000],
        ] as $key => $data) {
            $symptomes = 'Fiche fictive de démonstration - ' . $key;
            $consultations[$key] = Consultation::updateOrCreate(
                ['patient_id' => $patients[$data['patient']]->id, 'symptomes' => $symptomes],
                [
                    'date_consultation' => now()->subDays($data['jours'])->toDateString(),
                    'type_consultation' => $data['type'],
                    'symptomes' => $symptomes,
                    'diagnostic' => 'Résultat fictif de démonstration.',
                    'traitement' => 'Donnée de test, sans recommandation médicale.',
                    'montant' => $data['montant'],
                    'veterinaire_id' => $veterinaire->id,
                ]
            );
        }

        $factures = [];
        foreach ([
            'nala' => ['numero' => 'DEMO-' . now()->year . '-001', 'statut' => 'payee', 'mode' => 'wave', 'verse' => 12500, 'jours' => 0],
            'samba' => ['numero' => 'DEMO-' . now()->year . '-002', 'statut' => 'partielle', 'mode' => 'cash', 'verse' => 5000, 'jours' => 2],
            'mimi' => ['numero' => 'DEMO-' . now()->year . '-003', 'statut' => 'non_payee', 'mode' => 'mobile_money', 'verse' => 0, 'jours' => 7],
            'rex' => ['numero' => 'DEMO-' . now()->year . '-004', 'statut' => 'payee', 'mode' => 'orange_money', 'verse' => 45000, 'jours' => 15],
        ] as $key => $data) {
            $consultation = $consultations[$key];
            $factures[$key] = Facture::updateOrCreate(
                ['numero' => $data['numero']],
                [
                    'consultation_id' => $consultation->id,
                    'montant_total' => $consultation->montant,
                    'mode_paiement' => $data['mode'],
                    'statut' => $data['statut'],
                    'montant_verse' => $data['verse'],
                    'date_paiement' => $data['statut'] === 'payee' ? now()->subDays($data['jours']) : null,
                ]
            );
        }

        foreach ([
            ['facture' => 'nala', 'medicament' => 'Amoxicilline 500mg', 'quantite' => 2],
            ['facture' => 'samba', 'medicament' => 'Solution de démonstration', 'quantite' => 1],
            ['facture' => 'rex', 'medicament' => 'Céfalexine 250mg', 'quantite' => 1],
        ] as $itemData) {
            $medicament = $medicaments[$itemData['medicament']];
            FactureItem::updateOrCreate(
                ['facture_id' => $factures[$itemData['facture']]->id, 'nom' => $medicament->nom],
                [
                    'medicament_id' => $medicament->id,
                    'type' => 'medicament',
                    'quantite' => $itemData['quantite'],
                    'prix_unitaire_vente' => $medicament->prix_unitaire,
                    'prix_unitaire_achat' => $medicament->prix_acquisition ?? 0,
                    'notes' => 'Ligne fictive de démonstration.',
                ]
            );
        }

        foreach ([
            ['patient' => 'nala', 'medicament' => 'Amoxicilline 500mg', 'jours' => 0, 'quantite' => 1],
            ['patient' => 'luna', 'medicament' => 'Doxycycline 100mg', 'jours' => 3, 'quantite' => 1],
        ] as $data) {
            $observations = 'Ordonnance fictive de démonstration - ' . $data['patient'];
            $ordonnance = Ordonnance::updateOrCreate(
                ['patient_id' => $patients[$data['patient']]->id, 'observations' => $observations],
                [
                    'date_ordonnance' => now()->subDays($data['jours'])->toDateString(),
                    'prix' => $medicaments[$data['medicament']]->prix_unitaire,
                    'total_ordonnance' => $medicaments[$data['medicament']]->prix_unitaire * $data['quantite'],
                ]
            );

            $item = OrdonnanceItem::updateOrCreate(
                ['ordonnance_id' => $ordonnance->id, 'medicament_id' => $medicaments[$data['medicament']]->id],
                [
                    'dose_utilisee' => $data['quantite'],
                    'prix_vente_unitaire' => $medicaments[$data['medicament']]->prix_unitaire,
                    'instructions' => 'Ligne fictive de démonstration.',
                ]
            );
            $item->calculerMontants();
            $item->save();
        }

        MedicamentPrelevement::updateOrCreate(
            [
                'medicament_id' => $medicamentDemo->id,
                'motif' => 'Donnée fictive de démonstration - prélèvement terminé.',
            ],
            [
                'type_medicament' => 'liquide',
                'statut' => 'termine',
                'quantite' => 1,
                'prix_unitaire' => $medicamentDemo->prix_acquisition,
                'valeur_totale' => $medicamentDemo->prix_acquisition,
                'comptabilise_ca' => true,
                'date_comptabilisation' => now()->subDay(),
                'user_id' => $veterinaire->id,
            ]
        );

        StockTravailMedicament::firstOrCreate(
            ['medicament_id' => $medicamentDemo->id],
            ['quantite_disponible' => 2]
        );
    }
}
