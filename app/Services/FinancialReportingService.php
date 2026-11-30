<?php

namespace App\Services;

use App\Models\Facture;
use App\Models\FactureItem;
use App\Models\Medicament;
use App\Models\MedicamentPrelevement;
use App\Models\Ordonnance;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FinancialReportingService
{
    private function sumFacturesBase(Carbon $debut, Carbon $fin): float
    {
        return (float) Facture::where('statut', 'payee')
            ->whereBetween('date_paiement', [$debut, $fin])
            ->sum('montant_total');
    }

    private function sumFacturesItems(Carbon $debut, Carbon $fin): float
    {
        return (float) FactureItem::join('factures', 'facture_items.facture_id', '=', 'factures.id')
            ->where('factures.statut', 'payee')
            ->whereBetween('factures.date_paiement', [$debut, $fin])
            ->sum('facture_items.total');
    }

    private function sumFacturesAvecItems(Carbon $debut, Carbon $fin): float
    {
        return $this->sumFacturesBase($debut, $fin) + $this->sumFacturesItems($debut, $fin);
    }

    private function sumPrelevementsComptabilises(Carbon $debut, Carbon $fin): float
    {
        return (float) MedicamentPrelevement::query()
            ->where('comptabilise_ca', true)
            ->whereNotNull('date_comptabilisation')
            ->whereBetween('date_comptabilisation', [$debut, $fin])
            ->sum('valeur_totale');
    }

    public function getCAJournalier(?Carbon $date = null): float
    {
        $date = $date ?? now();
        $debut = $date->copy()->startOfDay();
        $fin = $date->copy()->endOfDay();

        $caFactures = $this->sumFacturesAvecItems($debut, $fin);
        $caOrdonnances = (float) Ordonnance::whereNotNull('total_ordonnance')
            ->whereBetween('date_ordonnance', [$debut, $fin])
            ->sum('total_ordonnance');
        $caPrelevementsTermines = $this->sumPrelevementsComptabilises($debut, $fin);

        return (float) ($caFactures + $caOrdonnances + $caPrelevementsTermines);
    }

    public function getCAMensuel(?int $mois = null, ?int $annee = null): float
    {
        $mois = $mois ?? (int) now()->month;
        $annee = $annee ?? (int) now()->year;

        $debut = Carbon::create($annee, $mois, 1)->startOfMonth();
        $fin = Carbon::create($annee, $mois, 1)->endOfMonth();

        $caFactures = $this->sumFacturesAvecItems($debut, $fin);
        $caOrdonnances = (float) Ordonnance::whereNotNull('total_ordonnance')
            ->whereBetween('date_ordonnance', [$debut, $fin])
            ->sum('total_ordonnance');
        $caPrelevementsTermines = $this->sumPrelevementsComptabilises($debut, $fin);

        return (float) ($caFactures + $caOrdonnances + $caPrelevementsTermines);
    }

    public function getBenefice(?Carbon $date = null): float
    {
        $date = $date ?? now();
        return $this->getBeneficeSurFactures($date->copy()->startOfDay(), $date->copy()->endOfDay());
    }

    public function getBeneficeMensuel(?int $mois = null, ?int $annee = null): float
    {
        $mois = $mois ?? (int) now()->month;
        $annee = $annee ?? (int) now()->year;

        $debut = Carbon::create($annee, $mois, 1)->startOfMonth();
        $fin = Carbon::create($annee, $mois, 1)->endOfMonth();

        return $this->getBeneficeSurFactures($debut, $fin);
    }

    private function getBeneficeSurFactures(Carbon $debut, Carbon $fin): float
    {
        return (float) FactureItem::query()
            ->join('factures', 'facture_items.facture_id', '=', 'factures.id')
            ->where('factures.statut', 'payee')
            ->whereBetween('factures.date_paiement', [$debut, $fin])
            ->whereNotNull('facture_items.medicament_id')
            ->selectRaw('SUM((COALESCE(facture_items.prix_unitaire_vente, 0) - COALESCE(facture_items.prix_unitaire_achat, 0)) * COALESCE(facture_items.quantite, 0)) as total')
            ->value('total') ?? 0.0;
    }

    public function getCoutMedicamentsVendus(?Carbon $date = null): float
    {
        $date = $date ?? now();
        return $this->getCoutMedicamentsSurPeriode($date->copy()->startOfDay(), $date->copy()->endOfDay());
    }

    public function getCoutMedicamentsVendusMensuel(?int $mois = null, ?int $annee = null): float
    {
        $mois = $mois ?? (int) now()->month;
        $annee = $annee ?? (int) now()->year;

        $debut = Carbon::create($annee, $mois, 1)->startOfMonth();
        $fin = Carbon::create($annee, $mois, 1)->endOfMonth();

        return $this->getCoutMedicamentsSurPeriode($debut, $fin);
    }

    private function getCoutMedicamentsSurPeriode(Carbon $debut, Carbon $fin): float
    {
        return (float) FactureItem::query()
            ->join('factures', 'facture_items.facture_id', '=', 'factures.id')
            ->where('factures.statut', 'payee')
            ->whereBetween('factures.date_paiement', [$debut, $fin])
            ->whereNotNull('facture_items.medicament_id')
            ->selectRaw('SUM(COALESCE(facture_items.prix_unitaire_achat, 0) * COALESCE(facture_items.quantite, 0)) as total')
            ->value('total') ?? 0.0;
    }

    public function getCAMedicaments(?Carbon $date = null): float
    {
        $date = $date ?? now();
        return $this->getCAMedicamentsSurPeriode($date->copy()->startOfDay(), $date->copy()->endOfDay());
    }

    public function getCAMedicamentsMensuel(?int $mois = null, ?int $annee = null): float
    {
        $mois = $mois ?? (int) now()->month;
        $annee = $annee ?? (int) now()->year;

        $debut = Carbon::create($annee, $mois, 1)->startOfMonth();
        $fin = Carbon::create($annee, $mois, 1)->endOfMonth();

        return $this->getCAMedicamentsSurPeriode($debut, $fin);
    }

    private function getCAMedicamentsSurPeriode(Carbon $debut, Carbon $fin): float
    {
        return (float) FactureItem::query()
            ->join('factures', 'facture_items.facture_id', '=', 'factures.id')
            ->where('factures.statut', 'payee')
            ->whereBetween('factures.date_paiement', [$debut, $fin])
            ->whereNotNull('facture_items.medicament_id')
            ->sum('facture_items.total');
    }

    public function getMargeMedicamentsPourcentage(?Carbon $date = null): float
    {
        $ca = $this->getCAMedicaments($date);

        if ($ca <= 0) {
            return 0.0;
        }

        $benefice = $this->getBenefice($date);
        return (float) (($benefice / $ca) * 100);
    }

    public function getMargeMedicamentsPourcentageMensuelle(?int $mois = null, ?int $annee = null): float
    {
        $ca = $this->getCAMedicamentsMensuel($mois, $annee);

        if ($ca <= 0) {
            return 0.0;
        }

        $benefice = $this->getBeneficeMensuel($mois, $annee);
        return (float) (($benefice / $ca) * 100);
    }

    public function getStatistiquesJournalieres(?Carbon $date = null): array
    {
        $date = $date ?? now();

        return [
            'ca_journalier' => $this->getCAJournalier($date),
            'benefice_journalier' => $this->getBenefice($date),
            'cout_medicaments_vendus' => $this->getCoutMedicamentsVendus($date),
            'ca_medicaments' => $this->getCAMedicaments($date),
            'marge_medicaments_pourcentage' => $this->getMargeMedicamentsPourcentage($date),
        ];
    }

    public function getStatistiquesMensuelles(?int $mois = null, ?int $annee = null): array
    {
        $mois = $mois ?? (int) now()->month;
        $annee = $annee ?? (int) now()->year;

        return [
            'ca_mensuel' => $this->getCAMensuel($mois, $annee),
            'benefice_mensuel' => $this->getBeneficeMensuel($mois, $annee),
            'cout_medicaments_vendus' => $this->getCoutMedicamentsVendusMensuel($mois, $annee),
            'ca_medicaments' => $this->getCAMedicamentsMensuel($mois, $annee),
            'marge_medicaments_pourcentage' => $this->getMargeMedicamentsPourcentageMensuelle($mois, $annee),
        ];
    }

    public function getCaParJour(int $jours = 30): array
    {
        $result = [];
        $dateDebut = now()->subDays($jours - 1)->startOfDay();

        for ($i = 0; $i < $jours; $i++) {
            $date = $dateDebut->copy()->addDays($i);
            $result[$date->toDateString()] = $this->getCAJournalier($date);
        }

        return $result;
    }

    public function getValeurTotaleMedicamentsAchetes(): float
    {
        return (float) Medicament::query()
            ->select(DB::raw('SUM(COALESCE(prix_acquisition, 0) * COALESCE(stock, 0)) as total'))
            ->value('total') ?? 0.0;
    }

    public function getValeurTotaleMedicamentsPrixVente(): float
    {
        return (float) Medicament::query()
            ->select(DB::raw('SUM(COALESCE(prix_unitaire, 0) * COALESCE(stock, 0)) as total'))
            ->value('total') ?? 0.0;
    }

    public function getTotalFacturesImpayees(): float
    {
        $statutsImpayes = ['non_payee', 'partielle'];

        $baseEtVerse = Facture::query()
            ->whereIn('statut', $statutsImpayes)
            ->selectRaw('SUM(COALESCE(montant_total, 0)) as base_total')
            ->selectRaw('SUM(COALESCE(montant_verse, 0)) as verse_total')
            ->first();

        $items = (float) FactureItem::query()
            ->join('factures', 'facture_items.facture_id', '=', 'factures.id')
            ->whereIn('factures.statut', $statutsImpayes)
            ->sum('facture_items.total');

        $baseTotal = (float) ($baseEtVerse?->base_total ?? 0);
        $verseTotal = (float) ($baseEtVerse?->verse_total ?? 0);

        return max(0, ($baseTotal + $items) - $verseTotal);
    }

    public function getTopMedicamentsVendus(int $limit = 10): array
    {
        $ventesFactures = FactureItem::query()
            ->join('factures', 'facture_items.facture_id', '=', 'factures.id')
            ->leftJoin('medicaments', 'facture_items.medicament_id', '=', 'medicaments.id')
            ->where('factures.statut', 'payee')
            ->selectRaw('facture_items.medicament_id as medicament_id')
            ->selectRaw('COALESCE(medicaments.nom, facture_items.nom) as nom')
            ->selectRaw('SUM(COALESCE(facture_items.quantite, 0)) as quantite')
            ->groupBy('facture_items.medicament_id', 'medicaments.nom', 'facture_items.nom')
            ->get();

        $ventesOrdonnances = \App\Models\OrdonnanceItem::query()
            ->join('medicaments', 'ordonnance_items.medicament_id', '=', 'medicaments.id')
            ->selectRaw('ordonnance_items.medicament_id as medicament_id')
            ->selectRaw('medicaments.nom as nom')
            ->selectRaw('SUM(COALESCE(ordonnance_items.dose_utilisee, 0)) as quantite')
            ->groupBy('ordonnance_items.medicament_id', 'medicaments.nom')
            ->get();

        $top = [];

        foreach ($ventesFactures as $vente) {
            $key = (string) ($vente->medicament_id ?? ('facture_' . $vente->nom));
            if (!isset($top[$key])) {
                $top[$key] = [
                    'nom' => (string) $vente->nom,
                    'quantite' => 0.0,
                ];
            }
            $top[$key]['quantite'] += (float) $vente->quantite;
        }

        foreach ($ventesOrdonnances as $vente) {
            $key = (string) ($vente->medicament_id ?? ('ordonnance_' . $vente->nom));
            if (!isset($top[$key])) {
                $top[$key] = [
                    'nom' => (string) $vente->nom,
                    'quantite' => 0.0,
                ];
            }
            $top[$key]['quantite'] += (float) $vente->quantite;
        }

        uasort($top, fn ($a, $b) => $b['quantite'] <=> $a['quantite']);

        return array_values(array_slice($top, 0, $limit));
    }

    public function getValeurPrelevementsJournaliere(?Carbon $date = null): float
    {
        $date = $date ?? now();
        $debut = $date->copy()->startOfDay();
        $fin = $date->copy()->endOfDay();

        return (float) MedicamentPrelevement::query()
            ->where('comptabilise_ca', true)
            ->whereNotNull('date_comptabilisation')
            ->whereBetween('date_comptabilisation', [$debut, $fin])
            ->sum('valeur_totale');
    }

    public function getValeurPrelevementsMensuelle(?int $mois = null, ?int $annee = null): float
    {
        $mois = $mois ?? (int) now()->month;
        $annee = $annee ?? (int) now()->year;

        return (float) MedicamentPrelevement::query()
            ->where('comptabilise_ca', true)
            ->whereNotNull('date_comptabilisation')
            ->whereYear('date_comptabilisation', $annee)
            ->whereMonth('date_comptabilisation', $mois)
            ->sum('valeur_totale');
    }
}
