@extends('layouts.app')

@section('title', $firme->nom)

@section('content')


<div class="page-header">
    <div class="page-header-content">
        <div class="header-icon">
            <i class="bi bi-hospital"></i>
        </div>
        <h1>{{ $firme->nom }}</h1>
    </div>
    <a href="{{ route('firmes.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>
        Retour
    </a>
</div>

<!-- Informations Firme -->
<div class="row">
    <div class="col-md-8">
        <div class="info-card">
            <div class="info-header">
                <div class="info-title">
                    <i class="bi bi-info-circle"></i>
                    Informations générales
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="bi bi-hospital"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Nom de la firme</div>
                    <div class="info-value">{{ $firme->nom }}</div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Pays</div>
                    <div class="info-value">{{ $firme->pays ?? '-' }}</div>
                </div>
            </div>

            @if($firme->created_at)
                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-calendar"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Date création</div>
                        <div class="info-value">{{ $firme->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Statistiques -->
    <div class="col-md-4">
        <div class="info-card">
            <div class="info-header">
                <div class="info-title">
                    <i class="bi bi-bar-chart"></i>
                    Statistiques
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="bi bi-capsule"></i>
                </div>
                <div class="info-content">
                    <div class="info-label">Médicaments</div>
                    <div class="info-value">
                        {{ $firme->medicaments->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tableau Médicaments -->
<div class="medicaments-card">
    <div class="medicaments-header">
        <h5>
            <i class="bi bi-capsule-pill"></i>
            Médicaments fournis par cette firme
        </h5>
    </div>

    @if($firme->medicaments->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>
                            <i class="bi bi-capsule me-2"></i>
                            Nom
                        </th>
                        <th>
                            <i class="bi bi-tag me-2"></i>
                            Catégorie
                        </th>
                        <th>
                            <i class="bi bi-download me-2"></i>
                            Prix acquisition
                        </th>
                        <th>
                            <i class="bi bi-upload me-2"></i>
                            Prix vente
                        </th>
                        <th>
                            <i class="bi bi-box me-2"></i>
                            Stock
                        </th>
                        <th>
                            <i class="bi bi-exclamation me-2"></i>
                            Alerte
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($firme->medicaments as $medicament)
                        <tr>
                            <td>
                                <strong>{{ $medicament->nom }}</strong>
                            </td>
                            <td>
                                @if($medicament->categorie)
                                    <span class="badge-category">{{ $medicament->categorie }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($medicament->prix_acquisition)
                                    <span>
                                        {{ number_format($medicament->prix_acquisition, 0, ',', ' ') }} F
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span>
                                    {{ number_format($medicament->prix_unitaire, 0, ',', ' ') }} F
                                </span>
                            </td>
                            <td>
                                <span>
                                    {{ $medicament->stock }}
                                </span>
                            </td>
                            <td>
                                <span>
                                    {{ $medicament->stock_alerte }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <div class="empty-state-text">Aucun médicament</div>
            <small class="text-muted">Cette firme n'a pas encore de médicament associé</small>
        </div>
    @endif
</div>

@endsection
