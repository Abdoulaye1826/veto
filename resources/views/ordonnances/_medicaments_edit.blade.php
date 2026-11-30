
@php
	// Liste des médicaments disponibles et ceux déjà prescrits
	$allMedicaments = isset($medicaments) ? $medicaments : \App\Models\Medicament::orderBy('nom')->get();
	$ordonnanceItems = $ordonnance->items->keyBy('medicament_id');
@endphp

<div class="form-section">
	<div class="section-title">
		<i class="bi bi-capsule"></i>
		Médicaments prescrits
	</div>
	<div class="row g-3" id="medicaments-list">
		@foreach($allMedicaments as $medicament)
			@php
				$item = $ordonnanceItems->get($medicament->id);
			@endphp
			<div class="col-md-6">
				<div class="card mb-3">
					<div class="card-body">
						<h6>{{ $medicament->nom }} <span class="badge bg-info">{{ $medicament->unite_mesure ?? 'unité' }}</span></h6>
						<div class="mb-2">
							<label class="form-label">Dose utilisée ({{ $medicament->unite_mesure ?? 'unité' }})</label>
							<input type="number" step="0.01" min="0" name="ordonnance_items[{{ $medicament->id }}][dose_utilisee]" class="form-control" placeholder="Dose utilisée" value="{{ old('ordonnance_items.' . $medicament->id . '.dose_utilisee', $item ? $item->dose_utilisee : '') }}">
						</div>
						<div class="mb-2">
							<label class="form-label">Prix de vente unitaire ({{ $medicament->unite_mesure ?? 'unité' }})</label>
							<input type="number" step="0.01" min="0" name="ordonnance_items[{{ $medicament->id }}][prix_vente_unitaire]" class="form-control" placeholder="Prix de vente unitaire" value="{{ old('ordonnance_items.' . $medicament->id . '.prix_vente_unitaire', $item ? $item->prix_vente_unitaire : '') }}">
						</div>
						@if($item)
							<div class="mb-2 text-success small">
								<i class="bi bi-check-circle"></i> Déjà prescrit dans cette ordonnance
							</div>
						@endif
					</div>
				</div>
			</div>
		@endforeach
	</div>
</div>
