/*
 * Admin dashboard charts. This file is only downloaded on pages that have
 * a <canvas data-chart="..."> (see app.js), so other pages stay fast.
 *
 * Each canvas carries its data as JSON in data-chart, e.g.
 *   <canvas data-chart='{"type":"bar","labels":[...],"series":[{"label":"Recipes","data":[...]}]}'>
 *
 * Monochrome theme: ink first, greys after, MealMate orange for ONE highlight
 * series (the second one when there are two). Colours follow the light/dark
 * switch (the `dark` class on <html>).
 */
import {
    BarController, BarElement, CategoryScale, Chart, Filler, Legend,
    LinearScale, LineController, LineElement, PointElement, Tooltip,
} from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, Filler, Legend, LinearScale, LineController, LineElement, PointElement, Tooltip);

const FONT = '-apple-system, BlinkMacSystemFont, "SF Pro Text", Inter, system-ui, "Segoe UI", sans-serif';
const BRAND = '#EA580C';

const THEMES = {
    light: { ink: '#1D1D1F', greys: ['#86868B', '#B8B8BD', '#D2D2D7'], grid: 'rgba(0, 0, 0, 0.08)', text: '#6E6E73', tipBg: '#1D1D1F', tipText: '#F5F5F7' },
    dark: { ink: '#F5F5F7', greys: ['#98989D', '#6E6E73', '#48484A'], grid: 'rgba(255, 255, 255, 0.12)', text: '#98989D', tipBg: '#F5F5F7', tipText: '#1D1D1F' },
};

const isDark = () => document.documentElement.classList.contains('dark');

// Series 0 = ink; with exactly two series the second is the orange highlight; extra series are greys.
function seriesColor(theme, i, count) {
    if (i === 0) return theme.ink;
    if (count === 2) return BRAND;
    return theme.greys[(i - 1) % theme.greys.length];
}

function build(config, theme) {
    const count = config.series.length;
    const bar = config.type === 'bar';

    return {
        type: config.type,
        data: {
            labels: config.labels,
            datasets: config.series.map((series, i) => {
                const color = seriesColor(theme, i, count);
                return {
                    label: series.label,
                    data: series.data,
                    backgroundColor: bar ? color : color + '1A',
                    borderColor: color,
                    borderWidth: bar ? 0 : 2,
                    borderRadius: bar ? 6 : 0,
                    borderSkipped: false,
                    fill: config.type === 'line',
                    tension: 0.35,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    pointBackgroundColor: color,
                };
            }),
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: config.horizontal ? 'y' : 'x',
            font: { family: FONT },
            plugins: {
                legend: {
                    display: count > 1,
                    position: 'bottom',
                    labels: { color: theme.text, usePointStyle: true, pointStyle: 'circle', boxWidth: 8, boxHeight: 8, font: { family: FONT, size: 12 } },
                },
                tooltip: {
                    backgroundColor: theme.tipBg,
                    titleColor: theme.tipText,
                    bodyColor: theme.tipText,
                    borderWidth: 0,
                    cornerRadius: 10,
                    padding: 10,
                    titleFont: { family: FONT },
                    bodyFont: { family: FONT },
                },
            },
            scales: {
                x: {
                    border: { display: false },
                    grid: { display: false },
                    ticks: { color: theme.text, precision: 0, font: { family: FONT, size: 12 } },
                },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: theme.grid },
                    ticks: { color: theme.text, precision: 0, font: { family: FONT, size: 12 } },
                },
            },
        },
    };
}

export default function renderCharts() {
    const charts = [];

    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        const config = JSON.parse(canvas.dataset.chart);
        charts.push({ config, chart: new Chart(canvas, build(config, isDark() ? THEMES.dark : THEMES.light)) });
    });

    if (charts.length === 0) return;

    // Re-theme when the light / dark switch flips the class on <html>.
    let wasDark = isDark();
    new MutationObserver(() => {
        if (isDark() === wasDark) return;
        wasDark = isDark();
        const theme = wasDark ? THEMES.dark : THEMES.light;
        charts.forEach(({ config, chart }) => {
            const next = build(config, theme);
            chart.data.datasets.forEach((dataset, i) => Object.assign(dataset, next.data.datasets[i]));
            chart.options.plugins = next.options.plugins;
            chart.options.scales = next.options.scales;
            chart.update();
        });
    }).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
}
