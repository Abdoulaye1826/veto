@extends('layouts.app')

@section('title', 'Prélèvements de médicaments')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-box-arrow-down"></i>
        Prélèvements de médicaments
    </h1>
    <p class="page-subtitle">Transfert interne du stock central vers le stock de travail</p>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Erreur:</strong> {{ $errors->first() }}
    </div>
@endif

<!-- STATISTIQUES -->
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="bi bi-box-seam"></i>
        </div>
        <div class="stat-label">Total prélèvements</div>
        <div class="stat-value">{{ number_format($stats['total_prelevements']) }}</div>
    </div>
    
    
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="bi bi-cash-coin"></i>
        </div>
        <div class="stat-label">Valeur totale prélevée</div>
        <div class="stat-value">{{ number_format($stats['valeur_totale'], 0, ',', ' ') }} F</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="bi bi-calendar-day"></i>
        </div>
        <div class="stat-label">Prélèvements du jour</div>
        <div class="stat-value">{{ number_format($stats['prelevements_jour']) }}</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="bi bi-calendar-month"></i>
        </div>
        <div class="stat-label">Prélèvements du mois</div>
        <div class="stat-value">{{ number_format($stats['prelevements_mois']) }}</div>
    </div>
</div>

<!-- CONTENU PRINCIPAL -->
<div class="row g-4">
    <!-- FORMULAIRE -->
    <div class="col-lg-6">
        <div class="modern-card">
            <div class="card-header-custom">
                <strong>
                    <i class="bi bi-plus-circle-fill"></i>
                    Nouveau prelevement
                </strong>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('medicament-prelevements.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="medicament_id" class="form-label">
                            <i class="bi bi-capsule"></i>
                            Medicament
                        </label>
                        <select name="medicament_id" id="medicament_id" class="form-select" required>
                            <option value="">Selectionner...</option>
                            @foreach($medicaments as $medicament)
                                <option value="{{ $medicament->id }}" @selected(old('medicament_id') == $medicament->id)>
                                    {{ $medicament->nom }} | Central: {{ number_format((int)$medicament->stock, 0, ',', ' ') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="type_medicament" class="form-label">
                            <i class="bi bi-capsule-pill"></i>
                            Type medicament
                        </label>
                        <select name="type_medicament" id="type_medicament" class="form-select" required>
                            <option value="">Selectionner...</option>
                            <option value="comprime" @selected(old('type_medicament') === 'comprime')>Comprime</option>
                            <option value="liquide" @selected(old('type_medicament') === 'liquide')>Liquide</option>
                            <option value="sachet" @selected(old('type_medicament') === 'sachet')>Sachet</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Prelever
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- HISTORIQUE -->
    <div class="col-lg-6">
        <div class="modern-card">
            <div class="card-header-custom">
                <strong>
                    <i class="bi bi-clock-history"></i>
                    Historique des prelevements
                </strong>
            </div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th><i class="bi bi-capsule me-1"></i>Medicament</th>
                            <th class="text-center"><i class="bi bi-capsule-pill me-1"></i>Type</th>
                            <th class="text-end"><i class="bi bi-tag me-1"></i>P.U.</th>
                            <th class="text-center"><i class="bi bi-check2-circle me-1"></i>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prelevements as $prelevement)
                            <tr>
                                <td><strong>{{ $prelevement->medicament->nom ?? 'N/A' }}</strong></td>
                                <td class="text-center">
                                    {{
                                        $prelevement->type_medicament === 'liquide'
                                            ? 'Liquide'
                                            : ($prelevement->type_medicament === 'sachet' ? 'Sachet' : 'Comprime')
                                    }}
                                </td>
                                <td class="text-end">{{ number_format((float)$prelevement->prix_unitaire, 0, ',', ' ') }} F</td>
                                <td class="text-center">
                                    @if($prelevement->statut === 'termine')
                                        <span class="badge bg-success">Termine</span>
                                    @else
                                        <form action="{{ route('medicament-prelevements.terminer', $prelevement) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary">Terminer</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox"></i>
                                    <p class="mb-0 mt-2">Aucun prelevement enregistre</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($prelevements->hasPages())
                <div class="pagination-wrapper">
                    {{ $prelevements->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- TOP MEDICAMENTS -->
    <div class="col-12">
        <div class="modern-card compact-top-card">
            <div class="card-header-custom">
                <strong>
                    <i class="bi bi-trophy-fill"></i>
                    Medicaments les plus preleves
                </strong>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Medicament</th>
                            <th class="text-center">Operations</th>
                            <th class="text-end">Valeur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topMedicaments as $top)
                            <tr>
                                <td>
                                    <i class="bi bi-capsule me-2"></i>
                                    {{ $top->medicament->nom ?? 'N/A' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge-quantity">
                                        {{ number_format((float)$top->total_operations, 0, ',', ' ') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <span class="badge-value">
                                        {{ number_format((float)$top->valeur_totale, 0, ',', ' ') }} F
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">
                                    <i class="bi bi-inbox"></i>
                                    <p class="mb-0 mt-2">Aucune donnee</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection














