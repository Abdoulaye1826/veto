@extends('layouts.app')

@section('title', 'Modifier l\'ordonnance')

@section('content')


<div class="page-header">
    <h1>
        <i class="bi bi-prescription2"></i>
        Modifier l'ordonnance
    </h1>
    <a href="{{ route('ordonnances.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left me-2"></i>
        Retour
    </a>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h5>
            <i class="bi bi-clipboard-check"></i>
            Informations de l'ordonnance
        </h5>
    </div>
    <div class="form-card-body">
        <form action="{{ route('ordonnances.update', $ordonnance) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Patient -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-egg-fill"></i>
                    Patient
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">
                            <i class="bi bi-egg"></i>
                            Patient <span class="required-mark">*</span>
                        </label>
                        <select name="patient_id"
                                class="form-select @error('patient_id') is-invalid @enderror"
                                required>
                            <option value="">Sélectionner un patient...</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" @selected(old('patient_id', $ordonnance->patient_id) == $patient->id)>
                                    {{ $patient->nom }} - {{ $patient->client->nom_complet }}
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="veterinaire_id">Vétérinaire prescripteur <span class="required-mark">*</span></label>
                        <select name="veterinaire_id" id="veterinaire_id" class="form-select" required>
                            <option value="">Sélectionner un vétérinaire...</option>
                            @foreach($veterinaires as $veterinaire)
                                <option value="{{ $veterinaire->id }}" @selected(old('veterinaire_id', $ordonnance->veterinaire_id) == $veterinaire->id)>
                                    {{ $veterinaire->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Informations de l'ordonnance -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-calendar"></i>
                    Ordonnance
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-calendar-event"></i>
                            Date de l'ordonnance <span class="required-mark">*</span>
                        </label>
                        <input type="date"
                               name="date_ordonnance"
                               class="form-control @error('date_ordonnance') is-invalid @enderror"
                               value="{{ old('date_ordonnance', $ordonnance->date_ordonnance->format('Y-m-d')) }}"
                               required>
                        @error('date_ordonnance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Observations -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-clipboard-pulse"></i>
                    Observations
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">
                            <i class="bi bi-card-text"></i>
                            Observations et recommandations
                        </label>
                        <textarea name="observations"
                                  class="form-control @error('observations') is-invalid @enderror"
                                  rows="5"
                                  placeholder="Notes, recommandations, posologie...">{{ old('observations', $ordonnance->observations) }}</textarea>
                        @error('observations')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="help-text">
                            <i class="bi bi-info-circle"></i>
                            Vous pouvez ajouter des détails supplémentaires ici
                        </div>
                    </div>
                </div>
            </div>



            <!-- Médicaments prescrits (édition) -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-capsule-pill"></i>
                    Médicaments prescrits
                </div>
                <div class="medications-toolbar">
                    <div class="medications-hint">
                        <i class="bi bi-info-circle"></i>
                        Liste des médicaments ajoutés à cette ordonnance
                    </div>
                    <button type="button" class="btn btn-add-medication" data-bs-toggle="modal" data-bs-target="#addMedicationModal">
                        <i class="bi bi-plus-circle-fill"></i>
                        Ajouter un médicament
                    </button>
                </div>
                <div class="medications-list" id="medicationsList">
                    @if($ordonnance->items->count() > 0)
                        @foreach($ordonnance->items as $item)
                            <div class="medication-item beautiful-medication" data-index="{{ $item->id }}">
                                <div class="medication-info">
                                    <div class="medication-header">
                                        <span class="medication-icon">
                                            <i class="bi bi-capsule"></i>
                                        </span>
                                        <span class="medication-title">
                                            {{ $item->medicament->nom ?? 'Médicament supprimé' }}
                                        </span>
                                        <span class="badge-med-unit">{{ $item->medicament->unite_mesure ?? 'unité' }}</span>
                                    </div>
                                    <div class="medication-body">
                                        <div class="medication-row">
                                            <span class="medication-label">Dose :</span>
                                            <span class="medication-value">{{ $item->dose_utilisee }} {{ $item->medicament->unite_mesure ?? 'unité' }}</span>
                                        </div>
                                        <div class="medication-row">
                                            <span class="medication-label">Prix unitaire :</span>
                                            <span class="medication-value">{{ number_format($item->prix_vente_unitaire, 0, ',', ' ') }} FCFA</span>
                                        </div>
                                        @if($item->instructions)
                                            <div class="medication-row">
                                                <span class="medication-label">Instructions :</span>
                                                <span class="medication-value">{{ $item->instructions }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <button type="button" class="btn-remove-med" onclick="removeMedication(this)" title="Supprimer">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                                <input type="hidden" name="medications_existing[{{ $item->id }}][medicament_id]" value="{{ $item->medicament_id }}">
                                <input type="hidden" name="medications_existing[{{ $item->id }}][dose_utilisee]" value="{{ $item->dose_utilisee }}">
                                <input type="hidden" name="medications_existing[{{ $item->id }}][prix_vente_unitaire]" value="{{ $item->prix_vente_unitaire }}">
                                <input type="hidden" name="medications_existing[{{ $item->id }}][instructions]" value="{{ $item->instructions }}">
                                <input type="hidden" name="medications_existing[{{ $item->id }}][voie_administration]" value="{{ $item->voie_administration }}">
                                <input type="hidden" name="medications_existing[{{ $item->id }}][frequence]" value="{{ $item->frequence }}">
                                <input type="hidden" name="medications_existing[{{ $item->id }}][duree_traitement]" value="{{ $item->duree_traitement }}">
                                <input type="hidden" name="medications_existing[{{ $item->id }}][delai_attente]" value="{{ $item->delai_attente }}">
                                <input type="hidden" name="medications_existing[{{ $item->id }}][quantite_totale]" value="{{ $item->quantite_totale }}">
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p class="mb-0">Aucun médicament ajouté</p>
                        </div>
                    @endif
                </div>
                <div class="row g-3 mt-2">
                    <div class="col-12">
                        <label class="form-label" for="medicaments_hors_stock">
                            <i class="bi bi-pencil-square"></i>
                            Médicaments prescrits hors stock
                        </label>
                        <textarea name="medicaments_hors_stock"
                                  id="medicaments_hors_stock"
                                  class="form-control @error('medicaments_hors_stock') is-invalid @enderror"
                                  rows="3"
                                  maxlength="10000"
                                  placeholder="Saisir les médicaments indisponibles au cabinet, avec leur dosage et leur posologie (un médicament par ligne).">{{ old('medicaments_hors_stock', $ordonnance->medicaments_hors_stock) }}</textarea>
                        @error('medicaments_hors_stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="help-text">
                            <i class="bi bi-info-circle"></i>
                            Ces prescriptions libres apparaîtront sur l'ordonnance, sans modifier le stock ni le montant des médicaments du cabinet.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Ajouter Médicament -->
            <div class="modal fade" id="addMedicationModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="bi bi-capsule-pill"></i>
                                Ajouter un médicament
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label" for="routeInput">Voie d’administration</label>
                                <input type="text" class="form-control" id="routeInput" placeholder="Ex. voie orale">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="frequencyInput">Fréquence</label>
                                <input type="text" class="form-control" id="frequencyInput" placeholder="Ex. matin et soir">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="durationInput">Durée</label>
                                <input type="text" class="form-control" id="durationInput" placeholder="Ex. pendant 5 jours">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="quantityTotalInput">Quantité totale prescrite</label>
                                <input type="number" min="0.01" step="0.01" class="form-control" id="quantityTotalInput">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="waitingPeriodInput">Délai d’attente avant consommation</label>
                                <input type="text" class="form-control" id="waitingPeriodInput" placeholder="Ex. viande : 7 jours">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="medicationSearch">
                                    <i class="bi bi-search"></i>
                                    Rechercher par médicament ou firme
                                </label>
                                <input type="search" class="form-control mb-2" id="medicationSearch" placeholder="Nom du médicament ou de la firme...">
                                <label class="form-label">
                                    <i class="bi bi-capsule"></i>
                                    Médicament <span class="required-mark">*</span>
                                </label>
                                <select class="form-select" id="medicationSelect">
                                    <option value="">Sélectionner...</option>
                                    @foreach($medicaments as $medicament)
                                        @php
                                            $typePrelevement = optional($medicament->prelevements->first())->type_medicament;
                                            $unitLabel = match($typePrelevement) {
                                                'liquide' => 'ml',
                                                'comprime' => 'comprimé',
                                                'sachet' => 'sachet',
                                                default => 'unité'
                                            };
                                        @endphp
                                        <option value="{{ $medicament->id }}" 
                                                data-name="{{ $medicament->nom }}"
                                                data-firm="{{ $medicament->firme->nom ?? '' }}"
                                                data-unit="{{ $unitLabel }}">
                                            {{ $medicament->nom }} — {{ $medicament->firme->nom ?? 'Firme non renseignée' }} ({{ $unitLabel }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-droplet"></i>
                                    Dose utilisée <span class="required-mark">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="doseInput" step="0.01" min="0.01" placeholder="0.00">
                                    <span class="input-group-text" id="doseUnit">unité</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-cash-coin"></i>
                                    Prix de vente unitaire <span class="required-mark">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="priceInput" step="1" min="1" placeholder="0">
                                    <span class="input-group-text">FCFA</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-file-text"></i>
                                    Instructions / Posologie
                                </label>
                                <textarea class="form-control" id="instructionsInput" rows="3" placeholder="2x par jour après les repas..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle me-2"></i>
                                Annuler
                            </button>
                            <button type="button" class="btn btn-modal-add" onclick="addMedication()">
                                <i class="bi bi-plus-circle-fill me-2"></i>
                                Ajouter
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
            let medicationCounter = 0;
            const medicationSearch = document.getElementById('medicationSearch');
            const medicationSelect = document.getElementById('medicationSelect');

            function filterMedicationOptions() {
                const searchTerm = medicationSearch.value.trim().toLocaleLowerCase();

                Array.from(medicationSelect.options).forEach(function(option) {
                    if (!option.value) {
                        return;
                    }

                    const searchableText = `${option.dataset.name || ''} ${option.dataset.firm || ''}`.toLocaleLowerCase();
                    option.hidden = searchTerm !== '' && !searchableText.includes(searchTerm);
                });

                if (medicationSelect.selectedIndex > 0 && medicationSelect.options[medicationSelect.selectedIndex].hidden) {
                    medicationSelect.value = '';
                }
            }

            medicationSearch.addEventListener('input', filterMedicationOptions);

            medicationSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const unit = selectedOption.getAttribute('data-unit') || 'unité';
                document.getElementById('doseUnit').textContent = unit;
            });

            function addMedication() {
                const select = document.getElementById('medicationSelect');
                const dose = document.getElementById('doseInput');
                const price = document.getElementById('priceInput');
                const fields = {
                    medicament_id: select.value,
                    dose_utilisee: dose.value,
                    prix_vente_unitaire: price.value,
                    instructions: document.getElementById('instructionsInput').value.trim(),
                    voie_administration: document.getElementById('routeInput').value.trim(),
                    frequence: document.getElementById('frequencyInput').value.trim(),
                    duree_traitement: document.getElementById('durationInput').value.trim(),
                    quantite_totale: document.getElementById('quantityTotalInput').value,
                    delai_attente: document.getElementById('waitingPeriodInput').value.trim()
                };
                if (!fields.medicament_id || !fields.dose_utilisee || !fields.prix_vente_unitaire) {
                    alert('Veuillez remplir tous les champs obligatoires');
                    return;
                }
                const selectedOption = select.options[select.selectedIndex];
                const medName = selectedOption.dataset.name || 'Médicament';
                const unit = selectedOption.getAttribute('data-unit') || 'unité';
                const index = medicationCounter++;
                const medicationItem = document.createElement('div');
                medicationItem.className = 'medication-item';
                medicationItem.dataset.index = index;
                const info = document.createElement('div');
                info.className = 'medication-info';
                const title = document.createElement('div');
                title.className = 'medication-title';
                title.textContent = medName;
                const details = document.createElement('div');
                details.className = 'medication-details';
                details.textContent = [
                    `Dose : ${fields.dose_utilisee} ${unit}`,
                    fields.voie_administration && `Voie : ${fields.voie_administration}`,
                    fields.frequence,
                    fields.duree_traitement && `Durée : ${fields.duree_traitement}`,
                    fields.instructions,
                    fields.delai_attente && `Délai d’attente : ${fields.delai_attente}`
                ].filter(Boolean).join(' · ');
                info.append(title, details);
                medicationItem.append(info);
                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'btn-remove-med';
                removeButton.textContent = 'Retirer';
                removeButton.addEventListener('click', () => removeMedication(removeButton));
                medicationItem.append(removeButton);
                Object.entries(fields).forEach(([name, value]) => {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = `medications_new[${index}][${name}]`;
                    hidden.value = value;
                    medicationItem.append(hidden);
                });

                const listContainer = document.getElementById('medicationsList');
                const emptyState = listContainer.querySelector('.empty-state');
                if (emptyState) {
                    emptyState.remove();
                }
                listContainer.appendChild(medicationItem);
                select.value = '';
                medicationSearch.value = '';
                filterMedicationOptions();
                dose.value = '';
                price.value = '';
                ['instructionsInput', 'routeInput', 'frequencyInput', 'durationInput', 'quantityTotalInput', 'waitingPeriodInput']
                    .forEach(id => document.getElementById(id).value = '');
                document.getElementById('doseUnit').textContent = 'unité';
                bootstrap.Modal.getInstance(document.getElementById('addMedicationModal')).hide();
            }

            function removeMedication(button) {
                const item = button.closest('.medication-item');
                item.remove();
                const listContainer = document.getElementById('medicationsList');
                if (listContainer.children.length === 0) {
                    listContainer.innerHTML = `
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p class="mb-0">Aucun médicament ajouté</p>
                        </div>
                    `;
                }
            }
            </script>

            <!-- Prix -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-cash-coin"></i>
                    Tarification
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="bi bi-tag"></i>
                            Prix de l'ordonnance
                        </label>
                        <div class="input-group">
                            <input type="number"
                                   name="prix"
                                   step="0.01"
                                   min="0"
                                   class="form-control @error('prix') is-invalid @enderror"
                                   placeholder="0.00"
                                   value="{{ old('prix', $ordonnance->prix) }}">
                            <span class="input-group-text">FCFA</span>
                        </div>
                        @error('prix')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="help-text">
                            <i class="bi bi-info-circle"></i>
                            Champ optionnel - Sera ajouté au chiffre d'affaires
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
                <a href="{{ route('ordonnances.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle me-2"></i>
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

