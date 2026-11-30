@extends('layouts.app')

@section('title', 'Nouveau patient')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-egg-fill"></i>
        Nouveau patient (animal)
    </h1>
    <a href="{{ route('patients.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>
        Retour
    </a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h5>
            <i class="bi bi-clipboard-plus"></i>
            Informations du patient
        </h5>
    </div>
    <div class="form-card-body">
        <form action="{{ route('patients.store') }}" method="POST">
            @csrf
            
            <!-- Identité -->
            <div class="section-title">
                <i class="bi bi-card-text"></i>
                Identité
            </div>
            
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">
                        <i class="bi bi-egg"></i>
                        Nom de l'animal <span class="required-mark">*</span>
                    </label>
                    <input type="text" 
                           name="nom" 
                           class="form-control @error('nom') is-invalid @enderror" 
                           value="{{ old('nom') }}" 
                           placeholder="Ex: Rex, Minou..."
                           required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        <i class="bi bi-person-fill"></i>
                        Propriétaire (client) <span class="required-mark">*</span>
                    </label>
                    <select name="client_id" 
                            class="form-select @error('client_id') is-invalid @enderror" 
                            required>
                        <option value="">Sélectionner un propriétaire...</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}" 
                                    @selected(old('client_id', request('client_id')) == $c->id)>
                                {{ $c->prenom }} {{ $c->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="help-text">
                        <i class="bi bi-info-circle"></i>
                        Le propriétaire doit être un client enregistré
                    </div>
                </div>
            </div>

            <!-- Caractéristiques -->
            <div class="section-title">
                <i class="bi bi-stars"></i>
                Caractéristiques
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">
                        <i class="bi bi-tags-fill"></i>
                        Espèce <span class="required-mark">*</span>
                    </label>
                    <select name="espece" 
                            class="form-select @error('espece') is-invalid @enderror" 
                            required>
                        <option value="">-- Sélectionner une espèce --</option>
                        <option value="Bovine" @selected(old('espece') === 'Bovine')>Bovine</option>
                        <option value="Ovine" @selected(old('espece') === 'Ovine')>Ovine</option>
                        <option value="Caprine" @selected(old('espece') === 'Caprine')>Caprine</option>
                        <option value="Canine" @selected(old('espece') === 'Canine')>Canine</option>
                        <option value="Féline" @selected(old('espece') === 'Féline')>Féline</option>
                        <option value="Équine" @selected(old('espece') === 'Équine')>Équine</option>
                        <option value="Aviaire" @selected(old('espece') === 'Aviaire')>Aviaire</option>
                        <option value="Autre" @selected(old('espece') === 'Autre')>Autre</option>
                    </select>
                    @error('espece')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        <i class="bi bi-award-fill"></i>
                        Race
                    </label>
                    <input type="text" 
                           name="race" 
                           class="form-control" 
                           value="{{ old('race') }}"
                           placeholder="Ex: Berger Allemand, Siamois...">
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        <i class="bi bi-gender-ambiguous"></i>
                        Sexe
                    </label>
                    <div class="sexe-options">
                        <div class="sexe-option male">
                            <input type="radio" 
                                   name="sexe" 
                                   value="M" 
                                   id="sexe_m" 
                                   @checked(old('sexe') === 'M')>
                            <label for="sexe_m">
                                <i class="bi bi-gender-male"></i>
                                Mâle
                            </label>
                        </div>
                        <div class="sexe-option female">
                            <input type="radio" 
                                   name="sexe" 
                                   value="F" 
                                   id="sexe_f" 
                                   @checked(old('sexe') === 'F')>
                            <label for="sexe_f">
                                <i class="bi bi-gender-female"></i>
                                Femelle
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations complémentaires -->
            <div class="section-title">
                <i class="bi bi-info-circle-fill"></i>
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
                           value="{{ old('date_naissance') }}">
                    <div class="help-text">
                        <i class="bi bi-lightbulb"></i>
                        L'âge sera calculé automatiquement et affiché en mois avant 2 ans
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="poids">Poids (kg)</label>
                    <input type="number" min="0.01" step="0.01" name="poids" id="poids" class="form-control" value="{{ old('poids') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="numero_identification">N° puce / tatouage / boucle</label>
                    <input type="text" name="numero_identification" id="numero_identification" class="form-control" value="{{ old('numero_identification') }}">
                </div>

                <div class="col-12">
                    <label class="form-label">
                        <i class="bi bi-file-text"></i>
                        Notes / Observations
                    </label>
                    <textarea name="notes" 
                              class="form-control" 
                              rows="3"
                              placeholder="Allergies, antécédents médicaux, comportement...">{{ old('notes') }}</textarea>
                    <div class="help-text">
                        <i class="bi bi-info-circle"></i>
                        Informations utiles sur l'animal (allergies, traitements en cours, etc.)
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-check-circle-fill"></i>
                    Enregistrer le patient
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
