@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<x-page-header
    title="Tableau de bord"
    description="Activité du cabinet et points nécessitant un suivi."
/>

<section class="dashboard-metrics" aria-label="Indicateurs du jour">
    <x-stat-card
        label="Clients aujourd’hui"
        :value="number_format($stats['clients_aujourd_hui'], 0, ',', ' ')"
        icon="bi-people"
    />
    <x-stat-card
        label="Consultations aujourd’hui"
        :value="number_format($stats['consultations_aujourd_hui'], 0, ',', ' ')"
        icon="bi-clipboard2-pulse"
    />
    <x-stat-card
        label="Chiffre d’affaires journalier"
        :value="number_format($stats['ca_journalier'], 0, ',', ' ').' F'"
        icon="bi-currency-exchange"
    />
    <x-stat-card
        label="Factures impayées"
        :value="number_format($totalFacturesImpayees, 0, ',', ' ').' F'"
        icon="bi-receipt"
    />
</section>

<section class="dashboard-secondary-metrics" aria-label="Valeur des prélèvements">
    <x-stat-card
        label="Prélèvements du jour"
        :value="number_format($valeurPrelevementsJour, 0, ',', ' ').' F'"
        note="Hors chiffre d’affaires"
        icon="bi-box-arrow-in-down"
    />
    <x-stat-card
        label="Prélèvements du mois"
        :value="number_format($valeurPrelevementsMois, 0, ',', ' ').' F'"
        note="Hors chiffre d’affaires"
        icon="bi-box-arrow-in-down"
    />
</section>

<div class="dashboard-panels">
    <x-card
        title="Chiffre d’affaires par jour"
        description="Évolution sur les 30 derniers jours."
        class="dashboard-panel--wide"
    >
        <div class="dashboard-chart" role="group" aria-label="Graphique du chiffre d’affaires par jour">
            <canvas
                id="chartCA"
                role="img"
                aria-label="Courbe du chiffre d’affaires des 30 derniers jours, en francs."
            >Graphique du chiffre d’affaires par jour.</canvas>
        </div>
        <div class="visually-hidden">
            <table>
                <caption>Données du chiffre d’affaires quotidien</caption>
                <thead><tr><th scope="col">Date</th><th scope="col">Montant en francs</th></tr></thead>
                <tbody>
                    @foreach($caParJour as $date => $montant)
                        <tr><th scope="row">{{ $date }}</th><td>{{ $montant }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <x-card
        title="Types de consultation"
        description="Répartition pour le mois en cours."
        class="dashboard-panel--narrow"
    >
        @if($repartitionTypes)
            <div class="dashboard-chart dashboard-chart--compact">
                <canvas
                    id="chartTypes"
                    role="img"
                    aria-label="Répartition des consultations par type."
                >Répartition des consultations par type.</canvas>
            </div>
        @else
            <x-empty-state
                icon="bi-pie-chart"
                title="Aucune consultation ce mois-ci"
            />
        @endif
        <div class="visually-hidden">
            <table>
                <caption>Nombre de consultations par type</caption>
                <thead><tr><th scope="col">Type</th><th scope="col">Nombre</th></tr></thead>
                <tbody>
                    @foreach($repartitionTypes as $type => $total)
                        <tr><th scope="row">{{ $type }}</th><td>{{ $total }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>
</div>

<div class="dashboard-panels">
    <x-card
        title="Chiffre d’affaires mensuel"
        :description="now()->translatedFormat('F Y')"
        class="dashboard-panel--half"
    >
        <div class="dashboard-monthly-value">
            {{ number_format($caMensuel, 0, ',', ' ') }} F
        </div>
    </x-card>

    <x-card
        title="Patients par région"
        description="Répartition des patients selon la région renseignée."
        class="dashboard-panel--half"
    >
        @if($repartitionRegions)
            <div class="dashboard-chart dashboard-chart--compact">
                <canvas
                    id="chartRegions"
                    role="img"
                    aria-label="Nombre de patients par région."
                >Nombre de patients par région.</canvas>
            </div>
        @else
            <x-empty-state
                icon="bi-bar-chart"
                title="Aucune région renseignée"
            />
        @endif
        <div class="visually-hidden">
            <table>
                <caption>Nombre de patients par région</caption>
                <thead><tr><th scope="col">Région</th><th scope="col">Nombre de patients</th></tr></thead>
                <tbody>
                    @foreach($repartitionRegions as $region => $total)
                        <tr><th scope="row">{{ $region }}</th><td>{{ $total }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>
</div>

<div class="dashboard-panels">
    <x-card
        title="Médicaments proches de l’expiration"
        description="Échéance dans les 30 prochains jours."
        class="dashboard-panel--half"
        flush
    >
        <x-slot:actions>
            <x-button
                :href="route('medicaments.index').'?expiration=proche'"
                variant="tertiary"
                size="sm"
                icon="bi-arrow-right"
            >
                Voir tout
            </x-button>
        </x-slot:actions>
        @forelse($medicamentsExpiration->take(5) as $m)
            <div class="dashboard-alert-row">
                <span class="dashboard-alert-row__title">{{ $m->nom }}</span>
                <x-badge variant="warning">
                    Expire le {{ $m->date_expiration?->format('d/m/Y') }}
                </x-badge>
            </div>
        @empty
            <x-empty-state
                icon="bi-calendar-check"
                title="Aucun médicament proche de l’expiration"
            />
        @endforelse
    </x-card>

    <x-card
        title="Stock critique"
        description="Médicaments au seuil d’alerte ou en dessous."
        class="dashboard-panel--half"
        flush
    >
        <x-slot:actions>
            <x-button :href="route('medicaments.index')" variant="tertiary" size="sm" icon="bi-arrow-right">
                Voir tout
            </x-button>
        </x-slot:actions>
        @forelse($medicamentsStockCritique->take(5) as $m)
            <div class="dashboard-alert-row">
                <div>
                    <span class="dashboard-alert-row__title">{{ $m->nom }}</span>
                    <span class="dashboard-alert-row__meta">Firme : {{ $m->firme->nom ?? 'Non renseignée' }}</span>
                </div>
                <x-badge variant="danger">
                    Stock {{ $m->stock }} / seuil {{ $m->stock_alerte }}
                </x-badge>
            </div>
        @empty
            <x-empty-state
                icon="bi-check-circle"
                title="Aucun stock critique"
            />
        @endforelse
    </x-card>
</div>

<script type="application/json" id="dashboard-chart-data">{
    "types": @json($repartitionTypes),
    "ca": @json($caParJour),
    "regions": @json($repartitionRegions)
}</script>
@endsection
