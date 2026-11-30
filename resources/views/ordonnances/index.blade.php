@extends('layouts.app')

@section('title', 'Ordonnances')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-prescription2"></i>
        Ordonnances
    </h1>
    <a href="{{ route('ordonnances.create') }}" class="btn btn-add">
        <i class="bi bi-plus-circle-fill me-2"></i>
        Nouvelle ordonnance
    </a>
</div>

<!-- Statistiques rapides -->
<div class="stats-row">
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-prescription2"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Total ordonnances</h6>
            <div class="value">{{ $ordonnances->total() }}</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-calendar-event"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Ce mois</h6>
            <div class="value">{{ $ordonnances->where('date_ordonnance', '>=', now()->startOfMonth())->count() }}</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-funnel"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Résultats affichés</h6>
            <div class="value">{{ $ordonnances->count() }}</div>
        </div>
    </div>
</div>

<!-- Filtres -->
<div class="filter-card">
    <form method="GET" action="{{ route('ordonnances.index') }}" class="row g-3">
        <div class="col-md-5">
            <label class="filter-label">
                <i class="bi bi-search me-1"></i>
                Rechercher
            </label>
            <input type="text" 
                   name="search" 
                   class="form-control" 
                   placeholder="Patient, propriétaire..." 
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <label class="filter-label">
                <i class="bi bi-calendar-event me-1"></i>
                Date de début
            </label>
            <input type="date" 
                   name="date_debut" 
                   class="form-control" 
                   value="{{ request('date_debut') }}">
        </div>
        <div class="col-md-4">
            <label class="filter-label">
                <i class="bi bi-calendar-check me-1"></i>
                Date de fin
            </label>
            <input type="date" 
                   name="date_fin" 
                   class="form-control" 
                   value="{{ request('date_fin') }}">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-filter">
                <i class="bi bi-funnel-fill me-2"></i>
                Filtrer
            </button>
            @if(request()->hasAny(['search', 'date_debut', 'date_fin']))
                <a href="{{ route('ordonnances.index') }}" class="btn btn-reset">
                    <i class="bi bi-x-circle-fill me-2"></i>
                    Réinitialiser
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Tableau des ordonnances -->
<div class="data-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>
                        <i class="bi bi-hash me-2"></i>
                        N° Ordonnance
                    </th>
                    <th>
                        <i class="bi bi-egg-fill me-2"></i>
                        Patient / Propriétaire
                    </th>
                    <th>
                        <i class="bi bi-calendar-event me-2"></i>
                        Date
                    </th>
                    <th>
                        <i class="bi bi-tag-fill me-2"></i>
                        Espèce
                    </th>
                    <th>
                        <i class="bi bi-clipboard-pulse me-2"></i>
                        Observations
                    </th>
                    <th width="140">
                        <i class="bi bi-gear-fill me-2"></i>
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($ordonnances as $ordonnance)
                    <tr>
                        <td>
                            <div class="prescription-number">
                                <i class="bi bi-file-earmark-medical"></i>
                                #{{ $ordonnance->id }}
                            </div>
                        </td>
                        <td>
                            <div class="patient-info">
                                <div class="patient-name">
                                    <i class="bi bi-egg-fried"></i>
                                    {{ $ordonnance->patient->nom }}
                                </div>
                                <div class="owner-name">
                                    <i class="bi bi-person-circle"></i>
                                    {{ $ordonnance->patient->client->nom_complet }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="date-badge">
                                <i class="bi bi-calendar-check"></i>
                                {{ $ordonnance->date_ordonnance->format('d/m/Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="species-badge">
                                <i class="bi bi-tag"></i>
                                {{ $ordonnance->patient->espece }}
                            </div>
                        </td>
                        <td>
                            @if($ordonnance->observations)
                                <div class="observations-preview" 
                                     title="{{ $ordonnance->observations }}">
                                    <i class="bi bi-file-text"></i>
                                    {{ Str::limit($ordonnance->observations, 30) }}
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('ordonnances.show', $ordonnance) }}" 
                                   class="btn btn-action btn-view" 
                                   title="Voir les détails">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="{{ route('ordonnances.edit', $ordonnance) }}" 
                                   class="btn btn-action btn-edit" 
                                   title="Modifier">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('ordonnances.destroy', $ordonnance) }}" 
                                      method="POST" 
                                      class="d-inline" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette ordonnance ?');">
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
                                <i class="bi bi-prescription2"></i>
                                <h5>Aucune ordonnance trouvée</h5>
                                <p>
                                    @if(request()->hasAny(['search', 'date_debut', 'date_fin']))
                                        Aucun résultat ne correspond à vos critères de recherche
                                    @else
                                        Commencez par créer votre première ordonnance
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($ordonnances->hasPages())
        <div class="pagination-wrapper">
            {{ $ordonnances->links() }}
        </div>
    @endif
</div>
@endsection