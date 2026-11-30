@extends('layouts.app')

@section('title', 'Utilisateurs')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-people-fill"></i>
        Utilisateurs
    </h1>
    <a href="{{ route('users.create') }}" class="btn btn-add">
        <i class="bi bi-person-plus-fill me-2"></i>
        Nouvel utilisateur
    </a>
</div>

<!-- Statistiques rapides -->
<div class="stats-row">
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-person-fill"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Total utilisateurs</h6>
            <div class="value">{{ $users->total() }}</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Actifs</h6>
            <div class="value">{{ $users->filter(fn($u) => $u->is_active)->count() }}</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-slash-circle"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Désactivés</h6>
            <div class="value">{{ $users->filter(fn($u) => !$u->is_active)->count() }}</div>
        </div>
    </div>
</div>

<!-- Recherche -->
<div class="search-card">
    <form method="GET">
        <div class="search-input-group">
            <input type="text" 
                   name="search" 
                   class="form-control" 
                   placeholder="🔍 Rechercher par nom ou email..." 
                   value="{{ request('search') }}">
            <button type="submit" class="btn">
                <i class="bi bi-search me-2"></i>
                Rechercher
            </button>
        </div>
    </form>
</div>

<!-- Tableau des utilisateurs -->
<div class="data-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>
                        <i class="bi bi-person-fill me-2"></i>
                        Utilisateur
                    </th>
                    <th>
                        <i class="bi bi-envelope-fill me-2"></i>
                        Email
                    </th>
                    <th>
                        <i class="bi bi-shield-fill me-2"></i>
                        Rôle
                    </th>
                    <th>
                        <i class="bi bi-toggle-on me-2"></i>
                        Statut
                    </th>
                    <th width="240">
                        <i class="bi bi-gear-fill me-2"></i>
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>
                            <div class="user-name">
                                <div class="user-avatar">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <span class="user-name-text">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="email-info">
                                <i class="bi bi-envelope"></i>
                                {{ $u->email }}
                            </div>
                        </td>
                        <td>
                            @php
                                $roleClass = 'veterinaire';
                                $roleIcon = 'person-badge';
                                if ($u->isSuperAdmin()) {
                                    $roleClass = 'super-admin';
                                    $roleIcon = 'shield-fill-check';
                                } elseif ($u->role && str_contains(strtolower($u->role->name), 'admin')) {
                                    $roleClass = 'admin';
                                    $roleIcon = 'shield-fill';
                                } elseif ($u->role && str_contains(strtolower($u->role->name), 'assistant')) {
                                    $roleClass = 'assistant';
                                    $roleIcon = 'person-check';
                                }
                            @endphp
                            <span class="role-badge {{ $roleClass }}">
                                <i class="bi bi-{{ $roleIcon }}"></i>
                                {{ $u->role->name ?? '-' }}
                            </span>
                        </td>
                        <td>
                            @if($u->is_active)
                                <span class="status-badge active">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Actif
                                </span>
                            @else
                                <span class="status-badge inactive">
                                    <i class="bi bi-x-circle-fill"></i>
                                    Désactivé
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('users.edit', $u) }}" 
                                   class="btn btn-action btn-edit" 
                                   title="Modifier">
                                    <i class="bi bi-pencil-fill"></i>
                                    Modifier
                                </a>
                                <form action="{{ route('users.toggle-active', $u) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    <button type="submit" 
                                            class="btn btn-action btn-toggle {{ !$u->is_active ? 'activate' : '' }}" 
                                            title="{{ $u->is_active ? 'Désactiver' : 'Activer' }}">
                                        <i class="bi bi-{{ $u->is_active ? 'toggle-off' : 'toggle-on' }}"></i>
                                        {{ $u->is_active ? 'Désactiver' : 'Activer' }}
                                    </button>
                                </form>
                                @if(!$u->isSuperAdmin() || \App\Models\User::where('role_id', $u->role_id)->count() > 1)
                                    <form action="{{ route('users.destroy', $u) }}" 
                                          method="POST" 
                                          class="d-inline" 
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-action btn-delete" 
                                                title="Supprimer">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-0">
                            <div class="empty-state">
                                <i class="bi bi-person-x"></i>
                                <h5>Aucun utilisateur trouvé</h5>
                                <p>
                                    @if(request('search'))
                                        Aucun résultat ne correspond à votre recherche
                                    @else
                                        Commencez par ajouter votre premier utilisateur
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($users->hasPages())
        <div class="pagination-wrapper">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection