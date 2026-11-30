import Chart, { chartColors, chartGridColor, chartMetrics } from './charts.js';

document.addEventListener('DOMContentLoaded', () => {
    const dataElement = document.getElementById('dashboard-chart-data');
    if (!dataElement) {
        return;
    }

    const data = JSON.parse(dataElement.textContent || '{}');
    const types = Object.entries(data.types || {});
    const chartTypes = document.getElementById('chartTypes');

    if (chartTypes && types.length > 0) {
        new Chart(chartTypes, {
            type: 'doughnut',
            data: {
                labels: types.map(([label]) => label),
                datasets: [{
                    data: types.map(([, value]) => value),
                    backgroundColor: types.map((_, index) => chartColors[index % chartColors.length]),
                    borderWidth: chartMetrics.doughnutBorderWidth,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                },
            },
        });
    }

    const ca = Object.entries(data.ca || {});
    const chartCA = document.getElementById('chartCA');

    if (chartCA) {
        new Chart(chartCA, {
            type: 'line',
            data: {
                labels: ca.map(([date]) => {
                    const parsed = new Date(`${date}T00:00:00`);
                    return parsed.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit' });
                }),
                datasets: [{
                    label: 'Chiffre d’affaires (F)',
                    data: ca.map(([, value]) => value),
                    borderColor: chartColors[0],
                    borderWidth: chartMetrics.lineWidth,
                    fill: false,
                    tension: chartMetrics.lineTension,
                    pointRadius: chartMetrics.pointRadius,
                    pointHoverRadius: chartMetrics.pointHoverRadius,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: chartGridColor },
                        ticks: {
                            callback: (value) => `${Number(value).toLocaleString('fr-FR')} F`,
                        },
                    },
                    x: {
                        grid: { display: false },
                    },
                },
            },
        });
    }

    const regions = Object.entries(data.regions || {});
    const chartRegions = document.getElementById('chartRegions');

    if (chartRegions && regions.length > 0) {
        new Chart(chartRegions, {
            type: 'bar',
            data: {
                labels: regions.map(([label]) => label),
                datasets: [{
                    label: 'Patients',
                    data: regions.map(([, value]) => value),
                    backgroundColor: chartColors[0],
                    borderRadius: chartMetrics.barRadius,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: chartGridColor },
                    },
                    x: {
                        grid: { display: false },
                    },
                },
            },
        });
    }
});
