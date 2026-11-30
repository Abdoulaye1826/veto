@extends('layouts.app')

@section('title', 'Patients (animaux)')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-egg-fill"></i>
        Patients (animaux)
    </h1>
    <a href="{{ route('patients.create') }}" class="btn btn-add">
        <i class="bi bi-plus-circle-fill me-2"></i>
        Nouveau patient
    </a>
</div>

<!-- Statistiques rapides -->
<div class="stats-row">
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-egg-fill"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Total patients</h6>
            <div class="value">{{ $patients->total() }}</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-funnel-fill"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Résultats affichés</h6>
            <div class="value">{{ $patients->count() }}</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-filter-circle-fill"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Espèces différentes</h6>
            <div class="value">{{ count($especes) }}</div>
        </div>
    </div>
</div>

<!-- Filtres -->
<div class="filter-card">
    <form method="GET" class="row g-3">
        <div class="col-md-5">
            <label class="filter-label">
                <i class="bi bi-search me-1"></i>
                Rechercher
            </label>
            <input type="text" 
                   name="search" 
                   class="form-control" 
                   placeholder="Nom, espèce, race, propriétaire..." 
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <label class="filter-label">
                <i class="bi bi-filter-circle-fill me-1"></i>
                Espèce
            </label>
            <select name="espece" class="form-select">
                <option value="">Toutes les espèces</option>
                @foreach($especes as $e)
                    <option value="{{ $e }}" @selected(request('espece') === $e)>{{ $e }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="filter-label opacity-0">Actions</label>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-filter flex-grow-1">
                    <i class="bi bi-funnel-fill me-2"></i>
                    Filtrer
                </button>
                @if(request()->hasAny(['search', 'espece']))
                    <a href="{{ route('patients.index') }}" class="btn btn-reset">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Tableau des patients -->
<div class="data-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>
                        <i class="bi bi-egg-fill me-2"></i>
                        Animal
                    </th>
                    <th>
                        <i class="bi bi-tag-fill me-2"></i>
                        Espèce / Race
                    </th>
                    <th>
                        <i class="bi bi-person-fill me-2"></i>
                        Propriétaire
                    </th>
                    <th>
                        <i class="bi bi-hourglass-split me-2"></i>
                        Âge
                    </th>
                    <th>
                        <i class="bi bi-gender-ambiguous me-2"></i>
                        Sexe
                    </th>
                    <th width="180">
                        <i class="bi bi-gear-fill me-2"></i>
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $p)
                    <tr>
                        <td>
                            <div class="patient-name">
                                <i class="bi bi-egg-fried"></i>
                                {{ $p->nom }}
                            </div>
                        </td>
                        <td>
                            <div class="species-badge">
                                <i class="bi bi-tag-fill"></i>
                                {{ $p->espece }}
                            </div>
                            @if($p->race)
                            <div class="race-info">
                                <i class="bi bi-dot"></i>
                                {{ $p->race }}
                            </div>
                            @endif
                        </td>
                        <td>
                            <div class="owner-info">
                                <i class="bi bi-person-circle"></i>
                                <span>{{ $p->client->prenom }} {{ $p->client->nom }}</span>
                            </div>
                        </td>
                        <td>{{ $p->age ?? '-' }}</td>
                        <td>
                            @if($p->sexe === 'M')
                                <span class="sex-badge male">
                                    <i class="bi bi-gender-male"></i>
                                    Mâle
                                </span>
                            @elseif($p->sexe === 'F')
                                <span class="sex-badge female">
                                    <i class="bi bi-gender-female"></i>
                                    Femelle
                                </span>
                            @else
                                <span class="sex-badge unknown">
                                    <i class="bi bi-question-circle"></i>
                                    Non renseigné
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('patients.show', $p) }}" 
                                   class="btn btn-action btn-view" 
                                   title="Voir les détails">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="{{ route('patients.edit', $p) }}" 
                                   class="btn btn-action btn-edit" 
                                   title="Modifier">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('patients.destroy', $p) }}" 
                                      method="POST" 
                                      class="d-inline" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce patient ?');">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-action btn-delete" 
                                            title="Supprimer">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-0">
                            <div class="empty-state">
                                <i class="bi bi-egg"></i>
                                <h5>Aucun patient trouvé</h5>
                                <p>
                                    @if(request()->hasAny(['search', 'espece']))
                                        Aucun résultat ne correspond à vos critères de recherche
                                    @else
                                        Commencez par ajouter votre premier patient
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($patients->hasPages())
        <div class="pagination-wrapper">
            {{ $patients->links() }}
        </div>
    @endif
</div>
@endsection
