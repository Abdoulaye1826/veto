@extends('layouts.app')

@section('title', $medicament->nom)

@section('content')


<div class="page-header">
    <div class="page-header-content">
        <div class="med-avatar">
            <i class="bi bi-capsule-pill"></i>
        </div>
        <h1>{{ $medicament->nom }}</h1>
    </div>
    <div class="header-actions">
        <a href="{{ route('medicaments.edit', $medicament) }}" class="btn btn-edit">
            <i class="bi bi-pencil-fill me-2"></i>
            Modifier
        </a>
        <a href="{{ route('medicaments.index') }}" class="btn btn-back">
            <i class="bi bi-arrow-left me-2"></i>
            Retour
        </a>
    </div>
</div>

<div class="info-card">
    <div class="info-card-header">
        <h6>
            <i class="bi bi-clipboard-data"></i>
            Informations du médicament
        </h6>
    </div>
    <div class="info-card-body">
        <div class="info-item">
            <div class="info-icon">
                <i class="bi bi-tag-fill"></i>
            </div>
            <div class="info-content">
                <div class="info-label">Catégorie</div>
                <div class="info-value">
                    @if($medicament->categorie)
                        <span class="category-badge">
                            <i class="bi bi-tag"></i>
                            {{ $medicament->categorie }}
                        </span>
                    @else
                        <span class="text-muted">Non catégorisé</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="info-content">
                <div class="info-label">Stock disponible</div>
                <div class="info-value">
                    <div class="stock-info">
                        <span class="stock-value">{{ $medicament->stock }}</span>
                        @if($medicament->isStockCritique())
                            <span class="stock-badge critical">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                Critique (Seuil: {{ $medicament->stock_alerte }})
                            </span>
                        @elseif($medicament->stock <= ($medicament->stock_alerte * 1.5))
                            <span class="stock-badge low">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                Bas (Seuil: {{ $medicament->stock_alerte }})
                            </span>
                        @else
                            <span class="stock-badge good">
                                <i class="bi bi-check-circle-fill"></i>
                                Stock OK
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">
                <i class="bi bi-cash-coin"></i>
            </div>
            <div class="info-content">
                <div class="info-label">Prix unitaire</div>
                <div class="info-value">
                    <span class="price-badge">
                        <i class="bi bi-cash-stack"></i>
                        {{ number_format($medicament->prix_unitaire, 0, ',', ' ') }} F
                    </span>
                </div>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">
                <i class="bi bi-calendar-x"></i>
            </div>
            <div class="info-content">
                <div class="info-label">Date d'expiration</div>
                <div class="info-value">
                    @if($medicament->date_expiration)
                        @php
                            $expiryDays = now()->diffInDays($medicament->date_expiration, false);
                            $expiryClass = 'normal';
                            $expiryIcon = 'calendar-check';
                            if ($expiryDays < 0) {
                                $expiryClass = 'danger';
                                $expiryIcon = 'calendar-x';
                            } elseif ($expiryDays < 30) {
                                $expiryClass = 'warning';
                                $expiryIcon = 'calendar-event';
                            }
                        @endphp
                        <span class="expiry-date {{ $expiryClass }}">
                            <i class="bi bi-{{ $expiryIcon }}"></i>
                            {{ $medicament->date_expiration->format('d/m/Y') }}
                            @if($expiryDays < 0)
                                (Expiré)
                            @elseif($expiryDays < 30)
                                ({{ $expiryDays }}j restants)
                            @endif
                        </span>
                    @else
                        <span class="text-muted">Non renseignée</span>
                    @endif
                </div>
            </div>
        </div>

        @if($medicament->description)
            <div class="description-section">
                <div class="description-section-title">
                    <i class="bi bi-text-paragraph"></i>
                    Description
                </div>
                <div class="description-content">{{ $medicament->description }}</div>
            </div>
        @endif
    </div>
</div>
@endsection