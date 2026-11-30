@extends('layouts.app')

@section('title', $patient->nom)

@section('content')


<div class="page-header">
    <div class="page-header-content">
        <div class="patient-avatar">
            <i class="bi bi-egg-fried"></i>
        </div>
        <h1>{{ $patient->nom }}</h1>
    </div>
    <div class="header-actions">
        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-edit">
            <i class="bi bi-pencil-fill me-2"></i>
            Modifier
        </a>
        <a href="{{ route('consultations.create') }}?patient_id={{ $patient->id }}" class="btn btn-consult">
            <i class="bi bi-plus-circle-fill me-2"></i>
            Nouvelle consultation
        </a>
        <a href="{{ route('patients.index') }}" class="btn btn-back">
            <i class="bi bi-arrow-left me-2"></i>
            Retour
        </a>
    </div>
</div>

<div class="row">
    <!-- Fiche animal -->
    <div class="col-md-5">
        <div class="info-card">
            <div class="info-card-header">
                <h6>
                    <i class="bi bi-card-text"></i>
                    Fiche animal
                </h6>
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-tag-fill"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Espèce</div>
                        <div class="info-value">{{ $patient->espece }}</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-tag"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Race</div>
                        <div class="info-value">{{ $patient->race ?? '-' }}</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-gender-ambiguous"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Sexe</div>
                        <div class="info-value">
                            @if($patient->sexe === 'M')
                                <span class="sex-badge male">
                                    <i class="bi bi-gender-male"></i>
                                    Mâle
                                </span>
                            @elseif($patient->sexe === 'F')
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
                        </div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Date de naissance</div>
                        <div class="info-value">{{ $patient->date_naissance?->format('d/m/Y') ?? '-' }}</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Âge</div>
                        <div class="info-value">{{ $patient->age ?? '-' }}</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div class="info-content">
                        <div class="info-label">Propriétaire</div>
                        <div class="info-value">
                            <a href="{{ route('clients.show', $patient->client) }}">
                                {{ $patient->client->nom_complet }}
                            </a>
                        </div>
                    </div>
                </div>

                @if($patient->notes)
                    <div class="notes-section">
                        <strong>
                            <i class="bi bi-sticky"></i>
                            Notes
                        </strong>
                        <p>{{ $patient->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Historique consultations -->
    <div class="col-md-7">
        <div class="info-card">
            <div class="info-card-header">
                <h6>
                    <i class="bi bi-clipboard-pulse"></i>
                    Historique des consultations ({{ $patient->consultations->count() }})
                </h6>
                <a href="{{ route('consultations.create') }}?patient_id={{ $patient->id }}" 
                   class="btn btn-add-consult">
                    <i class="bi bi-plus-circle-fill me-1"></i>
                    Nouvelle consultation
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($patient->consultations as $c)
                    <div class="consultation-item">
                        <div class="consultation-header">
                            <div class="consultation-info">
                                <div class="consultation-date">
                                    <i class="bi bi-calendar-check"></i>
                                    {{ $c->date_consultation->format('d/m/Y') }}
                                </div>
                                <span class="consultation-type">{{ $c->type_consultation }}</span>
                            </div>
                            <div class="consultation-amount">
                                <i class="bi bi-cash-coin"></i>
                                {{ number_format($c->montant, 0, ',', ' ') }} F
                            </div>
                        </div>
                        
                        @if($c->diagnostic)
                            <div class="consultation-diagnostic">
                                <strong>Diagnostic :</strong>
                                {{ Str::limit($c->diagnostic, 150) }}
                            </div>
                        @endif
                        
                        <a href="{{ route('consultations.show', $c) }}" class="btn btn-view-consult">
                            <i class="bi bi-eye-fill me-1"></i>
                            Voir les détails
                        </a>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-clipboard-x"></i>
                        <p>Aucune consultation enregistrée</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

