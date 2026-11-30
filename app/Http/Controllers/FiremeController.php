<?php

namespace App\Http\Controllers;

use App\Models\Firme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FiremeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Firme::withCount('medicaments')->latest();
        
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('nom', 'like', "%{$s}%")
                  ->orWhere('pays', 'like', "%{$s}%");
        }
        
        $firmes = $query->paginate(15)->withQueryString();
        return view('firmes.index', compact('firmes'));
    }

    public function create(): View
    {
        return view('firmes.create');
    }

    public function show(Firme $firme): View
    {
        $firme->load('medicaments');
        return view('firmes.show', compact('firme'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:firmes,nom'],
            'pays' => ['nullable', 'string', 'max:100'],
        ]);

        Firme::create($validated);
        return redirect()->route('firmes.index')->with('success', 'Firme créée.');
    }

    public function edit(Firme $firme): View
    {
        return view('firmes.edit', compact('firme'));
    }

    public function update(Request $request, Firme $firme): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:firmes,nom,' . $firme->id],
            'pays' => ['nullable', 'string', 'max:100'],
        ]);

        $firme->update($validated);
        return redirect()->route('firmes.index')->with('success', 'Firme mise à jour.');
    }

    public function destroy(Firme $firme): RedirectResponse
    {
        if ($firme->medicaments()->exists()) {
            return redirect()->route('firmes.index')
                ->with('error', 'Impossible de supprimer cette firme car elle contient des médicaments.');
        }

        $firme->delete();
        return redirect()->route('firmes.index')->with('success', 'Firme supprimée.');
    }
}
