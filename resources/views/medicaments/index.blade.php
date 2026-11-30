@extends('layouts.app')

@section('title', 'Médicaments')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-capsule-pill"></i>
        Médicaments
    </h1>
    <a href="{{ route('medicaments.create') }}" class="btn btn-add">
        <i class="bi bi-plus-circle-fill me-2"></i>
        Nouveau médicament
    </a>
</div>

<!-- Statistiques rapides -->
<div class="stats-row">
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-capsule"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Total médicaments</h6>
            <div class="value">{{ $medicaments->total() }}</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Stock critique</h6>
            <div class="value">{{ $medicaments->filter(fn($m) => $m->isStockCritique())->count() }}</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon">
            <i class="bi bi-tag-fill"></i>
        </div>
        <div class="stat-mini-content">
            <h6>Catégories</h6>
            <div class="value">{{ count($categories) }}</div>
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
                   placeholder="Nom ou catégorie..." 
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <label class="filter-label">
                <i class="bi bi-tag-fill me-1"></i>
                Catégorie
            </label>
            <select name="categorie" class="form-select">
                <option value="">Toutes catégories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('categorie') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="filter-label">
                <i class="bi bi-hospital me-1"></i>
                Firme
            </label>
            <select name="firme_id" class="form-select">
                <option value="">Toutes les firmes</option>
                @foreach($firmes as $firme)
                    <option value="{{ $firme->id }}" @selected((string) request('firme_id') === (string) $firme->id)>
                        {{ $firme->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="filter-label">
                <i class="bi bi-calendar-x me-1"></i>
                Expiration
            </label>
            <select name="expiration" class="form-select">
                <option value="">Tous</option>
                <option value="proche" @selected(request('expiration') === 'proche')>Expire &lt; 30j</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="filter-label opacity-0">Actions</label>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-filter flex-grow-1">
                    <i class="bi bi-funnel-fill me-2"></i>
                    Filtrer
                </button>
                @if(request()->hasAny(['search', 'categorie', 'firme_id', 'expiration']))
                    <a href="{{ route('medicaments.index') }}" class="btn btn-reset">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Tableau des médicaments -->
<div class="data-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>
                        <i class="bi bi-capsule-pill me-2"></i>
                        Nom
                    </th>
                    <th>
                        <i class="bi bi-tag-fill me-2"></i>
                        Catégorie
                    </th>
                    <th>
                        <i class="bi bi-hospital me-2"></i>
                        Firme
                    </th>
                    <th>
                        <i class="bi bi-box-seam me-2"></i>
                        Stock
                    </th>
                    <th>
                        <i class="bi bi-cash-coin me-2"></i>
                        Prix unitaire
                    </th>
                    <th>
                        <i class="bi bi-calendar-x me-2"></i>
                        Expiration
                    </th>
                    <th width="180">
                        <i class="bi bi-gear-fill me-2"></i>
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($medicaments as $m)
                    @php
                        $rowClass = '';
                        if ($m->isStockCritique()) {
                            $rowClass = 'row-alert';
                        }
                        $expiryDays = $m->date_expiration ? now()->diffInDays($m->date_expiration, false) : null;
                        if ($expiryDays !== null && $expiryDays < 30 && $expiryDays >= 0) {
                            $rowClass = 'row-warning';
                        }
                    @endphp
                    <tr class="{{ $rowClass }}">
                        <td>
                            <div class="med-name">
                                <i class="bi bi-capsule"></i>
                                {{ $m->nom }}
                            </div>
                        </td>
                        <td>
                            @if($m->categorie)
                                <div class="category-badge">
                                    <i class="bi bi-tag"></i>
                                    {{ $m->categorie }}
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($m->firme)
                                <div class="category-badge">
                                    <i class="bi bi-hospital"></i>
                                    {{ $m->firme->nom }}
                                </div>
                            @else
                                <span class="text-muted text-center d-block">Non renseignée</span>
                            @endif
                        </td>
                        <td>
                            <div class="stock-info">
                                <span class="stock-value">{{ $m->stock }}</span>
                                @if($m->isStockCritique())
                                    <span class="stock-badge critical">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                        Critique
                                    </span>
                                @elseif($m->stock <= ($m->stock_alerte * 1.5))
                                    <span class="stock-badge low">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        Bas
                                    </span>
                                @else
                                    <span class="stock-badge good">
                                        <i class="bi bi-check-circle-fill"></i>
                                        OK
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="price-badge">
                                <i class="bi bi-cash-coin"></i>
                                {{ number_format($m->prix_unitaire, 0, ',', ' ') }} F
                            </div>
                        </td>
                        <td>
                            @if($m->date_expiration)
                                @php
                                    $expiryClass = 'normal';
                                    if ($expiryDays !== null) {
                                        if ($expiryDays < 0) {
                                            $expiryClass = 'danger';
                                        } elseif ($expiryDays < 30) {
                                            $expiryClass = 'warning';
                                        }
                                    }
                                @endphp
                                <div class="expiry-date {{ $expiryClass }}">
                                    <i class="bi bi-calendar-event"></i>
                                    {{ $m->date_expiration->format('d/m/Y') }}
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('medicaments.show', $m) }}" 
                                   class="btn btn-action btn-view" 
                                   title="Voir les détails">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="{{ route('medicaments.edit', $m) }}" 
                                   class="btn btn-action btn-edit" 
                                   title="Modifier">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('medicaments.destroy', $m) }}" 
                                      method="POST" 
                                      class="d-inline" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce médicament ?');">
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
                                <i class="bi bi-capsule"></i>
                                <h5>Aucun médicament trouvé</h5>
                                <p>
                                    @if(request()->hasAny(['search', 'categorie', 'expiration']))
                                        Aucun résultat ne correspond à vos critères de recherche
                                    @else
                                        Commencez par ajouter votre premier médicament
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($medicaments->hasPages())
        <div class="pagination-wrapper">
            {{ $medicaments->links() }}
        </div>
    @endif
</div>
@endsection