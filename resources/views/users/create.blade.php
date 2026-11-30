@extends('layouts.app')

@section('title', 'Nouvel utilisateur')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-person-plus-fill"></i>
        Nouvel utilisateur
    </h1>
    <a href="{{ route('users.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>
        Retour
    </a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h5>
            <i class="bi bi-clipboard-plus"></i>
            Créer un compte utilisateur
        </h5>
    </div>
    <div class="form-card-body">
        <div class="alert-info-custom">
            <i class="bi bi-info-circle-fill"></i>
            <span>Un email de bienvenue sera envoyé à l'utilisateur avec ses identifiants de connexion.</span>
        </div>

        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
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
                           value="{{ old('name') }}" 
                           placeholder="Ex: Dr. Marie Diallo"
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
                           value="{{ old('email') }}" 
                           placeholder="email@exemple.com"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="help-text">
                        <i class="bi bi-info-circle"></i>
                        Servira d'identifiant de connexion
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="telephone">Téléphone professionnel</label>
                    <input type="text" name="telephone" id="telephone" class="form-control" value="{{ old('telephone') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="numero_ordre">Numéro d’ordre / agrément</label>
                    <input type="text" name="numero_ordre" id="numero_ordre" class="form-control" value="{{ old('numero_ordre') }}">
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
                Sécurité et authentification
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">
                        <i class="bi bi-key-fill"></i>
                        Mot de passe <span class="required-mark">*</span>
                    </label>
                    <input type="password" 
                           name="password" 
                           id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••"
                           required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="passwordStrength" class="password-strength"></div>
                    <div class="help-text">
                        <i class="bi bi-info-circle"></i>
                        Minimum 8 caractères, lettres et chiffres recommandés
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        <i class="bi bi-key-fill"></i>
                        Confirmer le mot de passe <span class="required-mark">*</span>
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           id="password_confirmation"
                           class="form-control"
                           placeholder="••••••••"
                           required>
                    <div id="passwordMatch" class="help-text"></div>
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
                        <option value="">Sélectionner un rôle...</option>
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}" @selected(old('role_id') == $r->id)>
                                {{ $r->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="help-text">
                        <i class="bi bi-info-circle"></i>
                        Détermine les permissions dans le système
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
                                   @checked(old('is_active', true))>
                            <label class="form-check-label" for="is_active">
                                <span id="statusText">
                                    {{ old('is_active', true) ? 'Compte activé' : 'Compte désactivé' }}
                                </span>
                            </label>
                        </div>
                    </div>
                    <div class="help-text">
                        <i class="bi bi-lightbulb"></i>
                        Activé par défaut - peut être modifié plus tard
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-person-plus-fill"></i>
                    Créer l'utilisateur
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
// Vérification de la force du mot de passe
const passwordInput = document.getElementById('password');
const passwordStrength = document.getElementById('passwordStrength');

passwordInput?.addEventListener('input', function() {
    const password = this.value;
    let strength = '';
    let className = '';
    
    if (password.length === 0) {
        passwordStrength.style.display = 'none';
        return;
    }
    
    if (password.length < 8) {
        strength = '⚠️ Faible - Au moins 8 caractères requis';
        className = 'weak';
    } else if (password.length < 12 || !/\d/.test(password) || !/[a-zA-Z]/.test(password)) {
        strength = '⚡ Moyen - Ajoutez des chiffres et des lettres';
        className = 'medium';
    } else {
        strength = '✅ Fort - Mot de passe sécurisé';
        className = 'strong';
    }
    
    passwordStrength.textContent = strength;
    passwordStrength.className = 'password-strength ' + className;
});

// Vérification de la correspondance des mots de passe
const passwordConfirm = document.getElementById('password_confirmation');
const passwordMatch = document.getElementById('passwordMatch');

passwordConfirm?.addEventListener('input', function() {
    const password = passwordInput.value;
    const confirm = this.value;
    
    if (confirm.length === 0) {
        passwordMatch.innerHTML = '';
        return;
    }
    
    if (password === confirm) {
        passwordMatch.classList.remove('text-danger');
        passwordMatch.classList.add('text-success');
        passwordMatch.innerHTML = '<i class="bi bi-check-circle-fill" aria-hidden="true"></i> Les mots de passe correspondent';
    } else {
        passwordMatch.classList.remove('text-success');
        passwordMatch.classList.add('text-danger');
        passwordMatch.innerHTML = '<i class="bi bi-x-circle-fill" aria-hidden="true"></i> Les mots de passe ne correspondent pas';
    }
});

// Mise à jour du texte du statut
document.getElementById('is_active')?.addEventListener('change', function() {
    const statusText = document.getElementById('statusText');
    if (statusText) {
        statusText.textContent = this.checked ? 'Compte activé' : 'Compte désactivé';
    }
});
</script>
@endpush