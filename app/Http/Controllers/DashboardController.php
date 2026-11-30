<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Services\FinancialReportingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService,
        private FinancialReportingService $financialService
    ) {}

    public function index(Request $request): View
    {
        $stats = $this->dashboardService->getStatsJournalieres();
        $stats['ca_journalier'] = $this->financialService->getCAJournalier();

        $caMensuel = $this->financialService->getCAMensuel();
        $repartitionTypes = $this->dashboardService->getRepartitionTypesConsultation();
        $repartitionRegions = $this->dashboardService->getRepartitionPatientsParRegion();
        $medicamentsExpiration = $this->dashboardService->getMedicamentsProcheExpiration(30);
        $medicamentsStockCritique = $this->dashboardService->getMedicamentsStockCritique();
        $caParJour = $this->financialService->getCaParJour(30);
        $totalFacturesImpayees = $this->financialService->getTotalFacturesImpayees();
        $valeurPrelevementsJour = $this->financialService->getValeurPrelevementsJournaliere();
        $valeurPrelevementsMois = $this->financialService->getValeurPrelevementsMensuelle();

        return view('dashboard', compact(
            'stats',
            'caMensuel',
            'repartitionTypes',
            'repartitionRegions',
            'medicamentsExpiration',
            'medicamentsStockCritique',
            'caParJour',
            'totalFacturesImpayees',
            'valeurPrelevementsJour',
            'valeurPrelevementsMois'
        ));
    }
}
