(() => {
    const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));

    function buildCustomAccordion(rootSelector) {
        const root = document.querySelector(rootSelector);
        if (!root) return;

        const panels = $$(".panel", root);

        const closeAllExcept = (exceptPanel) => {
            panels.forEach(p => {
                if (p !== exceptPanel) {
                    p.classList.remove("open");
                    const header = p.querySelector(".panel-header");
                    if (header) header.setAttribute("aria-expanded", "false");
                }
            });
        };

        panels.forEach(panel => {
            const header = panel.querySelector(".panel-header");
            if (!header) return;

            const toggle = () => {
                const willOpen = !panel.classList.contains("open");

                closeAllExcept(panel);

                panel.classList.toggle("open", willOpen);
                header.setAttribute("aria-expanded", willOpen ? "true" : "false");
            };

            header.addEventListener("click", (e) => {
                e.preventDefault();
                toggle();
            });

            header.addEventListener("keydown", (e) => {
                if (e.key === "Enter" || e.key === " ") {
                    e.preventDefault();
                    toggle();
                }
            });
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        buildCustomAccordion("#accActivosCustom");
        buildCustomAccordion("#accInactivosCustom");
    });

    const modalEl = document.getElementById('modalGraficaActivos');
    if (!modalEl) return;

    const chartUrl = modalEl.dataset.chartUrl;
    const canvas = document.getElementById('chartActivosCanvas');
    const fromInput = document.getElementById('chartFrom');
    const toInput = document.getElementById('chartTo');
    const btnApply = document.getElementById('btnChartApply');
    const rangeLabel = document.getElementById('chartRangeLabel');

    let chart = null;

    const ymToLabel = (ym) => {
        const [y, m] = ym.split('-').map(Number);
        const d = new Date(y, m - 1, 1);
        return d.toLocaleDateString('es-CO', { month: 'short', year: 'numeric' });
    };

    const setDefaultRange = () => {
        const now = new Date();
        const to = new Date(now.getFullYear(), now.getMonth(), 1);
        const from = new Date(to.getFullYear(), to.getMonth() - 11, 1);

        toInput.value = `${to.getFullYear()}-${String(to.getMonth() + 1).padStart(2, '0')}`;
        fromInput.value = `${from.getFullYear()}-${String(from.getMonth() + 1).padStart(2, '0')}`;
    };

    const fetchChart = async () => {
        const from = fromInput.value || '';
        const to = toInput.value || '';

        const qs = new URLSearchParams();
        if (from) qs.set('from', from);
        if (to) qs.set('to', to);

        const res = await fetch(`${chartUrl}?${qs.toString()}`, {
            headers: { 'Accept': 'application/json' }
        });

        if (!res.ok) {
            Swal?.fire?.({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo cargar la gráfica'
            });
            return null;
        }

        return await res.json();
    };

    const renderChart = (json) => {
        const labels = json.labels.map(ymToLabel);
        const data = json.data;

        if (rangeLabel) {
            rangeLabel.textContent = `Rango: ${ymToLabel(json.from)} – ${ymToLabel(json.to)} | Total: ${json.total}`;
        }

        if (chart) chart.destroy();

        chart = new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Activos (registros creados por mes)',
                    data
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    };

    const load = async () => {
        const json = await fetchChart();
        if (json) renderChart(json);
    };

    modalEl.addEventListener('shown.bs.modal', async () => {
        if (!fromInput.value || !toInput.value) setDefaultRange();
        await load();
    });

    btnApply?.addEventListener('click', async () => {
        if (fromInput.value && toInput.value && fromInput.value > toInput.value) {
            Swal?.fire?.({
                icon: 'warning',
                title: 'Rango inválido',
                text: 'El mes "Desde" no puede ser mayor que "Hasta".'
            });
            return;
        }
        await load();
    });
})();
