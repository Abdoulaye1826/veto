@extends('layouts.app')

@section('title', 'Ordonnance ' . $ordonnance->id)
@section('body-class', 'document-page')

@push('styles')
    @include('documents.layouts.browser-styles')
@endpush

@section('content')
<div class="document-actions">
    <h1 class="h5 mb-0">Ordonnance {{ $document['display_number'] }}</h1>
    <div class="document-actions__buttons">
        <a class="ui-button ui-button--secondary" href="{{ route('ordonnances.index') }}">Retour</a>
        <button class="ui-button ui-button--secondary" type="button" onclick="window.print()">Imprimer</button>
        <a class="ui-button ui-button--secondary" href="{{ $pdfUrl }}">Télécharger le PDF</a>
        <a class="ui-button ui-button--secondary" href="{{ route('ordonnances.edit', $ordonnance) }}">Modifier</a>
        @if($whatsAppUrl)
            <a class="ui-button ui-button--secondary" href="{{ $whatsAppUrl }}" target="_blank" rel="noopener">Envoyer par WhatsApp</a>
        @elseif($whatsAppInvalid)
            <span class="document-secondary" title="Vérifiez le numéro de téléphone et son indicatif">Numéro WhatsApp invalide</span>
        @endif
        <form action="{{ route('ordonnances.destroy', $ordonnance) }}" method="POST" onsubmit="return confirm('Supprimer cette ordonnance ?');">
            @csrf
            @method('DELETE')
            <button class="ui-button ui-button--secondary" type="submit">Supprimer</button>
        </form>
    </div>
</div>

@include('documents.ordonnance', ['document' => $document])
@endsection
