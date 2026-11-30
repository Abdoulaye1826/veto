@extends('layouts.app')

@section('title', 'Modifier la facture')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-pencil-square"></i>
        Modifier la facture {{ $facture->numero }}
    </h1>
    <a href="{{ route('factures.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>
        Retour
    </a>
</div>

<!-- Informations facture -->
<div class="form-card">
    <div class="form-card-header">
        <h5>
            <i class="bi bi-receipt"></i>
            Informations de la facture
        </h5>
    </div>
    <div class="form-card-body">
        <form action="{{ route('factures.update', $facture) }}" method="POST" id="factureForm">
            @csrf 
            @method('PUT')
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">
                        <i class="bi bi-credit-card"></i>
                        Mode de paiement <span class="required-mark">*</span>
                    </label>
                    <select name="mode_paiement" class="form-select" required>
                        @foreach(\App\Models\Facture::modesPaiement() as $k => $v)
                            <option value="{{ $k }}" @selected(old('mode_paiement', $facture->mode_paiement) === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">
                        <i class="bi bi-check-circle"></i>
                        Statut <span class="required-mark">*</span>
                    </label>
                    <select name="statut" class="form-select" required>
                        @foreach(\App\Models\Facture::statuts() as $k => $v)
                            <option value="{{ $k }}" @selected(old('statut', $facture->statut) === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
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
                               class="form-control"
                               value="{{ old('montant_verse', $facture->montant_verse ?? 0) }}"
                               placeholder="0.00">
                        <span class="input-group-text">F</span>
                    </div>
                    <small class="text-muted">
                        Renseigner uniquement pour une facture partiellement payée
                    </small>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Médicaments et prescriptions -->
<div class="form-card">
    <div class="form-card-header">
        <h5>
            <i class="bi bi-capsule-pill"></i>
            Médicaments et prescriptions
        </h5>
        <button type="button" class="btn btn-add-item" data-bs-toggle="modal" data-bs-target="#addItemModal">
            <i class="bi bi-plus-circle-fill me-2"></i>
            Ajouter un élément
        </button>
    </div>
    <div class="form-card-body">
        <ul class="items-list" id="itemsList">
            <!-- Items seront ajoutés ici dynamiquement -->
            {{-- Exemple de structure pour les items existants --}}
            @if(isset($facture->items) && count($facture->items) > 0)
                @foreach($facture->items as $item)
                    <li class="item-row" data-item-id="{{ $item->id }}">
                        <div class="item-icon">
                            <i class="bi bi-capsule"></i>
                        </div>
                        <div class="item-info">
                            <div class="item-name">{{ $item->nom }}</div>
                            <div class="item-details">
                                Quantité: {{ $item->quantite }} × {{ number_format($item->prix_unitaire, 0, ',', ' ') }} F
                            </div>
                        </div>
                        <div class="item-price">
                            {{ number_format($item->montant_total, 0, ',', ' ') }} F
                        </div>
                        <button type="button" class="btn-remove" onclick="removeItem({{ $item->id }})">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </li>
                @endforeach
            @else
                <li class="empty-state" id="emptyState">
                    <i class="bi bi-inbox"></i>
                    <p>Aucun médicament ou prescription ajouté</p>
                    <small>Cliquez sur "Ajouter un élément" pour commencer</small>
                </li>
            @endif
        </ul>
    </div>
</div>

<!-- Bouton de soumission final -->
<div class="form-card">
    <div class="form-card-body">
        <div class="d-flex gap-2">
            <button type="submit" form="factureForm" class="btn btn-submit">
                <i class="bi bi-check-circle-fill"></i>
                Enregistrer la facture
            </button>
        </div>
    </div>
</div>

<!-- Modal d'ajout -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addItemModalLabel">
                    <i class="bi bi-plus-circle-fill me-2"></i>
                    Ajouter un médicament / prescription
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addItemForm">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-capsule me-1"></i>
                            Type <span class="required-mark">*</span>
                        </label>
                        <select class="form-select" id="itemType" required>
                            <option value="">Choisir...</option>
                            <option value="medicament">Médicament</option>
                            <option value="prescription">Prescription / Acte</option>
                        </select>
                    </div>

                    <div class="mb-3 d-none" id="medicamentSelect">
                        <label class="form-label">
                            <i class="bi bi-capsule-pill me-1"></i>
                            Médicament <span class="required-mark">*</span>
                        </label>
                        <select class="form-select" id="medicamentId">
                            <option value="">Choisir un médicament...</option>
                            <option value="custom" data-price="0">➕ Ajouter un médicament personnalisé</option>
                            @if(isset($medicaments) && count($medicaments) > 0)
                                @foreach($medicaments as $med)
                                    <option value="{{ $med->id }}" 
                                            data-price="{{ $med->prix_unitaire }}"
                                            data-name="{{ $med->nom }}">
                                        {{ $med->nom }} 
                                        @if($med->categorie)
                                            ({{ $med->categorie }})
                                        @endif
                                        - {{ number_format($med->prix_unitaire, 0, ',', ' ') }} F
                                        @if($med->stock <= $med->stock_alerte)
                                            <span>⚠ Stock bas</span>
                                        @endif
                                    </option>
                                @endforeach
                            @else
                                <option disabled>Aucun médicament en stock</option>
                            @endif
                        </select>
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Sélectionnez "Ajouter un médicament personnalisé" si le médicament n'est pas dans la liste
                        </small>
                    </div>

                    <div class="d-none" id="customFields">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-card-text me-1"></i>
                                Nom / Description <span class="required-mark">*</span>
                            </label>
                            <input type="text" class="form-control" id="itemName" placeholder="Ex: Amoxicilline 500mg">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-cash me-1"></i>
                                Prix unitaire (F) <span class="required-mark">*</span>
                            </label>
                            <input type="number" class="form-control" id="itemPrice" min="0" step="0.01" placeholder="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-123 me-1"></i>
                            Quantité <span class="required-mark">*</span>
                        </label>
                        <input type="number" class="form-control" id="itemQuantity" min="1" value="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-text-paragraph me-1"></i>
                            Notes / Posologie
                        </label>
                        <textarea class="form-control" id="itemNotes" rows="2" placeholder="Instructions, posologie..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i>
                    Annuler
                </button>
                <button type="button" class="btn btn-add-item" onclick="addItem()">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Ajouter
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Gestion du type d'item
document.getElementById('itemType').addEventListener('change', function() {
    const type = this.value;
    const medicamentSelect = document.getElementById('medicamentSelect');
    const customFields = document.getElementById('customFields');
    
    if (type === 'medicament') {
        medicamentSelect.classList.remove('d-none');
        customFields.classList.add('d-none');
    } else if (type === 'prescription') {
        medicamentSelect.classList.add('d-none');
        customFields.classList.remove('d-none');
    } else {
        medicamentSelect.classList.add('d-none');
        customFields.classList.add('d-none');
    }
});

// Pré-remplir le prix quand un médicament est sélectionné
document.getElementById('medicamentId')?.addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const value = this.value;
    const customFields = document.getElementById('customFields');
    
    if (value === 'custom') {
        // Si "médicament personnalisé" est sélectionné, afficher les champs personnalisés
        customFields.classList.remove('d-none');
        document.getElementById('itemName').value = '';
        document.getElementById('itemPrice').value = '';
    } else {
        // Sinon, masquer les champs personnalisés et pré-remplir le prix
        customFields.classList.add('d-none');
        const price = selectedOption.getAttribute('data-price');
        if (price) {
            document.getElementById('itemPrice').value = price;
        }
    }
});

// Compteur pour les IDs temporaires
let tempId = 1;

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
        if (!isPartielle && statutSelect.value !== 'payee') {
            montantInput.value = '0';
        }
    };

    statutSelect.addEventListener('change', toggleMontantVerse);
    toggleMontantVerse();
});

// Ajouter un item
function addItem() {
    const type = document.getElementById('itemType').value;
    const quantity = document.getElementById('itemQuantity').value;
    const notes = document.getElementById('itemNotes').value;
    
    let name, price, medicamentId = null;
    
    if (type === 'medicament') {
        const medicamentSelect = document.getElementById('medicamentId');
        if (!medicamentSelect.value) {
            alert('Veuillez sélectionner un médicament');
            return;
        }
        
        if (medicamentSelect.value === 'custom') {
            // Médicament personnalisé
            name = document.getElementById('itemName').value;
            price = document.getElementById('itemPrice').value;
            
            if (!name || !price) {
                alert('Veuillez remplir le nom et le prix du médicament');
                return;
            }
        } else {
            // Médicament de la base de données
            medicamentId = medicamentSelect.value;
            const selectedOption = medicamentSelect.options[medicamentSelect.selectedIndex];
            name = selectedOption.getAttribute('data-name');
            price = selectedOption.getAttribute('data-price');
        }
    } else if (type === 'prescription') {
        name = document.getElementById('itemName').value;
        price = document.getElementById('itemPrice').value;
        
        if (!name || !price) {
            alert('Veuillez remplir tous les champs requis');
            return;
        }
    } else {
        alert('Veuillez sélectionner un type');
        return;
    }
    
    if (!quantity || quantity < 1) {
        alert('Veuillez entrer une quantité valide');
        return;
    }
    
    // Calculer le total
    const total = parseFloat(price) * parseInt(quantity);
    
    // Créer l'élément HTML pour l'affichage
    const itemId = 'temp_' + tempId++;
    const itemHtml = `
        <li class="item-row" data-item-id="${itemId}">
            <div class="item-icon">
                <i class="bi bi-${type === 'medicament' ? 'capsule' : 'clipboard-pulse'}"></i>
            </div>
            <div class="item-info">
                <div class="item-name">${name}</div>
                <div class="item-details">
                    Quantité: ${quantity} × ${parseFloat(price).toLocaleString('fr-FR')} F
                    ${notes ? '<br><small>' + notes + '</small>' : ''}
                </div>
            </div>
            <div class="item-price">
                ${total.toLocaleString('fr-FR')} F
            </div>
            <button type="button" class="btn-remove" onclick="removeItem('${itemId}')">
                <i class="bi bi-trash-fill"></i>
            </button>
        </li>
    `;
    
    // Supprimer l'état vide si présent
    const emptyState = document.getElementById('emptyState');
    if (emptyState) {
        emptyState.remove();
    }
    
    // Ajouter l'item à la liste
    document.getElementById('itemsList').insertAdjacentHTML('beforeend', itemHtml);
    
    // Ajouter les inputs cachés au formulaire
    const form = document.getElementById('factureForm');
    const hiddenInputs = `
        <input type="hidden" name="items[${itemId}][type]" value="${type}">
        <input type="hidden" name="items[${itemId}][medicament_id]" value="${medicamentId || ''}">
        <input type="hidden" name="items[${itemId}][name]" value="${name}">
        <input type="hidden" name="items[${itemId}][quantity]" value="${quantity}">
        <input type="hidden" name="items[${itemId}][price]" value="${price}">
        <input type="hidden" name="items[${itemId}][notes]" value="${notes}">
    `;
    form.insertAdjacentHTML('beforeend', hiddenInputs);
    
    // Réinitialiser le formulaire et fermer le modal
    document.getElementById('addItemForm').reset();
    document.getElementById('medicamentSelect').classList.add('d-none');
    document.getElementById('customFields').classList.add('d-none');
    const modal = bootstrap.Modal.getInstance(document.getElementById('addItemModal'));
    modal.hide();
}

// Supprimer un item
function removeItem(itemId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
        const item = document.querySelector(`[data-item-id="${itemId}"]`);
        if (item) {
            item.remove();
            
            // Supprimer aussi les inputs cachés du formulaire
            const form = document.getElementById('factureForm');
            const hiddenInputs = form.querySelectorAll(`input[name^="items[${itemId}]"]`);
            hiddenInputs.forEach(input => input.remove());
            
            // Si plus d'items, afficher l'état vide
            const itemsList = document.getElementById('itemsList');
            if (itemsList.children.length === 0) {
                itemsList.innerHTML = `
                    <li class="empty-state" id="emptyState">
                        <i class="bi bi-inbox"></i>
                        <p>Aucun médicament ou prescription ajouté</p>
                        <small>Cliquez sur "Ajouter un élément" pour commencer</small>
                    </li>
                `;
            }
        }
    }
}
</script>
@endpush
