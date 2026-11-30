<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Design system - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<main class="design-system-preview">
    <x-page-header
        title="Design system"
        description="Aperçu local des tokens et composants de l’interface."
    />

    <div class="design-system-grid">
        <x-card title="Boutons">
            <div class="design-system-row">
                <x-button icon="bi-plus-lg">Primaire</x-button>
                <x-button variant="secondary">Secondaire</x-button>
                <x-button variant="tertiary">Tertiaire</x-button>
                <x-button variant="danger">Action sensible</x-button>
                <x-button size="sm" variant="secondary">Petit format</x-button>
                <x-button loading>Chargement</x-button>
            </div>
        </x-card>

        <x-card title="États">
            <div class="design-system-row">
                <x-badge variant="success">Payée</x-badge>
                <x-badge variant="warning">À surveiller</x-badge>
                <x-badge variant="danger">Stock critique</x-badge>
                <x-badge variant="info">Information</x-badge>
                <x-badge variant="neutral">En attente</x-badge>
            </div>
        </x-card>
    </div>

    <section class="design-system-stats" aria-label="Exemples de cartes indicateurs">
        <x-stat-card label="Consultations aujourd’hui" value="18" note="Données de démonstration" icon="bi-clipboard2-pulse" />
        <x-stat-card label="Chiffre d’affaires" value="245 000 F" trend="+12 % sur le mois" trend-variant="positive" icon="bi-currency-exchange" />
    </section>

    <div class="design-system-grid">
        <x-card title="Formulaire">
            <div class="design-system-form">
                <x-input
                    id="demo-name"
                    name="demo_name"
                    label="Nom"
                    value="Aminata Diallo"
                    required
                />
                <x-select
                    id="demo-region"
                    name="demo_region"
                    label="Région"
                    :options="['dakar' => 'Dakar', 'thies' => 'Thiès']"
                    value="dakar"
                />
                <x-textarea
                    id="demo-address"
                    name="demo_address"
                    label="Adresse"
                    value="Adresse de démonstration"
                    rows="3"
                />
                <x-checkbox id="demo-active" name="demo_active" label="Compte actif" checked />
            </div>
        </x-card>

        <x-card title="Fiche et navigation">
            <div class="design-system-row design-system-row--start">
                <x-avatar initials="AD" size="lg" />
                <x-description-list :items="[
                    ['label' => 'Téléphone', 'value' => '+221 77 000 00 00'],
                    ['label' => 'Région', 'value' => 'Dakar'],
                ]" />
            </div>
            <x-tabs
                :tabs="[
                    ['id' => 'demo-informations', 'label' => 'Informations'],
                    ['id' => 'demo-animaux', 'label' => 'Animaux'],
                    ['id' => 'demo-historique', 'label' => 'Historique'],
                ]"
                active="demo-informations"
            />
            <div class="design-system-row">
                <x-button
                    variant="secondary"
                    data-bs-toggle="modal"
                    data-bs-target="#design-system-modal"
                >
                    Aperçu de la modale
                </x-button>
            </div>
        </x-card>
    </div>

    <x-card title="Tableau" class="design-system-card--flush">
        <x-table aria-label="Exemple de tableau">
            <caption class="visually-hidden">Exemples de lignes et d’états.</caption>
            <thead>
                <tr>
                    <th scope="col">Référence</th>
                    <th scope="col">Élément</th>
                    <th scope="col">État</th>
                    <th scope="col" class="text-end">Montant</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="u-mono">FAC-2026-014</td>
                    <td class="ui-table__primary">Consultation vétérinaire</td>
                    <td><x-badge variant="success">Payée</x-badge></td>
                    <td class="ui-table__numeric">15 000 F</td>
                </tr>
                <tr>
                    <td class="u-mono">FAC-2026-015</td>
                    <td class="ui-table__primary">Traitement médicamenteux</td>
                    <td><x-badge variant="warning">En attente</x-badge></td>
                    <td class="ui-table__numeric">8 500 F</td>
                </tr>
            </tbody>
        </x-table>
    </x-card>

    <x-card title="État vide">
        <x-empty-state
            icon="bi-inbox"
            title="Aucun résultat"
            description="Les données correspondantes apparaîtront ici."
        >
            <x-button variant="secondary" size="sm">Action secondaire</x-button>
        </x-empty-state>
    </x-card>
</main>

<x-modal id="design-system-modal" title="Confirmation">
    <p>Cette boîte de dialogue illustre le style des confirmations.</p>
    <x-slot:footer>
        <x-button variant="secondary" data-bs-dismiss="modal">Annuler</x-button>
        <x-button variant="danger">Confirmer</x-button>
    </x-slot:footer>
</x-modal>
</body>
</html>
