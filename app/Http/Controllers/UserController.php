<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:superadmin');
    }

    public function index(Request $request): View
    {
        $query = User::with('role')->latest();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%");
            });
        }
        $users = $query->paginate(15)->withQueryString();
        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        $roles = Role::orderBy('name')->get();
        return view('users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['signature'], $data['cachet']);
        $data['password'] = Hash::make($data['password']);

        foreach (['signature' => 'signature_path', 'cachet' => 'cachet_path'] as $field => $pathField) {
            if ($request->hasFile($field)) {
                $data[$pathField] = $request->file($field)->storePublicly('veterinarians', 'public');
            }
        }

        User::create($data);
        return redirect()->route('users.index')->with('success', 'Utilisateur créé.');
    }

    public function show(User $user): View
    {
        $user->load('role');
        return view('users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $roles = Role::orderBy('name')->get();
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }
        unset($data['signature'], $data['cachet']);

        foreach (['signature' => 'signature_path', 'cachet' => 'cachet_path'] as $field => $pathField) {
            if ($request->hasFile($field)) {
                $data[$pathField] = $request->file($field)->storePublicly('veterinarians', 'public');
            }
        }

        $user->update($data);
        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->isSuperAdmin() && User::where('role_id', $user->role_id)->count() <= 1) {
            return back()->with('error', 'Impossible de supprimer le dernier SuperAdmin.');
        }
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé.');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activé' : 'désactivé';
        return back()->with('success', "Compte {$status}.");
    }
}
