@extends('layouts.app')

@section('title', 'Nouvelle facture')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-receipt-cutoff"></i>
        Nouvelle facture
    </h1>
    <a href="{{ route('factures.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>
        Retour
    </a>
</div>

@if($consultationsSansFacture->isEmpty())
    <div class="alert-info-custom">
        <i class="bi bi-info-circle"></i>
        <h5>Aucune consultation disponible</h5>
        <p>Il n'y a actuellement aucune consultation sans facture.<br>Créez d'abord une consultation pour pouvoir générer une facture.</p>
        <a href="{{ route('consultations.index') }}" class="btn btn-go-consult">
            <i class="bi bi-clipboard-pulse me-2"></i>
            Voir les consultations
        </a>
    </div>
@else
    <div class="form-card">
        <div class="form-card-header">
            <h5>
                <i class="bi bi-clipboard-check"></i>
                Informations de la facture
            </h5>
        </div>
        <div class="form-card-body">
            <div class="alert alert-info" role="note">
                Une facture payée ou partiellement payée est verrouillée. Pour ajouter des produits ou prestations,
                créez d’abord la facture comme non payée, complétez ses lignes, puis enregistrez le paiement.
            </div>
            <form action="{{ route('factures.store') }}" method="POST">
                @csrf
                
                <!-- Sélection consultation -->
                <div class="section-title">
                    <i class="bi bi-clipboard-pulse"></i>
                    Consultation
                </div>
                
                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-calendar-check"></i>
                        Consultation à facturer <span class="required-mark">*</span>
                    </label>
                    <select name="consultation_id" 
                            class="form-select consultation-select @error('consultation_id') is-invalid @enderror" 
                            required>
                        <option value="">Sélectionner une consultation...</option>
                        @foreach($consultationsSansFacture as $c)
                            <option value="{{ $c->id }}" 
                                    @selected(old('consultation_id', request('consultation_id')) == $c->id)>
                                📅 {{ $c->date_consultation->format('d/m/Y') }} - 
                                🐾 {{ $c->patient->nom }} 
                                (👤 {{ $c->patient->client->nom_complet }}) - 
                                💰 {{ number_format($c->montant, 0, ',', ' ') }} F
                            </option>
                        @endforeach
                    </select>
                    @error('consultation_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="help-text">
                        <i class="bi bi-info-circle"></i>
                        Sélectionnez la consultation pour laquelle vous souhaitez créer une facture
                    </div>
                </div>

                <!-- Informations paiement -->
                <div class="section-title">
                    <i class="bi bi-credit-card"></i>
                    Informations de paiement
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-cash-stack"></i>
                            Mode de paiement <span class="required-mark">*</span>
                        </label>
                        <select name="mode_paiement" 
                                class="form-select @error('mode_paiement') is-invalid @enderror" 
                                required>
                            @foreach(\App\Models\Facture::modesPaiement() as $k => $v)
                                <option value="{{ $k }}" @selected(old('mode_paiement', 'cash') === $k)>
                                    {{ $v }}
                                </option>
                            @endforeach
                        </select>
                        @error('mode_paiement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-check-circle"></i>
                            Statut de paiement <span class="required-mark">*</span>
                        </label>
                        <select name="statut" 
                                class="form-select @error('statut') is-invalid @enderror" 
                                required>
                            @foreach(\App\Models\Facture::statuts() as $k => $v)
                                <option value="{{ $k }}" @selected(old('statut', 'non_payee') === $k)>
                                    {{ $v }}
                                </option>
                            @endforeach
                        </select>
                        @error('statut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mt-1 d-none" id="montantVerseContainer">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-cash-coin"></i>
                            Montant versé
                        </label>
                        <div class="input-group">
                            <input type="number"
                                   name="montant_verse"
                                   step="0.01"
                                   min="0"
                                   class="form-control @error('montant_verse') is-invalid @enderror"
                                   value="{{ old('montant_verse', 0) }}"
                                   placeholder="0.00">
                            <span class="input-group-text">F</span>
                        </div>
                        @error('montant_verse')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="help-text">
                            <i class="bi bi-info-circle"></i>
                            Renseigner uniquement pour une facture partiellement payée
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-submit">
                        <i class="bi bi-check-circle-fill"></i>
                        Créer la facture
                    </button>
                    <a href="{{ route('factures.index') }}" class="btn btn-cancel">
                        <i class="bi bi-x-circle me-2"></i>
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
@endif

@endsection 

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statutSelect = document.querySelector('select[name="statut"]');
    const montantContainer = document.getElementById('montantVerseContainer');
    const montantInput = document.querySelector('input[name="montant_verse"]');

    if (!statutSelect || !montantContainer || !montantInput) {
        return;
    }

    const toggleMontantVerse = () => {
        const isPartielle = statutSelect.value === 'partielle';
        montantContainer.classList.toggle('d-none', !isPartielle);
        if (!isPartielle) {
            montantInput.value = '0';
        }
    };

    statutSelect.addEventListener('change', toggleMontantVerse);
    toggleMontantVerse();
});
</script>
@endpush
