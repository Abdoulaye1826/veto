<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Medicament;
use App\Models\Patient;
use App\Models\ordonnance;
use App\Models\facture;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RechercheController extends Controller
{
    public function index(Request $request): View
    {
        $results = [];
        $q = $request->get('q', '');
        if (strlen($q) >= 2) {
            $clients = Client::where('nom', 'like', "%{$q}%")
                ->orWhere('prenom', 'like', "%{$q}%")
                ->orWhere('telephone', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->limit(10)
                ->get();
            $patients = Patient::with('client')
                ->where('nom', 'like', "%{$q}%")
                ->orWhere('espece', 'like', "%{$q}%")
                ->orWhere('race', 'like', "%{$q}%")
                ->orWhereHas('client', fn ($qry) => $qry->where('nom', 'like', "%{$q}%")->orWhere('prenom', 'like', "%{$q}%"))
                ->limit(10)
                ->get();
            $medicaments = Medicament::where('nom', 'like', "%{$q}%")
                ->orWhere('categorie', 'like', "%{$q}%")
                ->limit(10)
                ->get();
            $ordonnances = \App\Models\Ordonnance::with(['patient.client'])
                ->whereHas('patient', fn ($qry) => $qry->where('nom', 'like', "%{$q}%")->orWhereHas('client', fn ($qry2) => $qry2->where('nom', 'like', "%{$q}%")->orWhere('prenom', 'like', "%{$q}%")))
                ->limit(10)
                ->get();
            $results = [
                'clients' => $clients,
                'patients' => $patients,
                'medicaments' => $medicaments,
                'ordonnances' => $ordonnances,
            ];
        }
        return view('recherche.index', compact('results', 'q'));
    }
}
