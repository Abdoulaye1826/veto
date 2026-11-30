@extends('layouts.app')

@section('title', 'Modifier la consultation')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-pencil-square"></i>
        Modifier la consultation
    </h1>
    <a href="{{ route('consultations.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>
        Retour
    </a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h5>
            <i class="bi bi-clipboard-check"></i>
            Informations de la consultation
        </h5>
    </div>
    <div class="form-card-body">
        <form action="{{ route('consultations.update', $consultation) }}" method="POST">
            @csrf 
            @method('PUT')
            
            <!-- Informations générales -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-info-circle"></i>
                    Informations générales
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-calendar-event"></i>
                            Date <span class="required-mark">*</span>
                        </label>
                        <input type="date" 
                               name="date_consultation" 
                               class="form-control @error('date_consultation') is-invalid @enderror" 
                               value="{{ old('date_consultation', $consultation->date_consultation->format('Y-m-d')) }}" 
                               required>
                        @error('date_consultation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-tag-fill"></i>
                            Type de consultation <span class="required-mark">*</span>
                        </label>
                        <input type="text"
                               name="type_consultation"
                               class="form-control @error('type_consultation') is-invalid @enderror"
                               value="{{ old('type_consultation', $consultation->type_consultation) }}"
                               maxlength="255"
                               placeholder="Ex. Vaccination, urgence, contrôle..."
                               required>
                        @error('type_consultation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-cash-coin"></i>
                            Montant (F) <span class="required-mark">*</span>
                        </label>
                        <input type="number" 
                               name="montant" 
                               class="form-control @error('montant') is-invalid @enderror" 
                               value="{{ old('montant', $consultation->montant) }}" 
                               min="0" 
                               step="0.01" 
                               placeholder="0"
                               required>
                        @error('montant')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Intervenants -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-people"></i>
                    Intervenants
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-egg-fill"></i>
                            Patient <span class="required-mark">*</span>
                        </label>
                        <select name="patient_id" 
                                class="form-select @error('patient_id') is-invalid @enderror" 
                                required>
                            @foreach($patients as $p)
                                <option value="{{ $p->id }}" 
                                        @selected(old('patient_id', $consultation->patient_id) == $p->id)>
                                    {{ $p->nom }} - {{ $p->client->nom_complet }}
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-person-badge"></i>
                            Vétérinaire <span class="required-mark">*</span>
                        </label>
                        <select name="veterinaire_id" 
                                class="form-select @error('veterinaire_id') is-invalid @enderror" 
                                required>
                            @foreach($veterinaires as $v)
                                <option value="{{ $v->id }}" 
                                        @selected(old('veterinaire_id', $consultation->veterinaire_id) == $v->id)>
                                    {{ $v->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('veterinaire_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Signes vitaux -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-heart-pulse"></i>
                    Signes vitaux
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-thermometer"></i>
                            Température (°C)
                        </label>
                        <input type="number" 
                               name="temperature" 
                               class="form-control @error('temperature') is-invalid @enderror" 
                               value="{{ old('temperature', $consultation->temperature) }}" 
                               min="20" 
                               max="45"
                               step="0.1" 
                               placeholder="Température en Celsius">
                        @error('temperature')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-heart-fill"></i>
                            Fréquence cardiaque (bpm)
                        </label>
                        <input type="number" 
                               name="frequence_cardiaque" 
                               class="form-control @error('frequence_cardiaque') is-invalid @enderror" 
                               value="{{ old('frequence_cardiaque', $consultation->frequence_cardiaque) }}" 
                               min="20" 
                               max="200"
                               placeholder="Battements par minute">
                        @error('frequence_cardiaque')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Détails médicaux -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-heart-pulse"></i>
                    Détails médicaux
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">
                            <i class="bi bi-thermometer-half"></i>
                            Symptômes observés
                        </label>
                        <textarea name="symptomes" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="Décrire les symptômes observés...">{{ old('symptomes', $consultation->symptomes) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">
                            <i class="bi bi-clipboard-pulse"></i>
                            Diagnostic
                        </label>
                        <textarea name="diagnostic" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="Diagnostic établi...">{{ old('diagnostic', $consultation->diagnostic) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">
                            <i class="bi bi-capsule"></i>
                            Traitement prescrit
                        </label>
                        <textarea name="traitement" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="Traitement et recommandations...">{{ old('traitement', $consultation->traitement) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-check-circle-fill"></i>
                    Mettre à jour
                </button>
                <a href="{{ route('consultations.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle me-2"></i>
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection