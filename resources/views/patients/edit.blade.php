@extends('layouts.app')

@section('title', 'Modifier le patient')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-pencil-square"></i>
        Modifier le patient
    </h1>
    <a href="{{ route('patients.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>
        Retour
    </a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h5>
            <i class="bi bi-clipboard-check"></i>
            Informations du patient
        </h5>
    </div>
    <div class="form-card-body">
        <form action="{{ route('patients.update', $patient) }}" method="POST">
            @csrf 
            @method('PUT')
            
            <!-- Identité animal -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-egg-fried"></i>
                    Identité de l'animal
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-card-text"></i>
                            Nom de l'animal <span class="required-mark">*</span>
                        </label>
                        <input type="text" 
                               name="nom" 
                               class="form-control @error('nom') is-invalid @enderror" 
                               value="{{ old('nom', $patient->nom) }}" 
                               placeholder="Ex: Rex, Minou..."
                               required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-person-circle"></i>
                            Propriétaire <span class="required-mark">*</span>
                        </label>
                        <select name="client_id" 
                                class="form-select @error('client_id') is-invalid @enderror" 
                                required>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}" @selected(old('client_id', $patient->client_id) == $c->id)>
                                    {{ $c->prenom }} {{ $c->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="poids">Poids (kg)</label>
                    <input type="number" min="0.01" step="0.01" name="poids" id="poids" class="form-control" value="{{ old('poids', $patient->poids) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="numero_identification">N° puce / tatouage / boucle</label>
                    <input type="text" name="numero_identification" id="numero_identification" class="form-control" value="{{ old('numero_identification', $patient->numero_identification) }}">
                </div>
            </div>

            <!-- Caractéristiques -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-tags"></i>
                    Caractéristiques
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-tag-fill"></i>
                            Espèce <span class="required-mark">*</span>
                        </label>
                        <select name="espece" 
                                class="form-select @error('espece') is-invalid @enderror" 
                                required>
                            <option value="">-- Sélectionner une espèce --</option>
                            <option value="Bovine" @selected(old('espece', $patient->espece) === 'Bovine')>Bovine</option>
                            <option value="Ovine" @selected(old('espece', $patient->espece) === 'Ovine')>Ovine</option>
                            <option value="Caprine" @selected(old('espece', $patient->espece) === 'Caprine')>Caprine</option>
                            <option value="Canine" @selected(old('espece', $patient->espece) === 'Canine')>Canine</option>
                            <option value="Féline" @selected(old('espece', $patient->espece) === 'Féline')>Féline</option>
                            <option value="Équine" @selected(old('espece', $patient->espece) === 'Équine')>Équine</option>
                            <option value="Aviaire" @selected(old('espece', $patient->espece) === 'Aviaire')>Aviaire</option>
                            <option value="Autre" @selected(old('espece', $patient->espece) === 'Autre')>Autre</option>
                        </select>
                        @error('espece')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-tag"></i>
                            Race
                        </label>
                        <input type="text" 
                               name="race" 
                               class="form-control" 
                               value="{{ old('race', $patient->race) }}"
                               placeholder="Ex: Berger allemand...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-gender-ambiguous"></i>
                            Sexe
                        </label>
                        <select name="sexe" class="form-select">
                            <option value="" @selected(old('sexe', $patient->sexe) === null || old('sexe', $patient->sexe) === '')>
                                Non renseigné
                            </option>
                            <option value="M" @selected(old('sexe', $patient->sexe) === 'M')>
                                ♂ Mâle
                            </option>
                            <option value="F" @selected(old('sexe', $patient->sexe) === 'F')>
                                ♀ Femelle
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Informations complémentaires -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-info-circle"></i>
                    Informations complémentaires
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-calendar-event"></i>
                            Date de naissance
                        </label>
                        <input type="date" 
                               name="date_naissance" 
                               class="form-control" 
                               value="{{ old('date_naissance', $patient->date_naissance?->format('Y-m-d')) }}">
                        <div class="help-text">
                            L'âge sera affiché en mois avant 2 ans
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">
                            <i class="bi bi-sticky"></i>
                            Notes médicales
                        </label>
                        <textarea name="notes" 
                                  class="form-control" 
                                  rows="4"
                                  placeholder="Allergies, antécédents, comportement particulier...">{{ old('notes', $patient->notes) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-check-circle-fill"></i>
                    Mettre à jour
                </button>
                <a href="{{ route('patients.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle me-2"></i>
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
