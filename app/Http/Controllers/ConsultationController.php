<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationRequest;
use App\Http\Requests\UpdateConsultationRequest;
use App\Models\Consultation;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Consultation::with(['patient.client', 'veterinaire'])->latest('date_consultation');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('type_consultation', 'like', "%{$s}%")
                    ->orWhere('diagnostic', 'like', "%{$s}%")
                    ->orWhereHas('patient', fn ($q) => $q->where('nom', 'like', "%{$s}%")
                        ->orWhereHas('client', fn ($q2) => $q2->where('nom', 'like', "%{$s}%")->orWhere('prenom', 'like', "%{$s}%")));
            });
        }
        if ($request->filled('type_consultation')) {
            $query->where('type_consultation', $request->type_consultation);
        }
        if ($request->filled('date_debut')) {
            $query->where('date_consultation', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->where('date_consultation', '<=', $request->date_fin);
        }
        $consultations = $query->paginate(10)->withQueryString();
        return view('consultations.index', compact('consultations'));
    }

    public function create(): View
    {
        $patients = Patient::with('client')->orderBy('nom')->get();
        $veterinaires = User::whereHas('role', fn ($q) => $q->whereIn('slug', ['superadmin', 'veterinaire']))->orderBy('name')->get();
        return view('consultations.create', compact('patients', 'veterinaires'));
    }

    public function store(StoreConsultationRequest $request): RedirectResponse
    {
        Consultation::create($request->validated());
        return redirect()->route('consultations.index')->with('success', 'Consultation créée.');
    }

    public function show(Consultation $consultation): View
    {
        $consultation->load(['patient.client', 'veterinaire', 'facture']);
        return view('consultations.show', compact('consultation'));
    }

    public function edit(Consultation $consultation): View
    {
        $patients = Patient::with('client')->orderBy('nom')->get();
        $veterinaires = User::whereHas('role', fn ($q) => $q->whereIn('slug', ['superadmin', 'veterinaire']))->orderBy('name')->get();
        return view('consultations.edit', compact('consultation', 'patients', 'veterinaires'));
    }

    public function update(UpdateConsultationRequest $request, Consultation $consultation): RedirectResponse
    {
        $consultation->update($request->validated());
        return redirect()->route('consultations.index')->with('success', 'Consultation mise à jour.');
    }

    public function destroy(Consultation $consultation): RedirectResponse
    {
        $consultation->delete();
        return redirect()->route('consultations.index')->with('success', 'Consultation supprimée.');
    }
}
