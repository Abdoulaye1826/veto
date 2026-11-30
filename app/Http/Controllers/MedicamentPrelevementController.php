<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicamentPrelevementRequest;
use App\Models\Medicament;
use App\Models\MedicamentPrelevement;
use App\Services\MedicamentPrelevementService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MedicamentPrelevementController extends Controller
{
    public function index(): View
    {
        $medicaments = Medicament::query()
            ->with('stockTravail')
            ->orderBy('nom')
            ->get();

        $prelevements = MedicamentPrelevement::query()
            ->with(['medicament.stockTravail'])
            ->latest()
            ->paginate(15);

        $stats = [
            'total_prelevements' => MedicamentPrelevement::count(),
            'valeur_totale' => (int) MedicamentPrelevement::sum('valeur_totale'),
            'prelevements_jour' => MedicamentPrelevement::whereDate('created_at', today())->count(),
            'prelevements_mois' => MedicamentPrelevement::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count(),
        ];

        $topMedicaments = MedicamentPrelevement::query()
            ->selectRaw('medicament_id, COUNT(*) as total_operations, SUM(valeur_totale) as valeur_totale')
            ->with('medicament')
            ->groupBy('medicament_id')
            ->orderByDesc('total_operations')
            ->limit(5)
            ->get();

        return view('medicament_prelevements.index', compact('medicaments', 'prelevements', 'stats', 'topMedicaments'));
    }

    public function store(StoreMedicamentPrelevementRequest $request, MedicamentPrelevementService $service): RedirectResponse
    {
        $data = $request->validated();

        try {
            $service->effectuerPrelevement(
                (int) $data['medicament_id'],
                $data['type_medicament'],
                $data['motif'] ?? null,
                (int) $request->user()->id
            );
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['medicament_id' => $e->getMessage()]);
        }

        return redirect()->route('medicament-prelevements.index')->with('success', 'Prelevement enregistre avec succes.');
    }

    public function terminer(MedicamentPrelevement $prelevement): RedirectResponse
    {
        DB::transaction(function () use ($prelevement) {
            $locked = MedicamentPrelevement::query()
                ->whereKey($prelevement->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->statut === 'termine') {
                return;
            }

            $locked->statut = 'termine';
            $locked->comptabilise_ca = true;
            $locked->date_comptabilisation = now();
            $locked->save();
        });

        return redirect()
            ->route('medicament-prelevements.index')
            ->with('success', 'Prelevement termine et valeur ajoutee au chiffre d affaires.');
    }
}
