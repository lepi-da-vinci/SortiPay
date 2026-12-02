import Chart from 'chart.js/auto';
import QRCode from 'qrcode';

function initReportCharts() {
    const root = document.getElementById('report-charts-root');
    const canvas = document.getElementById('report-main-chart');
    if (!root || !canvas) return;

    const raw = root.getAttribute('data-chart-payload');
    if (!raw) return;

    let payload;
    try {
        payload = JSON.parse(raw);
    } catch {
        return;
    }

    const titleEl = document.getElementById('active-chart-title');
    const subtitleEl = document.getElementById('active-chart-subtitle');
    const unitDesc = payload.granularity === 'Harian' ? 'per hari dalam bulan terpilih' : 'per bulan sepanjang tahun';

    let activeChart = null;

    const renderChart = (mode) => {
        if (activeChart) {
            activeChart.destroy();
        }

        if (mode === 'line') {
            if (titleEl) titleEl.textContent = `Grafik Garis — Tren Berat Sampah (${payload.periodLabel})`;
            if (subtitleEl) subtitleEl.textContent = `Total berat sampah masuk (kg) ${unitDesc}.`;

            activeChart = new Chart(canvas, {
                type: 'line',
                data: {
                    labels: payload.labels,
                    datasets: [{
                        label: 'Berat Sampah (kg)',
                        data: payload.weights,
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5, 150, 105, 0.14)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true,
                        pointBackgroundColor: '#059669',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true, position: 'top', labels: { usePointStyle: true } },
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                        x: { grid: { display: false } },
                    },
                },
            });
        } else if (mode === 'bar') {
            if (titleEl) titleEl.textContent = `Grafik Balok — Poin Masuk vs Poin Ditukar (${payload.periodLabel})`;
            if (subtitleEl) subtitleEl.textContent = `Perbandingan poin kredit setoran sampah dan debit penukaran barang ${unitDesc}.`;

            activeChart = new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: payload.labels,
                    datasets: [
                        {
                            label: 'Poin Masuk (Setoran)',
                            data: payload.pointsIn,
                            backgroundColor: 'rgba(5, 150, 105, 0.85)',
                            borderColor: '#059669',
                            borderWidth: 1.5,
                            borderRadius: 6,
                        },
                        {
                            label: 'Poin Ditukar (Hadiah)',
                            data: payload.pointsOut,
                            backgroundColor: 'rgba(217, 119, 6, 0.85)',
                            borderColor: '#d97706',
                            borderWidth: 1.5,
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', labels: { usePointStyle: true, font: { size: 12 } } },
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                        x: { grid: { display: false } },
                    },
                },
            });
        } else {
            if (titleEl) titleEl.textContent = `Grafik Lingkaran — Komposisi Kategori Sampah (${payload.periodLabel})`;
            if (subtitleEl) subtitleEl.textContent = `Distribusi poin berdasarkan kategori sampah pada ${payload.periodLabel}.`;

            const hasValues = (payload.categoryPoints || []).some((v) => v > 0);
            activeChart = new Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels: hasValues ? payload.categoryLabels : ['Belum ada data'],
                    datasets: [{
                        data: hasValues ? payload.categoryPoints : [1],
                        backgroundColor: hasValues
                            ? ['#65a30d', '#0284c7', '#059669', '#d97706']
                            : ['#e2e8f0'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '58%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 16, font: { size: 12 } },
                        },
                    },
                },
            });
        }
    };

    renderChart('line');

    document.querySelectorAll('[data-select-chart]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const mode = btn.getAttribute('data-select-chart') || 'line';
            renderChart(mode);

            document.querySelectorAll('[data-select-chart]').forEach((b) => {
                const active = b.getAttribute('data-select-chart') === mode;
                b.className = active
                    ? 'px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-600 text-white shadow-2xs cursor-pointer transition'
                    : 'px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-white cursor-pointer transition';
            });
        });
    });
}

function initCustomSelects() {
    const closeAll = (exceptMenu = null) => {
        document.querySelectorAll('[data-cs-menu]').forEach((menu) => {
            if (menu !== exceptMenu) {
                menu.classList.add('hidden');
            }
        });
    };

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-cs-wrapper]')) {
            closeAll();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAll();
        }
    });

    document.querySelectorAll('select[data-custom-select]').forEach((select) => {
        if (select.dataset.csInitialized === '1') return;
        select.dataset.csInitialized = '1';

        const compact = select.dataset.csSize === 'sm';
        select.classList.add('sr-only');
        select.setAttribute('tabindex', '-1');

        const wrapper = document.createElement('div');
        wrapper.setAttribute('data-cs-wrapper', 'true');
        wrapper.className = 'relative w-full';

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = compact
            ? 'w-full rounded-xl border border-slate-300 bg-white hover:border-emerald-500 px-3 py-1.5 text-xs font-semibold text-slate-800 flex items-center justify-between gap-2 shadow-2xs transition cursor-pointer'
            : 'w-full rounded-xl border border-slate-300 bg-white hover:border-emerald-500 px-3.5 py-2.5 text-sm font-semibold text-slate-800 flex items-center justify-between gap-2 shadow-2xs transition cursor-pointer';

        const labelSpan = document.createElement('span');
        labelSpan.className = 'truncate';

        const chevron = document.createElement('span');
        chevron.innerHTML = '<svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>';

        trigger.appendChild(labelSpan);
        trigger.appendChild(chevron);

        const menu = document.createElement('div');
        menu.setAttribute('data-cs-menu', 'true');
        menu.className = 'hidden absolute left-0 right-0 mt-1.5 z-50 min-w-[140px] rounded-2xl bg-white border border-slate-200 shadow-xl p-1.5 flex flex-col gap-0.5 max-h-60 overflow-y-auto';

        const syncUI = () => {
            const selectedOpt = select.options[select.selectedIndex];
            labelSpan.textContent = selectedOpt ? selectedOpt.textContent.trim() : '';

            menu.innerHTML = '';
            Array.from(select.options).forEach((opt, idx) => {
                const isSelected = idx === select.selectedIndex;
                const itemBtn = document.createElement('button');
                itemBtn.type = 'button';
                itemBtn.className = `w-full text-left px-3 py-2 rounded-xl text-xs font-semibold flex items-center justify-between gap-2 transition cursor-pointer ${
                    isSelected
                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                        : 'text-slate-700 hover:bg-slate-50 border border-transparent'
                }`;
                itemBtn.innerHTML = `
                    <span class="truncate">${opt.textContent.trim()}</span>
                    ${isSelected ? '<svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>' : ''}
                `;
                itemBtn.addEventListener('click', () => {
                    select.selectedIndex = idx;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    syncUI();
                    menu.classList.add('hidden');
                });
                menu.appendChild(itemBtn);
            });
        };

        trigger.addEventListener('click', () => {
            const wasHidden = menu.classList.contains('hidden');
            closeAll(menu);
            if (wasHidden) {
                syncUI();
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }
        });

        wrapper.appendChild(trigger);
        wrapper.appendChild(menu);
        syncUI();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initCustomSelects();
    initReportCharts();

    // Render crisp SVG QR codes for any element with data-qr-value
    document.querySelectorAll('[data-qr-value]').forEach(async (el) => {
        const value = el.getAttribute('data-qr-value');
        const size = parseInt(el.getAttribute('data-qr-size') || '180', 10);
        if (!value) return;

        try {
            const svg = await QRCode.toString(value, {
                type: 'svg',
                width: size,
                margin: 1,
                color: {
                    dark: '#0f172a',
                    light: '#ffffff',
                },
            });
            el.innerHTML = svg;
        } catch (err) {
            console.error('QR render failed:', err);
        }
    });

    // Auto-dismiss flash alerts after 5 seconds if marked
    document.querySelectorAll('[data-auto-dismiss]').forEach((el) => {
        setTimeout(() => {
            el.classList.add('opacity-0', 'transition-opacity', 'duration-300');
            setTimeout(() => el.remove(), 300);
        }, 5000);
    });

    // Logout confirmation modal
    const logoutModal = document.getElementById('logout-confirm-modal');
    if (logoutModal) {
        const openLogoutModal = () => logoutModal.classList.remove('hidden');
        const closeLogoutModal = () => logoutModal.classList.add('hidden');

        document.querySelectorAll('[data-open-logout-modal]').forEach((btn) => {
            btn.addEventListener('click', openLogoutModal);
        });

        document.querySelectorAll('[data-close-logout-modal]').forEach((btn) => {
            btn.addEventListener('click', closeLogoutModal);
        });

        logoutModal.addEventListener('click', (e) => {
            if (e.target === logoutModal) {
                closeLogoutModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !logoutModal.classList.contains('hidden')) {
                closeLogoutModal();
            }
        });
    }
});
