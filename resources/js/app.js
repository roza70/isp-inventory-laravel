
import './bootstrap';

import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';
import 'bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const sidebarBody = document.querySelector('.isp-sidebar-body');

if (sidebarBody) {
    const sidebarScrollKey = 'isp-inventory-sidebar-scroll-top';
    const saveSidebarScroll = () => {
        try {
            sessionStorage.setItem(sidebarScrollKey, String(sidebarBody.scrollTop));
        } catch {
            // Navigation remains functional when browser storage is unavailable.
        }
    };
    const restoreSidebarScroll = () => {
        try {
            const savedScrollTop = Number(sessionStorage.getItem(sidebarScrollKey) || 0);
            const maxScrollTop = Math.max(0, sidebarBody.scrollHeight - sidebarBody.clientHeight);
            sidebarBody.scrollTop = Math.min(Math.max(0, savedScrollTop), maxScrollTop);
        } catch {
            // Leave the sidebar at its default position when browser storage is unavailable.
        }
    };

    sidebarBody.addEventListener('scroll', saveSidebarScroll, { passive: true });
    sidebarBody.querySelectorAll('a.nav-link').forEach((link) => {
        link.addEventListener('click', saveSidebarScroll);
    });
    window.addEventListener('pagehide', saveSidebarScroll);
    window.addEventListener('pageshow', restoreSidebarScroll);
    requestAnimationFrame(restoreSidebarScroll);
}

const dashboardCharts = document.querySelector('[data-dashboard-charts]');

if (dashboardCharts?.querySelector('canvas')) {
    import('chart.js/auto').then(({ default: Chart }) => {
        const chartData = (key) => JSON.parse(dashboardCharts.dataset[key] || '[]');
        const colors = {
            navy: '#263f70',
            blue: '#4c79b8',
            cyan: '#63a7c4',
            red: '#cd6b73',
            slate: '#9aa8ba',
            writtenOff: '#8795a8',
            wasted: '#c5ced9',
            grid: '#e8edf4',
            text: '#718096',
        };

        Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
        Chart.defaults.color = colors.text;

        const wrapProductLabel = (value, maxCharacters = 23, maxLines = 2) => {
            const words = String(value).trim().split(/\s+/).filter(Boolean);
            const lines = [];
            let currentLine = '';

            words.forEach((word) => {
                while (word.length > maxCharacters) {
                    if (currentLine) {
                        lines.push(currentLine);
                        currentLine = '';
                    }

                    const breakAt = word.lastIndexOf('-', maxCharacters - 1);
                    const segmentLength = breakAt > 8 ? breakAt + 1 : maxCharacters;
                    lines.push(word.slice(0, segmentLength));
                    word = word.slice(segmentLength);
                }

                const candidate = currentLine ? `${currentLine} ${word}` : word;
                if (candidate.length > maxCharacters && currentLine) {
                    lines.push(currentLine);
                    currentLine = word;
                } else {
                    currentLine = candidate;
                }
            });

            if (currentLine) lines.push(currentLine);
            if (lines.length > maxLines) {
                lines.length = maxLines;
                lines[maxLines - 1] = `${lines[maxLines - 1].slice(0, maxCharacters - 1)}…`;
            }

            return lines;
        };

        const productBarValueLabels = {
            id: 'dashboardProductBarValueLabels',
            afterDatasetsDraw(chart) {
                const { ctx } = chart;
                const dataset = chart.data.datasets[0];
                const bars = chart.getDatasetMeta(0).data;
                const formatter = new Intl.NumberFormat();

                ctx.save();
                ctx.font = '600 11px ' + Chart.defaults.font.family;
                ctx.fillStyle = colors.navy;
                ctx.textBaseline = 'middle';

                bars.forEach((bar, index) => {
                    const value = Number(dataset.data[index] ?? 0);
                    const text = formatter.format(value);
                    const startX = value > 0 ? bar.x + 8 : bar.x + 6;
                    const labelWidth = ctx.measureText(text).width;
                    const rightLimit = chart.width - 8;

                    if (startX + labelWidth > rightLimit && bar.width >= labelWidth + 12) {
                        ctx.textAlign = 'right';
                        ctx.fillStyle = '#fff';
                        ctx.fillText(text, bar.x - 6, bar.y);
                    } else if (startX + labelWidth > rightLimit) {
                        ctx.textAlign = 'right';
                        ctx.fillStyle = colors.navy;
                        ctx.fillText(text, rightLimit, bar.y);
                    } else {
                        ctx.textAlign = 'left';
                        ctx.fillStyle = colors.navy;
                        ctx.fillText(text, startX, bar.y);
                    }
                });

                ctx.restore();
            },
        };

        const statusCanvas = document.getElementById('dashboardStatusChart');
        if (statusCanvas) {
            new Chart(statusCanvas, {
                type: 'doughnut',
                data: {
                    labels: chartData('statusLabels'),
                    datasets: [{
                        data: chartData('statusValues'),
                        backgroundColor: [colors.blue, colors.cyan, colors.red, colors.writtenOff, colors.wasted],
                        borderColor: '#fff',
                        borderWidth: 4,
                        hoverOffset: 4,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    animation: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, pointStyle: 'circle', padding: 18, boxWidth: 8 },
                        },
                        tooltip: {
                            callbacks: {
                                label: (context) => `${context.label}: ${new Intl.NumberFormat().format(context.raw)}`,
                            },
                        },
                    },
                },
            });
        }

        const productCanvas = document.getElementById('dashboardProductChart');
        if (productCanvas) {
            new Chart(productCanvas, {
                type: 'bar',
                data: {
                    labels: chartData('productLabels'),
                    datasets: [{
                        label: 'Devices in stock',
                        data: chartData('productValues'),
                        backgroundColor: 'rgba(53, 106, 195, .86)',
                        hoverBackgroundColor: colors.navy,
                        borderColor: '#356ac3',
                        borderWidth: 1,
                        borderRadius: 6,
                        borderSkipped: false,
                        maxBarThickness: 24,
                    }],
                },
                plugins: [productBarValueLabels],
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: false,
                    layout: { padding: { right: 32, top: 4, bottom: 4 } },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                title: (items) => items[0]?.label ?? '',
                                label: (context) => `Available stock: ${new Intl.NumberFormat().format(context.raw)} devices`,
                            },
                        },
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: { precision: 0, padding: 8 },
                            grid: { color: colors.grid, drawBorder: false },
                        },
                        y: {
                            grid: { display: false, drawBorder: false },
                            ticks: {
                                autoSkip: false,
                                padding: 10,
                                callback(value) {
                                    return wrapProductLabel(this.getLabelForValue(value));
                                },
                            },
                        },
                    },
                },
            });
        }

        const warehouseCanvas = document.getElementById('dashboardWarehouseChart');
        if (warehouseCanvas) {
            new Chart(warehouseCanvas, {
                type: 'bar',
                data: {
                    labels: chartData('warehouseLabels'),
                    datasets: [{
                        label: 'Devices in stock',
                        data: chartData('warehouseValues'),
                        backgroundColor: 'rgba(76, 121, 184, .82)',
                        hoverBackgroundColor: colors.navy,
                        borderRadius: 6,
                        borderSkipped: false,
                        maxBarThickness: 46,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (context) => ` ${new Intl.NumberFormat().format(context.raw)} devices`,
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: { autoSkip: false, maxRotation: 40, minRotation: 0, padding: 8 },
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, padding: 8 },
                            grid: { color: colors.grid, drawBorder: false },
                        },
                    },
                },
            });
        }

        const monthlyTrendCanvas = document.getElementById('dashboardMonthlyTrendChart');
        if (monthlyTrendCanvas) {
            new Chart(monthlyTrendCanvas, {
                type: 'line',
                data: {
                    labels: chartData('monthlyLabels'),
                    datasets: [
                        {
                            label: 'Issued',
                            data: chartData('monthlyIssued'),
                            borderColor: colors.blue,
                            backgroundColor: 'rgba(76, 121, 184, .12)',
                            pointBackgroundColor: colors.blue,
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            borderWidth: 2.5,
                            tension: .25,
                        },
                        {
                            label: 'Returned',
                            data: chartData('monthlyReturned'),
                            borderColor: colors.cyan,
                            backgroundColor: 'rgba(99, 167, 196, .10)',
                            pointBackgroundColor: colors.cyan,
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            borderWidth: 2.5,
                            tension: .25,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, pointStyle: 'circle', padding: 18, boxWidth: 8 },
                        },
                        tooltip: {
                            callbacks: {
                                label: (context) => `${context.dataset.label}: ${new Intl.NumberFormat().format(context.raw)}`,
                            },
                        },
                    },
                    scales: {
                        x: { grid: { display: false, drawBorder: false } },
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, padding: 8 },
                            grid: { color: colors.grid, drawBorder: false },
                        },
                    },
                },
            });
        }
    }).catch((error) => {
        console.error('Dashboard charts could not be initialized.', error);
    });
}
