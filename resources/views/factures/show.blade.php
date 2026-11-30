@extends('layouts.app')

@section('title', 'Facture ' . $facture->numero)
@section('body-class', 'document-page')

@push('styles')
    @include('documents.layouts.browser-styles')
@endpush

@section('content')
<div class="document-actions">
    <h1 class="h5 mb-0">Facture {{ $document['display_number'] }}</h1>
    <div class="document-actions__buttons">
        <a class="ui-button ui-button--secondary" href="{{ route('factures.index') }}">Retour</a>
        <button class="ui-button ui-button--secondary" type="button" onclick="window.print()">Imprimer</button>
        <a class="ui-button ui-button--secondary" href="{{ $pdfUrl }}">Télécharger le PDF</a>
        @if($whatsAppUrl)
            <a class="ui-button ui-button--secondary" href="{{ $whatsAppUrl }}" target="_blank" rel="noopener">Envoyer par WhatsApp</a>
        @elseif($whatsAppInvalid)
            <span class="document-secondary" title="Vérifiez le numéro de téléphone et son indicatif">Numéro WhatsApp invalide</span>
        @endif
        @if(!$facture->isPayee())
            <form action="{{ route('factures.record-payment', $facture) }}" method="POST" class="d-flex flex-wrap gap-2">
                @csrf
                <label class="visually-hidden" for="payment-amount">Montant reçu</label>
                <input class="form-control" id="payment-amount" type="number" step="0.01" min="0.01" name="montant" placeholder="Montant reçu" required>
                <label class="visually-hidden" for="payment-method">Mode de paiement</label>
                <select class="form-select" id="payment-method" name="mode_paiement" required>
                    @foreach(\App\Models\Facture::modesPaiement() as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
                <button class="ui-button ui-button--primary" type="submit">Enregistrer un paiement</button>
            </form>
        @endif
        @if(!$facture->isIssued())
            <a class="ui-button ui-button--secondary" href="{{ route('factures.edit', $facture) }}">Modifier</a>
        @endif
    </div>
</div>

@include('documents.facture', ['document' => $document])
@endsection
