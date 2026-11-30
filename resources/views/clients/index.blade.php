@extends('layouts.app')

@section('title', 'Clients')

@section('content')
<x-page-header
    title="Clients"
    description="Coordonnées et suivi des propriétaires."
    :breadcrumbs="[['label' => 'Accueil', 'url' => route('dashboard')], ['label' => 'Clients']]"
>
    <x-slot:actions>
        <x-button :href="route('clients.create')" icon="bi-plus-lg">Nouveau client</x-button>
    </x-slot:actions>
</x-page-header>

<div class="client-stats">
    <x-stat-card
        label="Total clients"
        :value="number_format($clients->total(), 0, ',', ' ')"
        icon="bi-people"
    />
    <x-stat-card
        label="Résultats affichés"
        :value="number_format($clients->count(), 0, ',', ' ')"
        icon="bi-funnel"
    />
</div>

<x-filter-bar :action="route('clients.index')" aria-label="Filtrer les clients">
    <div class="ui-form-field">
        <label class="ui-form-field__label" for="client-search">Rechercher</label>
        <input
            id="client-search"
            type="search"
            name="search"
            class="ui-field"
            placeholder="Nom, prénom, téléphone ou e-mail"
            value="{{ request('search') }}"
        >
    </div>
    <div class="ui-form-field">
        <label class="ui-form-field__label" for="client-region">Région</label>
        <select id="client-region" name="region" class="ui-field">
            <option value="">Toutes les régions</option>
            @foreach($regions as $r)
                <option value="{{ $r }}" @selected(request('region') === $r)>{{ $r }}</option>
            @endforeach
        </select>
    </div>
    <div class="ui-filter-bar__actions">
        <x-button type="submit" icon="bi-funnel">Filtrer</x-button>
        @if(request()->hasAny(['search', 'region']))
            <x-button :href="route('clients.index')" variant="secondary">Réinitialiser</x-button>
        @endif
    </div>
</x-filter-bar>

<x-card flush>
    <x-table aria-label="Liste des clients">
        <caption class="visually-hidden">Clients, coordonnées, localisation et actions disponibles.</caption>
        <thead>
            <tr>
                <th scope="col">Client</th>
                <th scope="col">Contact</th>
                <th scope="col">Localisation</th>
                <th scope="col" class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
                <tr>
                    <td>
                        <span class="ui-table__primary">{{ $client->prenom }} {{ $client->nom }}</span>
                    </td>
                    <td>
                        <div class="client-contact">
                            <span class="client-contact__line">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                <span>{{ $client->telephone }}</span>
                            </span>
                            @if($client->email)
                                <span class="ui-table__secondary">{{ $client->email }}</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($client->region || $client->ville)
                            <span class="client-location">
                                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                {{ $client->region ?? '—' }} / {{ $client->ville ?? '—' }}
                            </span>
                        @else
                            <span class="u-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="client-actions">
                            <a
                                href="{{ route('clients.show', $client) }}"
                                class="ui-icon-button"
                                aria-label="Voir les détails de {{ $client->nom_complet }}"
                                title="Voir les détails"
                            >
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </a>
                            <a
                                href="{{ route('clients.edit', $client) }}"
                                class="ui-icon-button"
                                aria-label="Modifier {{ $client->nom_complet }}"
                                title="Modifier"
                            >
                                <i class="bi bi-pencil" aria-hidden="true"></i>
                            </a>
                            <form
                                action="{{ route('clients.destroy', $client) }}"
                                method="POST"
                                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="ui-icon-button ui-icon-button--danger"
                                    aria-label="Supprimer {{ $client->nom_complet }}"
                                    title="Supprimer"
                                >
                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        <x-empty-state
                            icon="bi-person-lines-fill"
                            title="Aucun client trouvé"
                            :description="request()->hasAny(['search', 'region'])
                                ? 'Aucun résultat ne correspond à vos critères de recherche.'
                                : 'Commencez par ajouter votre premier client.'"
                        />
                    </td>
                </tr>
            @endforelse
        </tbody>
    </x-table>

    @if($clients->hasPages())
        <div class="ui-pagination">
            {{ $clients->links() }}
        </div>
    @endif
</x-card>
@endsection
