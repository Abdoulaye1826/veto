<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicamentRequest;
use App\Http\Requests\UpdateMedicamentRequest;
use App\Models\Firme;
use App\Models\Medicament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MedicamentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Medicament::query()->with('firme')->latest();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nom', 'like', "%{$s}%")
                    ->orWhere('categorie', 'like', "%{$s}%");
            });
        }
        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }
        if ($request->filled('firme_id')) {
            $query->where('firme_id', $request->firme_id);
        }
        if ($request->filled('expiration')) {
            if ($request->expiration === 'proche') {
                $query->whereNotNull('date_expiration')
                    ->where('date_expiration', '<=', now()->addDays(30));
            }
        }
        $medicaments = $query->paginate(15)->withQueryString();
        $categories = Medicament::whereNotNull('categorie')->distinct()->pluck('categorie');
        $firmes = Firme::orderBy('nom')->get();
        return view('medicaments.index', compact('medicaments', 'categories', 'firmes'));
    }

    public function create(): View
    {
        $firmes = Firme::orderBy('nom')->get();
        return view('medicaments.create', compact('firmes'));
    }

    public function store(StoreMedicamentRequest $request): RedirectResponse
    {
        Medicament::create($request->validated());
        return redirect()->route('medicaments.index')->with('success', 'Médicament créé.');
    }

    public function show(Medicament $medicament): View
    {
        return view('medicaments.show', compact('medicament'));
    }

    public function edit(Medicament $medicament): View
    {$firmes = Firme::orderBy('nom')->get();
        return view('medicaments.edit', compact('medicament', 'firmes'));
    }

    public function update(UpdateMedicamentRequest $request, Medicament $medicament): RedirectResponse
    {
        $medicament->update($request->validated());
        return redirect()->route('medicaments.index')->with('success', 'Médicament mis à jour.');
    }

    public function destroy(Medicament $medicament): RedirectResponse
    {
        $medicament->delete();
        return redirect()->route('medicaments.index')->with('success', 'Médicament supprimé.');
    }
}
