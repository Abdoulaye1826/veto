@extends('layouts.app')

@section('title', $client->nom_complet)

@section('content')
<x-page-header
    :title="$client->nom_complet"
    description="Fiche propriétaire et animaux associés."
    :breadcrumbs="[
        ['label' => 'Accueil', 'url' => route('dashboard')],
        ['label' => 'Clients', 'url' => route('clients.index')],
        ['label' => $client->nom_complet],
    ]"
>
    <x-slot:actions>
        <x-button :href="route('clients.edit', $client)" variant="secondary" icon="bi-pencil">
            Modifier
        </x-button>
        <x-button :href="route('clients.index')" variant="tertiary" icon="bi-arrow-left">
            Retour
        </x-button>
    </x-slot:actions>
</x-page-header>

<div class="client-detail-grid">
    <x-card title="Coordonnées">
        <x-description-list :items="[
            ['label' => 'Téléphone', 'value' => $client->telephone],
            ['label' => 'E-mail', 'value' => $client->email],
            ['label' => 'Adresse', 'value' => $client->adresse],
            ['label' => 'Région', 'value' => $client->region],
            ['label' => 'Ville', 'value' => $client->ville],
        ]" />
    </x-card>

    <x-card flush>
        <x-slot:header>
            <div>
                <h2 class="ui-card__heading">Animaux</h2>
                <p class="ui-card__description">{{ $client->patients->count() }} animal{{ $client->patients->count() > 1 ? 'x' : '' }}</p>
            </div>
        </x-slot:header>
        <x-slot:actions>
            <x-button
                :href="route('patients.create').'?client_id='.$client->id"
                variant="secondary"
                size="sm"
                icon="bi-plus-lg"
            >
                Ajouter un animal
            </x-button>
        </x-slot:actions>

        @forelse($client->patients as $p)
            <div class="client-patient">
                <div>
                    <a href="{{ route('patients.show', $p) }}" class="client-patient__name">
                        {{ $p->nom }}
                    </a>
                    <span class="client-patient__meta">
                        {{ $p->espece }}@if($p->race) · {{ $p->race }}@endif
                    </span>
                </div>
                <x-badge variant="neutral">
                    {{ $p->consultations->count() }} consultation{{ $p->consultations->count() > 1 ? 's' : '' }}
                </x-badge>
            </div>
        @empty
            <x-empty-state
                icon="bi-heart-pulse"
                title="Aucun animal enregistré"
                description="Ajoutez un animal pour commencer son suivi."
            />
        @endforelse
    </x-card>
</div>
@endsection
