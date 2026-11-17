/*
 * Admin dashboard charts. This file is only downloaded on pages that have
 * a <canvas data-chart="..."> (see app.js), so other pages stay fast.
 *
 * Each canvas carries its data as JSON in data-chart, e.g.
 *   <canvas data-chart='{"type":"bar","labels":[...],"series":[{"label":"Recipes","data":[...]}]}'>
 */
import {
    BarController, BarElement, CategoryScale, Chart, Filler, Legend,
    LinearScale, LineController, LineElement, PointElement, Tooltip,
} from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, Filler, Legend, LinearScale, LineController, LineElement, PointElement, Tooltip);

// Brand orange first, then colors that stay distinct from it.
const COLORS = ['#ea580c', '#0284c7', '#16a34a', '#9333ea'];

export default function renderCharts() {
    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        const config = JSON.parse(canvas.dataset.chart);

        new Chart(canvas, {
            type: config.type,
            data: {
                labels: config.labels,
                datasets: config.series.map((series, i) => ({
                    label: series.label,
                    data: series.data,
                    backgroundColor: config.type === 'bar' ? COLORS[i] : COLORS[i] + '22',
                    borderColor: COLORS[i],
                    borderWidth: 2,
                    borderRadius: config.type === 'bar' ? 4 : 0,
                    fill: config.type === 'line',
                    tension: 0.3,
                    pointRadius: 3,
                })),
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: config.horizontal ? 'y' : 'x',
                plugins: {
                    legend: { display: config.series.length > 1, position: 'bottom' },
                },
                scales: {
                    x: { grid: { display: false }, ticks: { precision: 0 } },
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f3f4f6' } },
                },
            },
        });
    });
}
