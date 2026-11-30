@extends('layouts.app')

@section('title', 'Consultation du ' . $consultation->date_consultation->format('d/m/Y'))

@section('content')


<div class="page-header">
    <div class="page-header-content">
        <div class="consult-icon">
            <i class="bi bi-clipboard-pulse"></i>
        </div>
        <h1>Consultation du {{ $consultation->date_consultation->format('d/m/Y') }}</h1>
    </div>
    <div class="header-actions">
        <a href="{{ route('consultations.edit', $consultation) }}" class="btn btn-edit">
            <i class="bi bi-pencil-fill me-2"></i>
            Modifier
        </a>
        @if(!$consultation->facture)
            <a href="{{ route('factures.create') }}?consultation_id={{ $consultation->id }}" class="btn btn-invoice">
                <i class="bi bi-receipt me-2"></i>
                Créer facture
            </a>
        @else
            <a href="{{ route('factures.show', $consultation->facture) }}" class="btn btn-view-invoice">
                <i class="bi bi-receipt-cutoff me-2"></i>
                Voir facture
            </a>
        @endif
        <a href="{{ route('consultations.index') }}" class="btn btn-back">
            <i class="bi bi-arrow-left me-2"></i>
            Retour
        </a>
    </div>
</div>

<div class="row">
    <!-- Détails de la consultation -->
    <div class="col-md-8">
        <div class="info-card">
            <div class="info-card-header">
                <h6>
                    <i class="bi bi-clipboard-data"></i>
                    Détails de la consultation
                </h6>
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-tag-fill"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Type de consultation</div>
                        <div class="info-value">
                            <span class="type-badge">{{ $consultation->type_consultation }}</span>
                        </div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-egg-fill"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Patient</div>
                        <div class="info-value">
                            <a href="{{ route('patients.show', $consultation->patient) }}">
                                {{ $consultation->patient->nom }}
                            </a>
                            <span class="text-muted"> ({{ $consultation->patient->client->nom_complet }})</span>
                        </div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Vétérinaire</div>
                        <div class="info-value">{{ $consultation->veterinaire->name }}</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Montant</div>
                        <div class="info-value">
                            <span class="amount-badge">
                                <i class="bi bi-cash-stack"></i>
                                {{ number_format($consultation->montant, 0, ',', ' ') }} F
                            </span>
                        </div>
                    </div>
                </div>

                @if($consultation->temperature || $consultation->frequence_cardiaque)
                    <div class="medical-section">
                        <div class="medical-section-title">
                            <i class="bi bi-heart-pulse"></i>
                            Signes vitaux
                        </div>
                        <div class="row g-2">
                            @if($consultation->temperature)
                                <div class="col-md-6">
                                    <div class="vital-sign">
                                        <small class="text-muted">Température</small>
                                        <div>
                                            {{ number_format($consultation->temperature, 1, ',', '') }} °C
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if($consultation->frequence_cardiaque)
                                <div class="col-md-6">
                                    <div class="vital-sign">
                                        <small class="text-muted">Fréquence cardiaque</small>
                                        <div>
                                            {{ $consultation->frequence_cardiaque }} bpm
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                @if($consultation->symptomes)
                    <div class="medical-section">
                        <div class="medical-section-title">
                            <i class="bi bi-thermometer-half"></i>
                            Symptômes
                        </div>
                        <div class="medical-content">{{ $consultation->symptomes }}</div>
                    </div>
                @endif

                @if($consultation->diagnostic)
                    <div class="medical-section">
                        <div class="medical-section-title">
                            <i class="bi bi-clipboard-pulse"></i>
                            Diagnostic
                        </div>
                        <div class="medical-content">{{ $consultation->diagnostic }}</div>
                    </div>
                @endif

                @if($consultation->traitement)
                    <div class="medical-section">
                        <div class="medical-section-title">
                            <i class="bi bi-capsule"></i>
                            Traitement prescrit
                        </div>
                        <div class="medical-content">{{ $consultation->traitement }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Facture -->
    <div class="col-md-4">
        @if($consultation->facture)
            <div class="invoice-card">
                <div class="invoice-card-header">
                    <h6>
                        <i class="bi bi-receipt-cutoff"></i>
                        Facture associée
                    </h6>
                </div>
                <div class="info-card-body">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-hash"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Numéro de facture</div>
                            <div class="info-value">
                                <span class="invoice-number">{{ $consultation->facture->numero }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Statut de paiement</div>
                            <div class="info-value">
                                @php
                                    $statusClass = 'unpaid';
                                    $statusIcon = 'hourglass-split';
                                    if ($consultation->facture->statut === 'payee') {
                                        $statusClass = 'paid';
                                        $statusIcon = 'check-circle-fill';
                                    }
                                @endphp
                                <span class="status-badge {{ $statusClass }}">
                                    <i class="bi bi-{{ $statusIcon }}"></i>
                                    {{ \App\Models\Facture::statuts()[$consultation->facture->statut] ?? $consultation->facture->statut }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('factures.show', $consultation->facture) }}" class="btn btn-view-invoice-card mt-3 w-100">
                        <i class="bi bi-eye-fill"></i>
                        Voir la facture complète
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection