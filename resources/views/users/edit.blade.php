@extends('layouts.app')

@section('title', 'Modifier l\'utilisateur')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-person-gear"></i>
        Modifier {{ $user->name }}
    </h1>
    <a href="{{ route('users.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>
        Retour
    </a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h5>
            <i class="bi bi-pencil-square"></i>
            Informations de l'utilisateur
        </h5>
    </div>
    <div class="form-card-body">
        <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf 
            @method('PUT')
            
            <!-- Informations personnelles -->
            <div class="section-title">
                <i class="bi bi-person-badge"></i>
                Informations personnelles
            </div>
            
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">
                        <i class="bi bi-person-fill"></i>
                        Nom complet <span class="required-mark">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $user->name) }}" 
                           placeholder="Ex: Dr. Jean Dupont"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        <i class="bi bi-envelope-fill"></i>
                        Adresse email <span class="required-mark">*</span>
                    </label>
                    <input type="email" 
                           name="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email', $user->email) }}" 
                           placeholder="email@exemple.com"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="telephone">Téléphone professionnel</label>
                    <input type="text" name="telephone" id="telephone" class="form-control" value="{{ old('telephone', $user->telephone) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="numero_ordre">Numéro d’ordre / agrément</label>
                    <input type="text" name="numero_ordre" id="numero_ordre" class="form-control" value="{{ old('numero_ordre', $user->numero_ordre) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="signature">Signature (PNG/JPG)</label>
                    <input type="file" name="signature" id="signature" class="form-control" accept="image/png,image/jpeg">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="cachet">Cachet (PNG/JPG)</label>
                    <input type="file" name="cachet" id="cachet" class="form-control" accept="image/png,image/jpeg">
                </div>
            </div>

            <!-- Sécurité -->
            <div class="section-title">
                <i class="bi bi-shield-lock-fill"></i>
                Sécurité et mot de passe
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">
                        <i class="bi bi-key-fill"></i>
                        Nouveau mot de passe
                    </label>
                    <input type="password" 
                           name="password" 
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="help-text">
                        <i class="bi bi-info-circle"></i>
                        Laisser vide pour conserver le mot de passe actuel
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        <i class="bi bi-key-fill"></i>
                        Confirmer le mot de passe
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           class="form-control"
                           placeholder="••••••••">
                    <div class="help-text">
                        <i class="bi bi-info-circle"></i>
                        Saisir le même mot de passe pour confirmer
                    </div>
                </div>

                <div class="col-12">
                    <div class="alert-warning-custom">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Le mot de passe doit contenir au moins 8 caractères</span>
                    </div>
                </div>
            </div>

            <!-- Permissions et accès -->
            <div class="section-title">
                <i class="bi bi-shield-check"></i>
                Permissions et accès
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">
                        <i class="bi bi-person-badge-fill"></i>
                        Rôle <span class="required-mark">*</span>
                    </label>
                    <select name="role_id" 
                            class="form-select @error('role_id') is-invalid @enderror" 
                            required>
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}" @selected(old('role_id', $user->role_id) == $r->id)>
                                {{ $r->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="help-text">
                        <i class="bi bi-info-circle"></i>
                        Détermine les permissions de l'utilisateur dans le système
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        <i class="bi bi-toggle-on"></i>
                        Statut du compte
                    </label>
                    <div class="custom-switch-wrapper">
                        <div class="form-check form-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" 
                                   name="is_active" 
                                   value="1" 
                                   class="form-check-input" 
                                   id="is_active"
                                   @checked(old('is_active', $user->is_active))>
                            <label class="form-check-label" for="is_active">
                                <span id="statusText">
                                    {{ old('is_active', $user->is_active) ? 'Compte activé' : 'Compte désactivé' }}
                                </span>
                            </label>
                        </div>
                    </div>
                    <div class="help-text">
                        <i class="bi bi-info-circle"></i>
                        Un compte désactivé ne pourra pas se connecter
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-check-circle-fill"></i>
                    Mettre à jour
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle me-2"></i>
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Mise à jour du texte du statut en temps réel
document.getElementById('is_active')?.addEventListener('change', function() {
    const statusText = document.getElementById('statusText');
    if (statusText) {
        statusText.textContent = this.checked ? 'Compte activé' : 'Compte désactivé';
    }
});
</script>
@endpush