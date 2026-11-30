@extends('layouts.app')

@section('title', 'Modifier le client')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-pencil-square"></i>
        Modifier le client
    </h1>
    <a href="{{ route('clients.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>
        Retour
    </a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h5>
            <i class="bi bi-clipboard-check"></i>
            Informations du client
        </h5>
    </div>
    <div class="form-card-body">
        <form action="{{ route('clients.update', $client) }}" method="POST">
            @csrf 
            @method('PUT')
            
            <!-- Identité -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-person-vcard"></i>
                    Identité
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-person"></i>
                            Nom <span class="required-mark">*</span>
                        </label>
                        <input type="text" 
                               name="nom" 
                               class="form-control @error('nom') is-invalid @enderror" 
                               value="{{ old('nom', $client->nom) }}" 
                               placeholder="Entrez le nom"
                               required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-person"></i>
                            Prénom <span class="required-mark">*</span>
                        </label>
                        <input type="text" 
                               name="prenom" 
                               class="form-control @error('prenom') is-invalid @enderror" 
                               value="{{ old('prenom', $client->prenom) }}" 
                               placeholder="Entrez le prénom"
                               required>
                        @error('prenom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Contact -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-telephone"></i>
                    Contact
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-telephone-fill"></i>
                            Téléphone <span class="required-mark">*</span>
                        </label>
                        <div class="input-group-icon">
                            <i class="bi bi-telephone-fill"></i>
                            <input type="text" 
                                   name="telephone" 
                                   class="form-control @error('telephone') is-invalid @enderror" 
                                   value="{{ old('telephone', $client->telephone) }}" 
                                   placeholder="+221 XX XXX XX XX"
                                   required>
                        </div>
                        @error('telephone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-envelope-fill"></i>
                            Email
                        </label>
                        <div class="input-group-icon">
                            <i class="bi bi-envelope-fill"></i>
                            <input type="email" 
                                   name="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $client->email) }}"
                                   placeholder="exemple@email.com">
                        </div>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Localisation -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-geo-alt"></i>
                    Localisation
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">
                            <i class="bi bi-house-door"></i>
                            Adresse
                        </label>
                        <textarea name="adresse" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="Entrez l'adresse complète">{{ old('adresse', $client->adresse) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-map"></i>
                            Région
                        </label>
                        <input type="text" 
                               name="region" 
                               class="form-control" 
                               value="{{ old('region', $client->region) }}"
                               placeholder="Ex: Dakar">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-geo-alt-fill"></i>
                            Ville
                        </label>
                        <input type="text" 
                               name="ville" 
                               class="form-control" 
                               value="{{ old('ville', $client->ville) }}"
                               placeholder="Ex: Plateau">
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-check-circle-fill"></i>
                    Mettre à jour
                </button>
                <a href="{{ route('clients.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle me-2"></i>
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection