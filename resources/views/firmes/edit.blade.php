@extends('layouts.app')

@section('title', 'Modifier la firme')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-hospital"></i>
        Modifier la firme
    </h1>
    <a href="{{ route('firmes.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>
        Retour
    </a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h5>
            <i class="bi bi-clipboard-check"></i>
            Informations de la firme
        </h5>
    </div>
    <div class="form-card-body">
        <form action="{{ route('firmes.update', $firme) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label" for="nom">
                    Nom de la firme <span>*</span>
                </label>
                <input type="text"
                       id="nom"
                       name="nom"
                       class="form-control @error('nom') is-invalid @enderror"
                       value="{{ old('nom', $firme->nom) }}"
                       placeholder="Ex: Bayer, Boehringer Ingelheim..."
                       required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="pays">
                    Pays d'origine
                </label>
                <input type="text"
                       id="pays"
                       name="pays"
                       class="form-control @error('pays') is-invalid @enderror"
                       value="{{ old('pays', $firme->pays) }}"
                       placeholder="Ex: France, Allemagne...">
                @error('pays')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Mettre à jour
                </button>
                <a href="{{ route('firmes.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle me-2"></i>
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
