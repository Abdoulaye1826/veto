@extends('layouts.app')

@section('title', 'Dashboard Administration')

@section('content')


<!-- Header premium -->
<div class="admin-header">
    <div class="admin-header-content">
        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
            <div>
                <h1>
                    <div class="header-icon">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <span>Dashboard Administration</span>
                </h1>
                <div class="subtitle">Vue d'ensemble en temps réel de votre activité vétérinaire</div>
                <div class="date-badge">
                    <i class="bi bi-calendar-check"></i>
                    {{ now()->translatedFormat('l j F Y') }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section Financière -->
<div class="section-title financial">
    <div class="icon-wrapper">
        <i class="bi bi-cash-coin"></i>
    </div>
    <div>
        <h2 class="m-0">Indicateurs Financiers</h2>
        <small class="text-muted">Performance économique et rentabilité</small>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card blue">
            <div class="stat-header"><div class="stat-icon"><i class="bi bi-calendar-day"></i></div></div>
            <div class="stat-label">CA Journalier</div>
            <div class="stat-value">{{ number_format($statsJournalieres['ca_journalier'], 0, ',', ' ') }} F</div>
            <div class="stat-detail"><i class="bi bi-clock"></i>Aujourd'hui</div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card teal">
            <div class="stat-header"><div class="stat-icon"><i class="bi bi-calendar-month"></i></div></div>
            <div class="stat-label">CA Mensuel</div>
            <div class="stat-value">{{ number_format($statsMensuelles['ca_mensuel'], 0, ',', ' ') }} F</div>
            <div class="stat-detail"><i class="bi bi-calendar-range"></i>{{ now()->translatedFormat('F Y') }}</div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card green">
            <div class="stat-header"><div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div></div>
            <div class="stat-label">Benefice medicaments Journalier</div>
            <div class="stat-value">{{ number_format($statsJournalieres['benefice_journalier'], 0, ',', ' ') }} F</div>
            <div class="stat-detail"><i class="bi bi-check-circle"></i>Marge brute medicaments</div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card green">
            <div class="stat-header"><div class="stat-icon"><i class="bi bi-bar-chart-steps"></i></div></div>
            <div class="stat-label">Benefice medicaments Mensuel</div>
            <div class="stat-value">{{ number_format($statsMensuelles['benefice_mensuel'], 0, ',', ' ') }} F</div>
            <div class="stat-detail"><i class="bi bi-trophy"></i>Marge brute medicaments</div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card yellow">
            <div class="stat-header"><div class="stat-icon"><i class="bi bi-capsule-pill"></i></div></div>
            <div class="stat-label">Valeur stock medicaments</div>
            <div class="stat-value">{{ number_format($valeurMedicamentsAchetes, 0, ',', ' ') }} F</div>
            <div class="stat-detail"><i class="bi bi-box-seam"></i>Prix acquisition x stock</div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card blue">
            <div class="stat-header"><div class="stat-icon"><i class="bi bi-currency-exchange"></i></div></div>
            <div class="stat-label">Valeur stock prix vente</div>
            <div class="stat-value">{{ number_format($valeurMedicamentsPrixVente, 0, ',', ' ') }} F</div>
            <div class="stat-detail"><i class="bi bi-box-seam"></i>Prix vente x stock</div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card purple">
            <div class="stat-header"><div class="stat-icon"><i class="bi bi-box-arrow-in-down"></i></div></div>
            <div class="stat-label">Cout prelevements jour</div>
            <div class="stat-value">{{ number_format($valeurPrelevementsJour, 0, ',', ' ') }} F</div>
            <div class="stat-detail"><i class="bi bi-info-circle"></i>Prix acquisition fournisseur (inclus dans CA apres Terminer)</div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card teal">
            <div class="stat-header"><div class="stat-icon"><i class="bi bi-box-arrow-in-down"></i></div></div>
            <div class="stat-label">Cout prelevements mois</div>
            <div class="stat-value">{{ number_format($valeurPrelevementsMois, 0, ',', ' ') }} F</div>
            <div class="stat-detail"><i class="bi bi-info-circle"></i>Prix acquisition fournisseur (inclus dans CA apres Terminer)</div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card blue">
            <div class="stat-header"><div class="stat-icon"><i class="bi bi-receipt"></i></div></div>
            <div class="stat-label">CA medicaments (jour)</div>
            <div class="stat-value">{{ number_format($statsJournalieres['ca_medicaments'], 0, ',', ' ') }} F</div>
            <div class="stat-detail"><i class="bi bi-calendar-day"></i>Ventes medicaments du jour</div>
        </div>
    </div>
 
    <div class="col-md-6 col-xl-3">
        <div class="stat-card red">
            <div class="stat-header"><div class="stat-icon"><i class="bi bi-receipt-cutoff"></i></div></div>
            <div class="stat-label">Factures impayees</div>
            <div class="stat-value">{{ number_format($totalFacturesImpayees, 0, ',', ' ') }} F</div>
            <div class="stat-detail"><i class="bi bi-exclamation-circle"></i>Non payees + partielles</div>
        </div>
    </div>
</div>

<div class="section-title metric mt-5">
    <div class="icon-wrapper">
        <i class="bi bi-stethoscope"></i>
    </div>
    <div>
        <h2 class="m-0">Indicateurs Métier</h2>
        <small class="text-muted">Activité clinique et opérationnelle</small>
    </div>
</div>

<div class="row">
    <!-- Consultations Aujourd'hui -->
    <div class="col-md-6 col-xl-3">
        <div class="stat-card purple">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-clipboard-pulse"></i>
                </div>
            </div>
            <div class="stat-label">Consultations</div>
            <div class="stat-value">{{ $consultationsAujourdHui }}</div>
            <div class="stat-detail">
                <i class="bi bi-clock-history"></i>
                Rendez-vous aujourd'hui
            </div>
        </div>
    </div>

    <!-- Total Patients -->
    <div class="col-md-6 col-xl-3">
        <div class="stat-card blue">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-egg-fill"></i>
                </div>
            </div>
            <div class="stat-label">Total Patients</div>
            <div class="stat-value">{{ $totalPatients }}</div>
            <div class="stat-detail">
                <i class="bi bi-database"></i>
                Animaux enregistrés
            </div>
        </div>
    </div>

    <!-- Total Ordonnances -->
    <div class="col-md-6 col-xl-3">
        <div class="stat-card teal">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-prescription2"></i>
                </div>
            </div>
            <div class="stat-label">Ordonnances</div>
            <div class="stat-value">{{ $totalOrdonnances }}</div>
            <div class="stat-detail">
                <i class="bi bi-file-medical"></i>
                Prescriptions émises
            </div>
        </div>
    </div>

    <!-- Médicaments en Alerte -->
    <div class="col-md-6 col-xl-3">
        <div class="stat-card red">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
            </div>
            <div class="stat-label">Stock Alerte</div>
            <div class="stat-value">{{ $medicamentsAlerte }}</div>
            <div class="stat-detail">
                <i class="bi bi-box-seam"></i>
                Médicaments faibles
            </div>
        </div>
    </div>
</div>

<!-- Section Graphique -->
<div class="section-title chart mt-5">
    <div class="icon-wrapper">
        <i class="bi bi-graph-up"></i>
    </div>
    <div>
        <h2 class="m-0">Analyse Graphique</h2>
        <small class="text-muted">Évolution du chiffre d'affaires</small>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="bi bi-line-chart"></i>
                    <span>Chiffre d'Affaires - 30 derniers jours</span>
                </div>
            </div>
            <div id="chartContainer" class="admin-chart-wrap">
                <canvas id="caChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="bi bi-capsule-pill"></i>
                    <span>Top médicaments vendus</span>
                </div>
            </div>
            <div class="admin-chart-wrap">
                <canvas id="topMedicamentsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="section-title chart">
    <div class="icon-wrapper">
        <i class="bi bi-lightning-charge-fill"></i>
    </div>
    <div>
        <h2 class="m-0">Actions Rapides</h2>
        <small class="text-muted">Accès directs aux fonctionnalités principales</small>
    </div>
</div>

<div class="quick-actions">
    <a href="{{ route('consultations.create') }}" class="action-card">
        <div class="action-icon">
            <i class="bi bi-plus-circle-fill"></i>
        </div>
        <div class="action-content">
            <h6>Nouvelle consultation</h6>
            <p>Créer un rendez-vous</p>
        </div>
    </a>

    <a href="{{ route('patients.create') }}" class="action-card">
        <div class="action-icon">
            <i class="bi bi-egg"></i>
        </div>
        <div class="action-content">
            <h6>Nouveau patient</h6>
            <p>Ajouter un animal</p>
        </div>
    </a>

    <a href="{{ route('ordonnances.create') }}" class="action-card">
        <div class="action-icon">
            <i class="bi bi-prescription2"></i>
        </div>
        <div class="action-content">
            <h6>Nouvelle ordonnance</h6>
            <p>Prescrire des médicaments</p>
        </div>
    </a>

    <a href="{{ route('medicaments.index') }}" class="action-card">
        <div class="action-icon">
            <i class="bi bi-capsule"></i>
        </div>
        <div class="action-content">
            <h6>Gérer les stocks</h6>
            <p>Voir les médicaments</p>
        </div>
    </a>
</div>

<!-- Script pour le graphique -->
<script>
    function initializeChart() {
        try {
            if (typeof Chart === 'undefined') {
                console.error('Chart.js not loaded');
                return;
            }

            const tokens = getComputedStyle(document.documentElement);
            const chartColors = window.LpvChartColors;
            const brandColor = chartColors[0];
            const gridColor = tokens.getPropertyValue('--gray-200').trim();
            const surfaceColor = tokens.getPropertyValue('--white').trim();
            const lineWidth = Number.parseFloat(tokens.getPropertyValue('--chart-line-width'));
            const pointRadius = Number.parseFloat(tokens.getPropertyValue('--chart-point-radius'));
            const pointHoverRadius = Number.parseFloat(tokens.getPropertyValue('--chart-point-hover-radius'));
            const lineTension = Number.parseFloat(tokens.getPropertyValue('--chart-line-tension'));
            const barRadius = Number.parseFloat(tokens.getPropertyValue('--chart-bar-radius'));
            const caData = @json($caParJour);
            const topMedicaments = @json($topMedicamentsVendus);

            const caCanvas = document.getElementById('caChart');
            if (caCanvas) {
                const dates = Object.keys(caData || {});
                const values = Object.values(caData || {});

                new Chart(caCanvas.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: dates.length
                            ? dates.map(d => new Date(d).toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' }))
                            : ['Aucune donn�e'],
                        datasets: [{
                            label: 'Chiffre d\'Affaires (F)',
                            data: values.length ? values : [0],
                            borderColor: brandColor,
                            backgroundColor: `${brandColor}1A`,
                            borderWidth: lineWidth,
                            fill: true,
                            tension: lineTension,
                            pointRadius,
                            pointBackgroundColor: brandColor,
                            pointBorderColor: surfaceColor,
                            pointBorderWidth: 1,
                            pointHoverRadius,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return value.toLocaleString('fr-FR') + ' F';
                                    }
                                },
                                grid: {
                                    color: gridColor
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            const topCanvas = document.getElementById('topMedicamentsChart');
            if (topCanvas) {
                const labels = (topMedicaments || []).map(item => item.nom);
                const quantites = (topMedicaments || []).map(item => Number(item.quantite));

                new Chart(topCanvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: labels.length ? labels : ['Aucune vente'],
                        datasets: [{
                            label: 'Quantit� vendue',
                            data: quantites.length ? quantites : [0],
                            backgroundColor: brandColor,
                            borderColor: brandColor,
                            borderWidth: 1,
                            borderRadius: barRadius
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                grid: {
                                    color: gridColor
                                }
                            },
                            y: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }
        } catch (error) {
            console.error('Erreur lors de l\'initialisation des graphiques:', error);
        }
    }

    if (typeof Chart !== 'undefined') {
        document.addEventListener('DOMContentLoaded', initializeChart);
    } else {
        let attempts = 0;
        const checkChart = setInterval(function() {
            attempts++;
            if (typeof Chart !== 'undefined') {
                clearInterval(checkChart);
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initializeChart);
                } else {
                    initializeChart();
                }
            } else if (attempts > 50) {
                clearInterval(checkChart);
                console.error('Chart.js failed to load');
            }
        }, 100);
    }
</script>

@endsection
















