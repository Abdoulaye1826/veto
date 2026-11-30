@extends('layouts.app')

@section('title', 'Nouveau client')

@section('content')
<x-page-header
    title="Nouveau client"
    description="Renseignez les coordonnées du propriétaire."
    :breadcrumbs="[
        ['label' => 'Accueil', 'url' => route('dashboard')],
        ['label' => 'Clients', 'url' => route('clients.index')],
        ['label' => 'Nouveau client'],
    ]"
>
    <x-slot:actions>
        <x-button :href="route('clients.index')" variant="secondary" icon="bi-arrow-left">
            Retour à la liste
        </x-button>
    </x-slot:actions>
</x-page-header>

<x-card title="Informations du client" description="Les champs marqués d’un astérisque sont obligatoires.">
    <form action="{{ route('clients.store') }}" method="POST">
        @csrf

        <x-form-section
            title="Identité"
            description="Informations permettant d’identifier le propriétaire."
        >
            <x-form-group id="nom" label="Nom" required :error="$errors->first('nom')">
                <input
                    id="nom"
                    type="text"
                    name="nom"
                    class="ui-field"
                    value="{{ old('nom') }}"
                    placeholder="Nom"
                    aria-invalid="{{ $errors->has('nom') ? 'true' : 'false' }}"
                    @if($errors->has('nom')) aria-describedby="nom-error" @endif
                    required
                >
            </x-form-group>

            <x-form-group id="prenom" label="Prénom" required :error="$errors->first('prenom')">
                <input
                    id="prenom"
                    type="text"
                    name="prenom"
                    class="ui-field"
                    value="{{ old('prenom') }}"
                    placeholder="Prénom"
                    aria-invalid="{{ $errors->has('prenom') ? 'true' : 'false' }}"
                    @if($errors->has('prenom')) aria-describedby="prenom-error" @endif
                    required
                >
            </x-form-group>
        </x-form-section>

        <x-form-section
            title="Contact"
            description="Au moins un numéro de téléphone est requis."
        >
            <x-form-group id="telephone" label="Téléphone" required :error="$errors->first('telephone')">
                <input
                    id="telephone"
                    type="text"
                    name="telephone"
                    class="ui-field"
                    value="{{ old('telephone') }}"
                    placeholder="+221 XX XXX XX XX"
                    autocomplete="tel"
                    aria-invalid="{{ $errors->has('telephone') ? 'true' : 'false' }}"
                    @if($errors->has('telephone')) aria-describedby="telephone-error" @endif
                    required
                >
            </x-form-group>

            <x-form-group id="email" label="Adresse e-mail" :error="$errors->first('email')">
                <input
                    id="email"
                    type="email"
                    name="email"
                    class="ui-field"
                    value="{{ old('email') }}"
                    placeholder="nom@exemple.com"
                    autocomplete="email"
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    @if($errors->has('email')) aria-describedby="email-error" @endif
                >
            </x-form-group>
        </x-form-section>

        <x-form-section
            title="Localisation"
            description="Adresse du propriétaire, si elle est disponible."
        >
            <x-form-group id="adresse" label="Adresse" class="ui-form-field--full">
                <textarea
                    id="adresse"
                    name="adresse"
                    class="ui-field"
                    rows="3"
                    autocomplete="street-address"
                    placeholder="Adresse complète"
                >{{ old('adresse') }}</textarea>
            </x-form-group>

            <x-form-group id="region" label="Région">
                <input
                    id="region"
                    type="text"
                    name="region"
                    class="ui-field"
                    value="{{ old('region') }}"
                    autocomplete="address-level1"
                    placeholder="Ex. : Dakar"
                >
            </x-form-group>

            <x-form-group id="ville" label="Ville">
                <input
                    id="ville"
                    type="text"
                    name="ville"
                    class="ui-field"
                    value="{{ old('ville') }}"
                    autocomplete="address-level2"
                    placeholder="Ex. : Plateau"
                >
            </x-form-group>
        </x-form-section>

        <div class="ui-form-actions">
            <x-button :href="route('clients.index')" variant="secondary">Annuler</x-button>
            <x-button type="submit" icon="bi-check-lg">Enregistrer le client</x-button>
        </div>
    </form>
</x-card>
@endsection
