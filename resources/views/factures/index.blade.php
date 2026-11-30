@extends('layouts.app')

@section('title', 'Factures')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-receipt-cutoff"></i>
        Factures
    </h1>
    <a href="{{ route('factures.create') }}" class="btn btn-add">
        <i class="bi bi-plus-circle-fill me-2"></i>
        Nouvelle facture
    </a>
</div>

<!-- Statistiques rapides -->
<div class="stats-row">
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-receipt"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Total factures</h6>
            <div class="value">{{ $factures->total() }}</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Payées</h6>
            <div class="value">{{ $factures->filter(fn($f) => $f->isPayee())->count() }}</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-hourglass-split"></i>
        </div>
        <div class="stat-mini-content">
            <h6>En attente</h6>
            <div class="value">{{ $factures->filter(fn($f) => !$f->isPayee())->count() }}</div>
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
                   placeholder="N° facture ou nom patient..." 
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <label class="filter-label">
                <i class="bi bi-check-circle me-1"></i>
                Statut
            </label>
            <select name="statut" class="form-select">
                <option value="">Tous les statuts</option>
                @foreach(\App\Models\Facture::statuts() as $k => $v)
                    <option value="{{ $k }}" @selected(request('statut') === $k)>{{ $v }}</option>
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
                @if(request()->hasAny(['search', 'statut']))
                    <a href="{{ route('factures.index') }}" class="btn btn-reset">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Tableau des factures -->
<div class="data-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>
                        <i class="bi bi-hash me-2"></i>
                        N° Facture
                    </th>
                    <th>
                        <i class="bi bi-clipboard-pulse me-2"></i>
                        Consultation / Patient
                    </th>
                    <th>
                        <i class="bi bi-cash-coin me-2"></i>
                        Montant
                    </th>
                    <th>
                        <i class="bi bi-credit-card me-2"></i>
                        Paiement
                    </th>
                    <th>
                        <i class="bi bi-check-circle me-2"></i>
                        Statut
                    </th>
                    <th width="220">
                        <i class="bi bi-gear-fill me-2"></i>
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($factures as $f)
                    <tr>
                        <td>
                            <div class="invoice-number">
                                <i class="bi bi-file-earmark-text"></i>
                                {{ $f->numero }}
                            </div>
                        </td>
                        <td>
                            <div class="consultation-info">
                                <div class="consultation-date">
                                    <i class="bi bi-calendar-event"></i>
                                    {{ $f->consultation->date_consultation->format('d/m/Y') }}
                                </div>
                                <div class="patient-name">
                                    <i class="bi bi-egg-fried"></i>
                                    {{ $f->consultation->patient->nom }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="amount-badge">
                                <i class="bi bi-cash-coin"></i>
                                {{ number_format($f->montant_total_avec_items, 0, ',', ' ') }} F
                            </div>
                        </td>
                        <td>
                            <div class="payment-method">
                                <i class="bi bi-{{ $f->mode_paiement === 'especes' ? 'cash-stack' : ($f->mode_paiement === 'carte' ? 'credit-card' : 'phone') }}"></i>
                                {{ \App\Models\Facture::modesPaiement()[$f->mode_paiement] ?? $f->mode_paiement }}
                            </div>
                        </td>
                        <td>
                            @php
                                $statusClass = 'unpaid';
                                $statusIcon = 'hourglass-split';
                                if ($f->statut === 'payee') {
                                    $statusClass = 'paid';
                                    $statusIcon = 'check-circle-fill';
                                } elseif ($f->statut === 'partielle') {
                                    $statusClass = 'partial';
                                    $statusIcon = 'exclamation-circle-fill';
                                }
                            @endphp
                            <span class="status-badge {{ $statusClass }}">
                                <i class="bi bi-{{ $statusIcon }}"></i>
                                {{ \App\Support\Documents\DocumentLabels::invoiceStatus($f->statut) }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('factures.show', $f) }}" 
                                   class="btn btn-action btn-view" 
                                   title="Voir les détails">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                @if(!$f->isIssued())
                                    <a href="{{ route('factures.edit', $f) }}"
                                       class="btn btn-action btn-edit"
                                       title="Modifier">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                @endif
                                @if(!$f->isPayee())
                                    <form action="{{ route('factures.marquer-payee', $f) }}" 
                                          method="POST" 
                                          class="d-inline">
                                        @csrf
                                        <button type="submit" 
                                                class="btn btn-action btn-mark-paid" 
                                                title="Marquer comme payée">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Payée
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-0">
                            <div class="empty-state">
                                <i class="bi bi-receipt"></i>
                                <h5>Aucune facture trouvée</h5>
                                <p>
                                    @if(request()->hasAny(['search', 'statut']))
                                        Aucun résultat ne correspond à vos critères de recherche
                                    @else
                                        Commencez par créer votre première facture
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($factures->hasPages())
        <div class="pagination-wrapper">
            {{ $factures->links() }}
        </div>
    @endif
</div>
@endsection

