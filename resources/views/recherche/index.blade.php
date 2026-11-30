@extends('layouts.app')

@section('title', 'Recherche globale')

@section('content')


<div class="search-header">
    <h1 class="h3 mb-1"><i class="bi bi-search" aria-hidden="true"></i> Recherche globale</h1>
    <p class="mb-0 opacity-90">Trouvez rapidement vos clients, patients et médicaments</p>
</div>

<form method="GET" class="mb-4">
    <div class="search-input-wrapper">
        <div class="search-input-group input-group input-group-lg">
            <input type="text" 
                   name="q" 
                   class="form-control" 
                   placeholder="Rechercher clients, animaux, médicaments..." 
                   value="{{ $q }}" 
                   autofocus>
            <button type="submit" class="btn">
                <i class="bi bi-search"></i>
                <span class="ms-2 d-none d-md-inline">Rechercher</span>
            </button>
        </div>
    </div>
</form>

@if(strlen($q) >= 2)
<div class="row g-4">
    <!-- Clients -->
    <div class="col-md-4 animate-delay-1">
        <div class="card result-card">
            <div class="card-header">
                <h6>
                    <span>
                        <span class="category-icon icon-clients">
                            <i class="bi bi-people-fill"></i>
                        </span>
                        Clients
                    </span>
                    <span class="result-count">{{ count($results['clients'] ?? []) }}</span>
                </h6>
            </div>
            <div class="card-body p-0">
                @forelse($results['clients'] ?? [] as $c)
                    <div class="result-item">
                        <a href="{{ route('clients.show', $c) }}">
                            <i class="bi bi-person-circle me-2"></i>
                            {{ $c->prenom }} {{ $c->nom }}
                        </a>
                        @if($c->telephone)
                        <div class="result-meta">
                            <i class="bi bi-telephone-fill"></i>
                            {{ $c->telephone }}
                        </div>
                        @endif
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Aucun client trouvé</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Patients -->
    <div class="col-md-4 animate-delay-2">
        <div class="card result-card">
            <div class="card-header">
                <h6>
                    <span>
                        <span class="category-icon icon-patients">
                            <i class="bi bi-egg-fill"></i>
                        </span>
                        Patients
                    </span>
                    <span class="result-count">{{ count($results['patients'] ?? []) }}</span>
                </h6>
            </div>
            <div class="card-body p-0">
                @forelse($results['patients'] ?? [] as $p)
                    <div class="result-item">
                        <a href="{{ route('patients.show', $p) }}">
                            <i class="bi bi-egg me-2"></i>
                            {{ $p->nom }}
                        </a>
                        <div class="result-meta">
                            <i class="bi bi-tag-fill"></i>
                            {{ $p->espece }}
                        </div>
                        @if($p->client)
                        <div class="result-meta">
                            <i class="bi bi-person-fill"></i>
                            {{ $p->client->nom_complet }}
                        </div>
                        @endif
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Aucun patient trouvé</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    <!-- Ordonnances -->
    <div class="col-md-4 animate-delay-3">
        <div class="card result-card">
            <div class="card-header">
                <h6>
                    <span>
                        <span class="category-icon icon-ordonnances">
                            <i class="bi bi-file-medical-fill"></i>
                        </span>
                        Ordonnances
                    </span> 
                    <span class="result-count">{{ count($results['ordonnances'] ?? []) }}</span>
                </h6>
            </div>
            <div class="card-body p-0">
                @forelse($results['ordonnances'] ?? [] as $o)
                    <div class="result-item">
                        <a href="{{ route('ordonnances.show', $o) }}">
                            <i class="bi bi-file-medical me-2"></i>
                            Ordonnance #{{ $o->id }} - {{ $o->patient->nom ?? 'Patient inconnu' }}
                        </a>
                        <div class="result-meta">
                            <i class="bi bi-calendar-event"></i>
                            {{ $o->date_ordonnance->format('d/m/Y') }}
                        </div>
                        @if($o->patient && $o->patient->client)
                        <div class="result-meta">
                            <i class="bi bi-person-fill"></i>
                            {{ $o->patient->client->nom_complet }}
                        </div>
                        @endif
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Aucune ordonnance trouvée</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Médicaments -->
    <div class="col-md-4 animate-delay-3">
        <div class="card result-card">
            <div class="card-header">
                <h6>
                    <span>
                        <span class="category-icon icon-medicaments">
                            <i class="bi bi-capsule"></i>
                        </span>
                        Médicaments
                    </span>
                    <span class="result-count">{{ count($results['medicaments'] ?? []) }}</span>
                </h6>
            </div>
            <div class="card-body p-0">
                @forelse($results['medicaments'] ?? [] as $m)
                    <div class="result-item">
                        <a href="{{ route('medicaments.show', $m) }}">
                            <i class="bi bi-capsule-pill me-2"></i>
                            {{ $m->nom }}
                        </a>
                        @if($m->categorie)
                        <div class="result-meta">
                            <i class="bi bi-tag-fill"></i>
                            {{ $m->categorie }}
                        </div>
                        @endif
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Aucun médicament trouvé</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@else
    <div class="search-hint">
        <i class="bi bi-search"></i>
        <p>Saisissez au moins 2 caractères pour lancer la recherche</p>
    </div>
@endif
@endsection