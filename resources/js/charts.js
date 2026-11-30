import Chart from 'chart.js/auto';

const root = document.documentElement;
const readToken = (name) => getComputedStyle(root).getPropertyValue(name).trim();
const readNumberToken = (name) => Number.parseFloat(readToken(name));

export const chartColors = [
    readToken('--brand-700'),
    readToken('--gray-500'),
    readToken('--info-text'),
    readToken('--warning-text'),
    readToken('--gray-300'),
];

export const chartGridColor = readToken('--gray-200');

export const chartMetrics = {
    fontSize: readNumberToken('--chart-font-size'),
    legendBoxWidth: readNumberToken('--chart-legend-box-width'),
    doughnutBorderWidth: readNumberToken('--chart-doughnut-border-width'),
    lineWidth: readNumberToken('--chart-line-width'),
    pointRadius: readNumberToken('--chart-point-radius'),
    pointHoverRadius: readNumberToken('--chart-point-hover-radius'),
    lineTension: readNumberToken('--chart-line-tension'),
    barRadius: readNumberToken('--chart-bar-radius'),
    tooltipPadding: readNumberToken('--chart-tooltip-padding'),
    tooltipCornerRadius: readNumberToken('--radius-sm'),
};

Chart.defaults.font.family = '"IBM Plex Sans", sans-serif';
Chart.defaults.font.size = chartMetrics.fontSize;
Chart.defaults.color = readToken('--gray-600');
Chart.defaults.plugins.legend.labels.usePointStyle = true;
Chart.defaults.plugins.legend.labels.boxWidth = chartMetrics.legendBoxWidth;
Chart.defaults.plugins.tooltip.backgroundColor = readToken('--gray-900');
Chart.defaults.plugins.tooltip.padding = chartMetrics.tooltipPadding;
Chart.defaults.plugins.tooltip.cornerRadius = chartMetrics.tooltipCornerRadius;

export default Chart;
