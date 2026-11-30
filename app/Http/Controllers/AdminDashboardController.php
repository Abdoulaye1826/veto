<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Medicament;
use App\Models\Ordonnance;
use App\Models\Patient;
use App\Services\FinancialReportingService;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(private FinancialReportingService $financialService)
    {
    }

    public function index(): View
    {
        // Vérifier que l'utilisateur est superadmin
        if (!auth()->user()?->isSuperAdmin()) {
            abort(403, 'Accès non autorisé');
        }

        // Indicateurs financiers
        $statsJournalieres = $this->financialService->getStatistiquesJournalieres();
        $statsMensuelles = $this->financialService->getStatistiquesMensuelles();
        $valeurMedicamentsAchetes = $this->financialService->getValeurTotaleMedicamentsAchetes();
        $valeurMedicamentsPrixVente = $this->financialService->getValeurTotaleMedicamentsPrixVente();
        $totalFacturesImpayees = $this->financialService->getTotalFacturesImpayees();
        $valeurPrelevementsJour = $this->financialService->getValeurPrelevementsJournaliere();
        $valeurPrelevementsMois = $this->financialService->getValeurPrelevementsMensuelle();

        // Indicateurs métier
        $consultationsAujourdHui = Consultation::whereDate('date_consultation', today())->count();
        $totalPatients = Patient::count();
        $medicamentsAlerte = Medicament::whereRaw('stock <= stock_alerte')->count();
        $totalOrdonnances = Ordonnance::count();

        // Données pour graphiques
        $caParJour = $this->financialService->getCaParJour(30);
        $topMedicamentsVendus = $this->financialService->getTopMedicamentsVendus(8);

        return view('admin.dashboard', compact(
            'statsJournalieres',
            'statsMensuelles',
            'valeurMedicamentsAchetes',
            'valeurMedicamentsPrixVente',
            'totalFacturesImpayees',
            'valeurPrelevementsJour',
            'valeurPrelevementsMois',
            'consultationsAujourdHui',
            'totalPatients',
            'medicamentsAlerte',
            'totalOrdonnances',
            'caParJour',
            'topMedicamentsVendus'
        ));
    }
}


