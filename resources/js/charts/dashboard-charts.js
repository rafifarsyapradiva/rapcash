import {
    ArcElement,
    BarController,
    BarElement,
    CategoryScale,
    Chart,
    DoughnutController,
    Legend,
    LinearScale,
    Tooltip,
} from 'chart.js';

Chart.register(
    BarController,
    BarElement,
    DoughnutController,
    ArcElement,
    CategoryScale,
    LinearScale,
    Tooltip,
    Legend
);

const CURRENCY_LOCALES = {
    IDR: 'id-ID',
    EUR: 'de-DE',
    USD: 'en-US',
    SGD: 'en-US',
    MYR: 'en-US',
};

export function formatChartMoney(amount, currency = 'IDR', hidden = false) {
    if (hidden) {
        return `${currency} •••••••`;
    }

    const numeric = Number(amount) || 0;
    const isNegative = numeric < 0;
    const abs = Math.abs(numeric);
    const hasFraction = Math.abs(abs - Math.round(abs)) > 0.004;
    const locale = CURRENCY_LOCALES[currency] || 'id-ID';

    const formattedNumber = new Intl.NumberFormat(locale, {
        minimumFractionDigits: ['USD', 'SGD', 'MYR', 'EUR'].includes(currency) ? 2 : (hasFraction ? 2 : 0),
        maximumFractionDigits: 2,
    }).format(abs);

    const prefixed = (() => {
        switch (currency) {
            case 'IDR':
                return `Rp ${formattedNumber}`;
            case 'USD':
                return `$${formattedNumber}`;
            case 'SGD':
                return `S$${formattedNumber}`;
            case 'MYR':
                return `RM ${formattedNumber}`;
            case 'EUR':
                return `€${formattedNumber}`;
            default:
                return `${currency} ${formattedNumber}`;
        }
    })();

    return isNegative ? `-${prefixed}` : prefixed;
}

export function formatCompactTick(value, currency = 'IDR', hidden = false) {
    if (hidden) {
        return '•••';
    }

    const num = Number(value) || 0;
    const abs = Math.abs(num);
    const sign = num < 0 ? '-' : '';

    if (currency === 'IDR' || currency === 'MYR') {
        if (abs >= 1_000_000_000) {
            return `${sign}${(abs / 1_000_000_000).toFixed(1).replace(/\.0$/, '').replace('.', ',')} M`;
        }
        if (abs >= 1_000_000) {
            return `${sign}${(abs / 1_000_000).toFixed(1).replace(/\.0$/, '').replace('.', ',')} jt`;
        }
        if (abs >= 1_000) {
            return `${sign}${(abs / 1_000).toFixed(0)} rb`;
        }

        return `${sign}${abs}`;
    }

    if (abs >= 1_000_000) {
        return `${sign}${(abs / 1_000_000).toFixed(1).replace(/\.0$/, '')}M`;
    }
    if (abs >= 1_000) {
        return `${sign}${(abs / 1_000).toFixed(0)}K`;
    }

    return `${sign}${abs}`;
}

export function getChartPalette(isDark) {
    return {
        textColor: isDark ? 'rgba(236, 253, 245, 0.78)' : 'rgba(6, 78, 59, 0.78)',
        gridColor: isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(6, 78, 59, 0.08)',
        tooltipBg: isDark ? 'rgba(9, 20, 16, 0.95)' : 'rgba(2, 44, 34, 0.94)',
        tooltipBorder: isDark ? 'rgba(255, 255, 255, 0.14)' : 'rgba(16, 185, 129, 0.25)',
        donutBorder: isDark ? '#0F2019' : '#FFFFFF',
    };
}

function prefersReducedMotion() {
    return window.matchMedia?.('(prefers-reduced-motion: reduce)').matches ?? false;
}

export function createCashflowChart(canvas, series, state) {
    const palette = getChartPalette(state.isDark);
    const reduced = prefersReducedMotion();

    return new Chart(canvas.getContext('2d'), {
        type: 'bar',
        data: {
            labels: series.labels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: series.income,
                    backgroundColor: '#10B981',
                    hoverBackgroundColor: '#059669',
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 22,
                    barPercentage: 0.78,
                    categoryPercentage: 0.68,
                },
                {
                    label: 'Pengeluaran',
                    data: series.expense,
                    backgroundColor: '#F43F5E',
                    hoverBackgroundColor: '#E11D48',
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 22,
                    barPercentage: 0.78,
                    categoryPercentage: 0.68,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: reduced ? 0 : 280,
            },
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    align: 'end',
                    labels: {
                        color: palette.textColor,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 8,
                        boxHeight: 8,
                        padding: 16,
                        font: {
                            family: '"Plus Jakarta Sans", sans-serif',
                            size: 12,
                            weight: '600',
                        },
                    },
                },
                tooltip: {
                    backgroundColor: palette.tooltipBg,
                    borderColor: palette.tooltipBorder,
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 14,
                    titleColor: '#ECFDF5',
                    bodyColor: '#D1FAE5',
                    titleFont: {
                        family: '"Plus Jakarta Sans", sans-serif',
                        size: 12,
                        weight: '700',
                    },
                    bodyFont: {
                        family: '"JetBrains Mono", monospace',
                        size: 12,
                        weight: '600',
                    },
                    callbacks: {
                        title(items) {
                            const index = items[0]?.dataIndex ?? 0;
                            const activeSeries = state.getActiveSeries();
                            return activeSeries.tooltips?.[index] ?? items[0]?.label ?? '';
                        },
                        label(ctx) {
                            return ` ${ctx.dataset.label}: ${formatChartMoney(ctx.parsed.y, state.currency, state.hideBalances)}`;
                        },
                    },
                },
            },
            scales: {
                x: {
                    grid: {
                        display: false,
                    },
                    border: {
                        display: false,
                    },
                    ticks: {
                        color: palette.textColor,
                        font: {
                            family: '"Plus Jakarta Sans", sans-serif',
                            size: 11,
                            weight: '600',
                        },
                    },
                },
                y: {
                    beginAtZero: true,
                    border: {
                        display: false,
                    },
                    grid: {
                        color: palette.gridColor,
                        drawTicks: false,
                    },
                    ticks: {
                        color: palette.textColor,
                        maxTicksLimit: 5,
                        padding: 8,
                        font: {
                            family: '"JetBrains Mono", monospace',
                            size: 11,
                            weight: '500',
                        },
                        callback(value) {
                            return formatCompactTick(value, state.currency, state.hideBalances);
                        },
                    },
                },
            },
        },
    });
}

export function createCategoryDonutChart(canvas, categories, state) {
    const palette = getChartPalette(state.isDark);
    const reduced = prefersReducedMotion();

    return new Chart(canvas.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: categories.map((item) => item.name),
            datasets: [
                {
                    data: categories.map((item) => item.amount),
                    backgroundColor: categories.map((item) => item.color),
                    borderColor: palette.donutBorder,
                    borderWidth: 2,
                    hoverOffset: 6,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            animation: {
                duration: reduced ? 0 : 320,
            },
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    backgroundColor: palette.tooltipBg,
                    borderColor: palette.tooltipBorder,
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 14,
                    titleColor: '#ECFDF5',
                    bodyColor: '#D1FAE5',
                    titleFont: {
                        family: '"Plus Jakarta Sans", sans-serif',
                        size: 12,
                        weight: '700',
                    },
                    bodyFont: {
                        family: '"JetBrains Mono", monospace',
                        size: 12,
                        weight: '600',
                    },
                    callbacks: {
                        label(ctx) {
                            const item = categories[ctx.dataIndex];
                            const formatted = formatChartMoney(ctx.parsed, state.currency, state.hideBalances);
                            const pct = item ? `${Number(item.percentage).toFixed(1).replace('.', ',')}%` : '';
                            return pct ? ` ${formatted} (${pct})` : ` ${formatted}`;
                        },
                    },
                },
            },
        },
    });
}

export function applyChartTheme(cashflowChart, donutChart, isDark) {
    const palette = getChartPalette(isDark);

    if (cashflowChart) {
        cashflowChart.options.plugins.legend.labels.color = palette.textColor;
        cashflowChart.options.plugins.tooltip.backgroundColor = palette.tooltipBg;
        cashflowChart.options.plugins.tooltip.borderColor = palette.tooltipBorder;
        cashflowChart.options.scales.x.ticks.color = palette.textColor;
        cashflowChart.options.scales.y.ticks.color = palette.textColor;
        cashflowChart.options.scales.y.grid.color = palette.gridColor;
        cashflowChart.update('none');
    }

    if (donutChart) {
        donutChart.data.datasets[0].borderColor = palette.donutBorder;
        donutChart.options.plugins.tooltip.backgroundColor = palette.tooltipBg;
        donutChart.options.plugins.tooltip.borderColor = palette.tooltipBorder;
        donutChart.update('none');
    }
}
