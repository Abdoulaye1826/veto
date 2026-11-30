<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tableau de bord') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="@yield('body-class')">
<a class="skip-link" href="#main-content">Aller au contenu</a>

<div class="app-shell">
    @auth
        <button
            type="button"
            class="sidebar-scrim"
            data-sidebar-scrim
            aria-label="Fermer la navigation"
        ></button>

        <aside class="app-sidebar" id="app-sidebar" aria-label="Navigation principale">
            <div class="sidebar-brand">
                <a class="sidebar-brand__link" href="{{ route('dashboard') }}">
                    <span class="sidebar-brand__logo" style="background: transparent">
                        <img src="{{ asset('images/elevage-service/elevage-services-blanc.svg') }}" alt="">
                    </span>
                    <span class="sidebar-brand__name">Elevage Service</span>
                </a>
                <button
                    type="button"
                    class="sidebar-close"
                    data-sidebar-close
                    aria-label="Fermer la navigation"
                >
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>

            <nav class="sidebar-nav" aria-label="Sections de l’application">
                <a class="sidebar-link" href="{{ route('dashboard') }}">
                    <i class="sidebar-link__icon bi bi-grid" aria-hidden="true"></i>
                    <span>Tableau de bord</span>
                </a>
                <a class="sidebar-link" href="{{ route('recherche.index') }}">
                    <i class="sidebar-link__icon bi bi-search" aria-hidden="true"></i>
                    <span>Recherche</span>
                </a>

                <p class="sidebar-nav__section">Gestion</p>
                <a class="sidebar-link" href="{{ route('clients.index') }}">
                    <i class="sidebar-link__icon bi bi-people" aria-hidden="true"></i>
                    <span>Clients</span>
                </a>
                <a class="sidebar-link" href="{{ route('patients.index') }}">
                    <i class="sidebar-link__icon bi bi-heart-pulse" aria-hidden="true"></i>
                    <span>Patients</span>
                </a>
                <a class="sidebar-link" href="{{ route('consultations.index') }}">
                    <i class="sidebar-link__icon bi bi-clipboard2-pulse" aria-hidden="true"></i>
                    <span>Consultations</span>
                </a>
                <a class="sidebar-link" href="{{ route('ordonnances.index') }}">
                    <i class="sidebar-link__icon bi bi-prescription2" aria-hidden="true"></i>
                    <span>Ordonnances</span>
                </a>
                <a class="sidebar-link" href="{{ route('factures.index') }}">
                    <i class="sidebar-link__icon bi bi-receipt" aria-hidden="true"></i>
                    <span>Factures</span>
                </a>

                <p class="sidebar-nav__section">Inventaire</p>
                <a class="sidebar-link" href="{{ route('medicaments.index') }}">
                    <i class="sidebar-link__icon bi bi-capsule" aria-hidden="true"></i>
                    <span>Médicaments</span>
                </a>
                <a class="sidebar-link" href="{{ route('medicament-prelevements.index') }}">
                    <i class="sidebar-link__icon bi bi-box-arrow-in-down" aria-hidden="true"></i>
                    <span>Prélèvements</span>
                </a>
                <a class="sidebar-link" href="{{ route('firmes.index') }}">
                    <i class="sidebar-link__icon bi bi-building" aria-hidden="true"></i>
                    <span>Firmes</span>
                </a>

                @if(auth()->user()->isSuperAdmin())
                    <p class="sidebar-nav__section">Administration</p>
                    <a class="sidebar-link" href="{{ route('admin.dashboard') }}">
                        <i class="sidebar-link__icon bi bi-graph-up" aria-hidden="true"></i>
                        <span>Tableau de bord admin</span>
                    </a>
                    <a class="sidebar-link" href="{{ route('users.index') }}">
                        <i class="sidebar-link__icon bi bi-person-gear" aria-hidden="true"></i>
                        <span>Utilisateurs</span>
                    </a>
                    <a class="sidebar-link" href="{{ route('admin.document-settings.edit') }}">
                        <i class="sidebar-link__icon bi bi-file-earmark-text" aria-hidden="true"></i>
                        <span>Paramètres des documents</span>
                    </a>
                @endif
            </nav>

            <div class="sidebar-user">
                <x-avatar :initials="strtoupper(substr(auth()->user()->name, 0, 1))" />
                <div class="sidebar-user__details">
                    <span class="sidebar-user__name">{{ auth()->user()->name }}</span>
                    <span class="sidebar-user__role">{{ auth()->user()->role->name ?? 'Utilisateur' }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <x-button type="submit" variant="tertiary" size="sm" class="sidebar-logout">
                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                            Déconnexion
                        </x-button>
                    </form>
                </div>
            </div>
        </aside>

        <header class="mobile-header">
            <button
                type="button"
                class="ui-icon-button"
                data-sidebar-open
                aria-controls="app-sidebar"
                aria-expanded="false"
                aria-label="Ouvrir la navigation"
            >
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <a class="mobile-header__brand" href="{{ route('dashboard') }}">Elevage Service</a>
        </header>
    @endauth

    <main class="app-main" id="main-content" tabindex="-1">
        <div class="app-main__inner">
            @if(session('success') || session('error'))
                <div class="flash-stack">
                    @if(session('success'))
                        <div class="ui-alert ui-alert--success" role="status" aria-live="polite" data-alert>
                            <i class="bi bi-check-circle" aria-hidden="true"></i>
                            <div class="ui-alert__content">{{ session('success') }}</div>
                            <button type="button" class="ui-alert__close" data-alert-dismiss aria-label="Fermer le message">
                                <i class="bi bi-x-lg" aria-hidden="true"></i>
                            </button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="ui-alert ui-alert--error" role="alert" aria-live="assertive" data-alert>
                            <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                            <div class="ui-alert__content">{{ session('error') }}</div>
                            <button type="button" class="ui-alert__close" data-alert-dismiss aria-label="Fermer le message">
                                <i class="bi bi-x-lg" aria-hidden="true"></i>
                            </button>
                        </div>
                    @endif
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

@stack('scripts')
</body>
</html>
