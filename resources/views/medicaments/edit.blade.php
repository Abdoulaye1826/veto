@extends('layouts.app')

@section('title', 'Modifier le médicament')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-pencil-square"></i>
        Modifier le médicament
    </h1>
    <a href="{{ route('medicaments.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>
        Retour
    </a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h5>
            <i class="bi bi-clipboard-check"></i>
            Informations du médicament
        </h5>
    </div>
    <div class="form-card-body">
        <form action="{{ route('medicaments.update', $medicament) }}" method="POST">
            @csrf 
            @method('PUT')
            
            <!-- Identification -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-card-text"></i>
                    Identification
                </div>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">
                            <i class="bi bi-capsule"></i>
                            Nom du médicament <span class="required-mark">*</span>
                        </label>
                        <input type="text" 
                               name="nom" 
                               class="form-control @error('nom') is-invalid @enderror" 
                               value="{{ old('nom', $medicament->nom) }}" 
                               placeholder="Ex: Amoxicilline 500mg"
                               required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-tag-fill"></i>
                            Catégorie
                        </label>
                        <input type="text" 
                               name="categorie" 
                               class="form-control" 
                               value="{{ old('categorie', $medicament->categorie) }}"
                               placeholder="Ex: Antibiotique">
                    </div>
                    <div class="col-12">
                        <label class="form-label">
                            <i class="bi bi-text-paragraph"></i>
                            Description
                        </label>
                        <textarea name="description" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="Indications, posologie, précautions...">{{ old('description', $medicament->description) }}</textarea>
                        <div class="help-text">
                            <i class="bi bi-info-circle"></i>
                            Informations complémentaires sur le médicament
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gestion du stock -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-box-seam"></i>
                    Gestion du stock
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-boxes"></i>
                            Stock actuel <span class="required-mark">*</span>
                        </label>
                        <input type="number" 
                               name="stock" 
                               class="form-control @error('stock') is-invalid @enderror" 
                               value="{{ old('stock', $medicament->stock) }}" 
                               min="0" 
                               placeholder="0"
                               required>
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-exclamation-triangle"></i>
                            Seuil d'alerte <span class="required-mark">*</span>
                        </label>
                        <input type="number" 
                               name="stock_alerte" 
                               class="form-control @error('stock_alerte') is-invalid @enderror" 
                               value="{{ old('stock_alerte', $medicament->stock_alerte) }}" 
                               min="0" 
                               placeholder="10"
                               required>
                        @error('stock_alerte')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="help-text">
                            <i class="bi bi-lightbulb"></i>
                            Alerte si stock inférieur à cette valeur
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-calendar-x"></i>
                            Date d'expiration
                        </label>
                        <input type="date" 
                               name="date_expiration" 
                               class="form-control" 
                               value="{{ old('date_expiration', $medicament->date_expiration?->format('Y-m-d')) }}">
                    </div>
                </div>
            </div>

            <!-- Prix -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-cash-coin"></i>
                    Tarification et Fournisseur
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-currency-exchange"></i>
                            Prix unitaire (F) <span class="required-mark">*</span>
                        </label>
                        <input type="number" 
                               name="prix_unitaire" 
                               class="form-control @error('prix_unitaire') is-invalid @enderror" 
                               value="{{ old('prix_unitaire', $medicament->prix_unitaire) }}" 
                               min="0" 
                               step="0.01" 
                               placeholder="0"
                               required>
                        @error('prix_unitaire')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="help-text">
                            <i class="bi bi-info-circle"></i>
                            Prix de vente par unité
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-handbag"></i>
                            Prix d'acquisition (F)
                        </label>
                        <input type="number" 
                               name="prix_acquisition" 
                               class="form-control @error('prix_acquisition') is-invalid @enderror" 
                               value="{{ old('prix_acquisition', $medicament->prix_acquisition) }}" 
                               min="0" 
                               step="0.01" 
                               placeholder="Coût d'achat">
                        @error('prix_acquisition')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="help-text">
                            <i class="bi bi-info-circle"></i>
                            Coût d'achat auprès du fournisseur
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">
                            <i class="bi bi-hospital"></i>
                            Firme / Fournisseur
                        </label>
                        <select name="firme_id" class="form-select @error('firme_id') is-invalid @enderror">
                            <option value="">-- Sélectionner une firme --</option>
                            @foreach($firmes ?? [] as $firme)
                                <option value="{{ $firme->id }}" @selected(old('firme_id', $medicament->firme_id) == $firme->id)>
                                    {{ $firme->nom }}{{ $firme->pays ? ' (' . $firme->pays . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('firme_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="help-text">
                            <i class="bi bi-info-circle"></i>
                            Provenance du médicament
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-check-circle-fill"></i>
                    Mettre à jour
                </button>
                <a href="{{ route('medicaments.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle me-2"></i>
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection