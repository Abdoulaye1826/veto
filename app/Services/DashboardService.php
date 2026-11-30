<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Consultation;
use App\Models\Facture;
use App\Models\Medicament;
use App\Models\Ordonnance;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getStatsJournalieres(?Carbon $date = null): array
    {
        $date = $date ?? now();
        $debut = $date->copy()->startOfDay();
        $fin = $date->copy()->endOfDay();

        $clientsCount = Client::whereBetween('created_at', [$debut, $fin])->count();
        $consultationsCount = Consultation::whereBetween('date_consultation', [$debut, $fin])->count();
        
        $caFactures = Facture::where('statut', 'payee')
            ->whereBetween('date_paiement', [$debut, $fin])
            ->sum('montant_total');
            
        $caOrdonnances = Ordonnance::whereNotNull('total_ordonnance')
            ->whereBetween('date_ordonnance', [$debut, $fin])
            ->sum('total_ordonnance');
            
        $caJournalier = $caFactures + $caOrdonnances;

        return [
            'clients_aujourd_hui' => $clientsCount,
            'consultations_aujourd_hui' => $consultationsCount,
            'ca_journalier' => $caJournalier,
        ];
    }

    public function getCaMensuel(?int $mois = null, ?int $annee = null): float
    {
        $mois = $mois ?? (int) now()->month;
        $annee = $annee ?? (int) now()->year;
        
        $caFactures = Facture::where('statut', 'payee')
            ->whereMonth('date_paiement', $mois)
            ->whereYear('date_paiement', $annee)
            ->sum('montant_total');
            
        $caOrdonnances = Ordonnance::whereNotNull('total_ordonnance')
            ->whereMonth('date_ordonnance', $mois)
            ->whereYear('date_ordonnance', $annee)
            ->sum('total_ordonnance');
            
        return (float) ($caFactures + $caOrdonnances);
    }

    public function getRepartitionTypesConsultation(?Carbon $debut = null, ?Carbon $fin = null): array
    {
        $debut = $debut ?? now()->startOfMonth();
        $fin = $fin ?? now()->endOfMonth();

        return Consultation::query()
            ->whereBetween('date_consultation', [$debut, $fin])
            ->select('type_consultation', DB::raw('count(*) as total'))
            ->groupBy('type_consultation')
            ->pluck('total', 'type_consultation')
            ->toArray();
    }

    public function getRepartitionPatientsParRegion(): array
    {
        return Patient::query()
            ->join('clients', 'patients.client_id', '=', 'clients.id')
            ->whereNotNull('clients.region')
            ->where('clients.region', '!=', '')
            ->select('clients.region', DB::raw('count(*) as total'))
            ->groupBy('clients.region')
            ->pluck('total', 'region')
            ->toArray();
    }

    public function getMedicamentsProcheExpiration(int $jours = 30): \Illuminate\Database\Eloquent\Collection
    {
        return Medicament::whereNotNull('date_expiration')
            ->where('date_expiration', '<=', now()->addDays($jours))
            ->orderBy('date_expiration')
            ->get();
    }

    public function getMedicamentsStockCritique(): \Illuminate\Database\Eloquent\Collection
    {
        return Medicament::with('firme')
            ->whereRaw('stock <= stock_alerte')
            ->orderBy('stock')
            ->get();
    }

    public function getCaParJour(int $jours = 30): array
    {
        $debut = now()->subDays($jours)->startOfDay();
        
        $caFactures = Facture::where('statut', 'payee')
            ->where('date_paiement', '>=', $debut)
            ->select(DB::raw('DATE(date_paiement) as date'), DB::raw('SUM(montant_total) as total'))
            ->groupBy('date')
            ->pluck('total', 'date');
            
        $caOrdonnances = Ordonnance::whereNotNull('total_ordonnance')
            ->where('date_ordonnance', '>=', $debut)
            ->select(DB::raw('DATE(date_ordonnance) as date'), DB::raw('SUM(total_ordonnance) as total'))
            ->groupBy('date')
            ->pluck('total', 'date');
            
        // Fusionner les deux collections
        $result = [];
        foreach (array_merge($caFactures->all(), $caOrdonnances->all()) as $date => $total) {
            if (isset($result[$date])) {
                $result[$date] += $total;
            } else {
                $result[$date] = $total;
            }
        }
        
        ksort($result);
        return $result;
    }
}
