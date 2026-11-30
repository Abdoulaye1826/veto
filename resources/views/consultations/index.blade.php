@extends('layouts.app')

@section('title', 'Consultations')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-clipboard-pulse"></i>
        Consultations
    </h1>
    <a href="{{ route('consultations.create') }}" class="btn btn-add">
        <i class="bi bi-plus-circle-fill me-2"></i>
        Nouvelle consultation
    </a>
</div>

<!-- Statistiques rapides -->
<div class="stats-row">
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-clipboard-pulse"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Total consultations</h6>
            <div class="value">{{ $consultations->total() }}</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-funnel-fill"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Résultats affichés</h6>
            <div class="value">{{ $consultations->count() }}</div>
        </div>
    </div>
</div>

<!-- Filtres -->
<div class="filter-card">
    <form method="GET" class="row g-3">
        <div class="col-md-3">
            <label class="filter-label">
                <i class="bi bi-search me-1"></i>
                Rechercher
            </label>
            <input type="text" 
                   name="search" 
                   class="form-control" 
                   placeholder="Patient, client, vétérinaire..." 
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <label class="filter-label">
                <i class="bi bi-tag-fill me-1"></i>
                Type
            </label>
            <input type="text"
                   name="type_consultation"
                   class="form-control"
                   placeholder="Tous les types"
                   value="{{ request('type_consultation') }}">
        </div>
        <div class="col-md-2">
            <label class="filter-label">
                <i class="bi bi-calendar-event me-1"></i>
                Du
            </label>
            <input type="date" 
                   name="date_debut" 
                   class="form-control" 
                   value="{{ request('date_debut') }}">
        </div>
        <div class="col-md-2">
            <label class="filter-label">
                <i class="bi bi-calendar-event me-1"></i>
                Au
            </label>
            <input type="date" 
                   name="date_fin" 
                   class="form-control" 
                   value="{{ request('date_fin') }}">
        </div>
        <div class="col-md-3">
            <label class="filter-label opacity-0">Actions</label>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-filter flex-grow-1">
                    <i class="bi bi-funnel-fill me-2"></i>
                    Filtrer
                </button>
                @if(request()->hasAny(['search', 'type_consultation', 'date_debut', 'date_fin']))
                    <a href="{{ route('consultations.index') }}" class="btn btn-reset">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Tableau des consultations -->
<div class="data-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>
                        <i class="bi bi-calendar-check me-2"></i>
                        Date
                    </th>
                    <th>
                        <i class="bi bi-tag-fill me-2"></i>
                        Type
                    </th>
                    <th>
                        <i class="bi bi-egg-fill me-2"></i>
                        Patient / Client
                    </th>
                    <th>
                        <i class="bi bi-person-badge me-2"></i>
                        Vétérinaire
                    </th>
                    <th>
                        <i class="bi bi-cash-coin me-2"></i>
                        Montant
                    </th>
                    <th width="200">
                        <i class="bi bi-gear-fill me-2"></i>
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultations as $c)
                    <tr>
                        <td>
                            <div class="date-badge">
                                <i class="bi bi-calendar-event"></i>
                                {{ $c->date_consultation->format('d/m/Y') }}
                            </div>
                        </td>
                        <td>
                            <span class="type-badge type-{{ strtolower($c->type_consultation) }}">
                                {{ $c->type_consultation }}
                            </span>
                        </td>
                        <td>
                            <div class="patient-info">
                                <div class="patient-name">
                                    <i class="bi bi-egg-fried"></i>
                                    {{ $c->patient->nom }}
                                </div>
                                <div class="client-name">
                                    <i class="bi bi-person-circle"></i>
                                    {{ $c->patient->client->nom_complet }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="vet-info">
                                <i class="bi bi-person-badge"></i>
                                <span>{{ $c->veterinaire->name }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="amount-badge">
                                <i class="bi bi-cash-coin"></i>
                                {{ number_format($c->montant, 0, ',', ' ') }} F
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('consultations.show', $c) }}" 
                                   class="btn btn-action btn-view" 
                                   title="Voir les détails">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="{{ route('consultations.edit', $c) }}" 
                                   class="btn btn-action btn-edit" 
                                   title="Modifier">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                @if(!$c->facture)
                                    <a href="{{ route('factures.create') }}?consultation_id={{ $c->id }}" 
                                       class="btn btn-action btn-invoice" 
                                       title="Créer une facture">
                                        <i class="bi bi-receipt me-1"></i>
                                        Facture
                                    </a>
                                @endif
                                <form action="{{ route('consultations.destroy', $c) }}" 
                                      method="POST" 
                                      class="d-inline" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette consultation ?');">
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
                                <i class="bi bi-clipboard-x"></i>
                                <h5>Aucune consultation trouvée</h5>
                                <p>
                                    @if(request()->hasAny(['search', 'type_consultation', 'date_debut', 'date_fin']))
                                        Aucun résultat ne correspond à vos critères de recherche
                                    @else
                                        Commencez par créer votre première consultation
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($consultations->hasPages())
        <div class="pagination-wrapper">
            {{ $consultations->links() }}
        </div>
    @endif
</div>
@endsection