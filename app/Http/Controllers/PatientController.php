<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Client;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $query = Patient::with('client')->latest();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nom', 'like', "%{$s}%")
                    ->orWhere('espece', 'like', "%{$s}%")
                    ->orWhere('race', 'like', "%{$s}%")
                    ->orWhereHas('client', fn ($q) => $q->where('nom', 'like', "%{$s}%")->orWhere('prenom', 'like', "%{$s}%"));
            });
        }
        if ($request->filled('espece')) {
            $query->where('espece', $request->espece);
        }
        $patients = $query->paginate(15)->withQueryString();
        $especes = Patient::distinct()->pluck('espece');
        return view('patients.index', compact('patients', 'especes'));
    }

    public function create(): View
    {
        $clients = Client::orderBy('nom')->orderBy('prenom')->get();
        return view('patients.create', compact('clients'));
    }

    public function store(StorePatientRequest $request): RedirectResponse
    {
        Patient::create($request->validated());
        return redirect()->route('patients.index')->with('success', 'Patient créé.');
    }

    public function show(Patient $patient): View
    {
        $patient->load(['client', 'consultations.veterinaire']);
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient): View
    {
        $clients = Client::orderBy('nom')->orderBy('prenom')->get();
        return view('patients.edit', compact('patient', 'clients'));
    }

    public function update(UpdatePatientRequest $request, Patient $patient): RedirectResponse
    {
        $patient->update($request->validated());
        return redirect()->route('patients.index')->with('success', 'Patient mis à jour.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient supprimé.');
    }
}
