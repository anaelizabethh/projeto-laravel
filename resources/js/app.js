import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

const monthLabels = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];

function renderAdminChart(elementId, label, color, maximum, stepSize) {
    const canvas = document.getElementById(elementId);

    if (!canvas) {
        return;
    }

    const values = JSON.parse(canvas.dataset.values || '[]');

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets: [{
                label,
                data: values,
                borderColor: color,
                backgroundColor: `${color}22`,
                borderWidth: 3,
                pointRadius: 3,
                pointHoverRadius: 5,
                pointBackgroundColor: color,
                fill: true,
                tension: 0.35,
                spanGaps: false,
            }],
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: maximum,
                    ticks: { stepSize },
                    grid: { color: '#f0edf5' },
                },
                x: {
                    grid: { display: false },
                },
            },
        },
    });
}

renderAdminChart('performanceChart', 'Média das notas', '#6540a4', 10, 2);
renderAdminChart('attendanceChart', 'Frequência (%)', '#42a68b', 100, 20);

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);

        if (!input) {
            return;
        }

        const isPassword = input.type === 'password';

        input.type = isPassword ? 'text' : 'password';
        button.setAttribute('aria-label', isPassword ? 'Ocultar senha' : 'Mostrar senha');
        button.querySelector('i')?.classList.toggle('bi-eye', !isPassword);
        button.querySelector('i')?.classList.toggle('bi-eye-slash', isPassword);
    });
});
