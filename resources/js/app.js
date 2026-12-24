import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

const THEME_STORAGE_KEY = 'rapcash-theme';

function resolveInitialTheme() {
    try {
        const saved = localStorage.getItem(THEME_STORAGE_KEY);
        if (saved === 'dark' || saved === 'light') {
            return saved === 'dark';
        }
    } catch {
        // Ignore storage restrictions
    }

    return window.matchMedia?.('(prefers-color-scheme: dark)').matches ?? false;
}

Alpine.store('theme', {
    dark: resolveInitialTheme(),

    init() {
        this.apply();
    },

    toggle() {
        this.dark = !this.dark;
        this.apply();

        try {
            localStorage.setItem(THEME_STORAGE_KEY, this.dark ? 'dark' : 'light');
        } catch {
            // Ignore storage restrictions
        }
    },

    apply() {
        document.documentElement.classList.toggle('dark', this.dark);
    },
});

let nextToastId = 1;
const toastTimers = new Map();

Alpine.store('toast', {
    items: [],

    show(payload) {
        const config = typeof payload === 'string' ? { message: payload } : (payload || {});
        const message = (config.message ?? '').toString().trim();

        if (!message) {
            return null;
        }

        const allowedTypes = ['success', 'error', 'warning', 'info'];
        const type = allowedTypes.includes(config.type) ? config.type : 'info';
        const duration = typeof config.duration === 'number' ? config.duration : (type === 'error' ? 5600 : 4200);
        const id = nextToastId++;

        const item = {
            id,
            type,
            title: config.title ? config.title.toString() : null,
            message,
            duration,
            remaining: duration,
            startedAt: Date.now(),
            paused: false,
        };

        this.items = [...this.items.slice(-3), item];

        if (duration > 0) {
            this.scheduleDismiss(id, duration);
        }

        return id;
    },

    success(message, title = null) {
        return this.show({ type: 'success', title, message });
    },

    error(message, title = null) {
        return this.show({ type: 'error', title, message });
    },

    warning(message, title = null) {
        return this.show({ type: 'warning', title, message });
    },

    info(message, title = null) {
        return this.show({ type: 'info', title, message });
    },

    scheduleDismiss(id, delay) {
        this.clearTimer(id);

        const timer = window.setTimeout(() => {
            this.dismiss(id);
        }, delay);

        toastTimers.set(id, timer);
    },

    clearTimer(id) {
        const existing = toastTimers.get(id);
        if (existing) {
            window.clearTimeout(existing);
            toastTimers.delete(id);
        }
    },

    pause(id) {
        const item = this.items.find((entry) => entry.id === id);
        if (!item || item.paused || item.duration <= 0) {
            return;
        }

        this.clearTimer(id);
        const elapsed = Date.now() - item.startedAt;
        item.remaining = Math.max(400, item.remaining - elapsed);
        item.paused = true;
    },

    resume(id) {
        const item = this.items.find((entry) => entry.id === id);
        if (!item || !item.paused || item.duration <= 0) {
            return;
        }

        item.paused = false;
        item.startedAt = Date.now();
        this.scheduleDismiss(id, item.remaining);
    },

    dismiss(id) {
        this.clearTimer(id);
        this.items = this.items.filter((entry) => entry.id !== id);
    },
});

window.addEventListener('rapcash:toast', (event) => {
    Alpine.store('toast').show(event.detail);
});

Alpine.data('transactionForm', (config = {}) => ({
    wallets: Array.isArray(config.wallets) ? config.wallets : [],
    categories: Array.isArray(config.categories) ? config.categories : [],
    currency: config.currency || 'IDR',
    transactionId: config.transactionId ?? null,
    type: config.initialType || 'expense',
    walletId: config.initialWalletId ? String(config.initialWalletId) : '',
    targetWalletId: config.initialTargetWalletId ? String(config.initialTargetWalletId) : '',
    categoryId: config.initialCategoryId ? String(config.initialCategoryId) : '',
    transactionDate: config.initialDate || new Date().toISOString().slice(0, 10),
    note: config.initialNote || '',
    rawAmount: '',
    displayAmount: '',

    init() {
        this.ensureValidDefaults();
        if (config.initialAmount !== undefined && config.initialAmount !== null && config.initialAmount !== '') {
            this.setNumericAmount(config.initialAmount);
        }
    },

    thousandSeparator() {
        return ['IDR', 'EUR'].includes(this.currency) ? '.' : ',';
    },

    decimalSeparator() {
        return ['IDR', 'EUR'].includes(this.currency) ? ',' : '.';
    },

    formatNumberString(raw) {
        const clean = String(raw ?? '').trim();
        if (!clean) {
            return '';
        }

        const [intPartRaw, decPartRaw] = clean.split('.');
        const intPart = (intPartRaw || '0').replace(/^0+(?=\d)/, '');
        const grouped = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, this.thousandSeparator());

        if (decPartRaw !== undefined && decPartRaw !== '') {
            return grouped + this.decimalSeparator() + decPartRaw.slice(0, 2);
        }

        return grouped;
    },

    setNumericAmount(value) {
        const numeric = Number(value);
        if (!Number.isFinite(numeric) || numeric <= 0) {
            this.rawAmount = '';
            this.displayAmount = '';
            return;
        }

        const fixed = Number.isInteger(numeric) ? String(numeric) : numeric.toFixed(2).replace(/0+$/, '').replace(/\.$/, '');
        this.rawAmount = fixed;
        this.displayAmount = this.formatNumberString(fixed);
    },

    onAmountInput(event) {
        const input = event.target.value || '';
        const decSep = this.decimalSeparator();
        const escapedDec = decSep === '.' ? '\\.' : ',';
        const allowedRegex = new RegExp(`[^\\d${escapedDec}]`, 'g');

        let sanitized = input.replace(allowedRegex, '');
        const firstDecIndex = sanitized.indexOf(decSep);
        let hasTrailingDecimal = false;

        if (firstDecIndex !== -1) {
            const intPart = sanitized.slice(0, firstDecIndex).replace(new RegExp(escapedDec, 'g'), '');
            const decPart = sanitized.slice(firstDecIndex + 1).replace(new RegExp(escapedDec, 'g'), '').slice(0, 2);
            hasTrailingDecimal = decPart.length === 0;
            sanitized = intPart + (decPart ? '.' + decPart : '');
        }

        const [rawInt, rawDec] = sanitized.split('.');
        const normalizedInt = (rawInt || '').replace(/^0+(?=\d)/, '');

        if (!normalizedInt && !rawDec) {
            this.rawAmount = '';
            this.displayAmount = hasTrailingDecimal ? '0' + decSep : '';
            event.target.value = this.displayAmount;
            return;
        }

        const baseInt = normalizedInt || '0';
        this.rawAmount = rawDec !== undefined ? `${baseInt}.${rawDec}` : baseInt;

        const grouped = baseInt.replace(/\B(?=(\d{3})+(?!\d))/g, this.thousandSeparator());
        this.displayAmount = hasTrailingDecimal
            ? grouped + decSep
            : (rawDec !== undefined ? grouped + decSep + rawDec : grouped);

        event.target.value = this.displayAmount;
    },

    addQuickAmount(delta) {
        const current = Number(this.rawAmount || 0);
        const next = Math.round((current + Number(delta)) * 100) / 100;
        this.setNumericAmount(next);
    },

    clearAmount() {
        this.rawAmount = '';
        this.displayAmount = '';
    },

    filteredCategories() {
        if (this.type === 'transfer') {
            return [];
        }

        return this.categories.filter((category) => category.type === this.type);
    },

    ensureValidDefaults() {
        if (!this.walletId && this.wallets.length > 0) {
            this.walletId = String(this.wallets[0].id);
        }

        if (this.type === 'transfer') {
            if (!this.targetWalletId || this.targetWalletId === this.walletId) {
                const alternative = this.wallets.find((wallet) => String(wallet.id) !== this.walletId);
                this.targetWalletId = alternative ? String(alternative.id) : '';
            }
            return;
        }

        const matching = this.filteredCategories();
        const exists = matching.some((category) => String(category.id) === this.categoryId);
        if (!exists) {
            this.categoryId = matching.length > 0 ? String(matching[0].id) : '';
        }
    },

    setType(nextType) {
        this.type = nextType;
        this.ensureValidDefaults();
    },

    swapWallets() {
        const previousSource = this.walletId;
        this.walletId = this.targetWalletId;
        this.targetWalletId = previousSource;
    },

    setDateOffset(days) {
        const date = new Date();
        date.setDate(date.getDate() + days);
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        this.transactionDate = `${year}-${month}-${day}`;
    },

    selectedWallet() {
        return this.wallets.find((wallet) => String(wallet.id) === this.walletId) || null;
    },

    selectedTargetWallet() {
        return this.wallets.find((wallet) => String(wallet.id) === this.targetWalletId) || null;
    },

    loadTransaction(detail) {
        this.transactionId = detail.id ?? null;
        this.type = detail.type || 'expense';
        this.walletId = detail.wallet_id ? String(detail.wallet_id) : '';
        this.targetWalletId = detail.target_wallet_id ? String(detail.target_wallet_id) : '';
        this.categoryId = detail.category_id ? String(detail.category_id) : '';
        this.transactionDate = detail.transaction_date || new Date().toISOString().slice(0, 10);
        this.note = detail.note || '';
        this.setNumericAmount(detail.amount ?? '');
        this.ensureValidDefaults();
    },

    canSubmit() {
        const numeric = Number(this.rawAmount);
        if (!Number.isFinite(numeric) || numeric <= 0 || !this.walletId) {
            return false;
        }

        if (this.type === 'transfer') {
            return Boolean(this.targetWalletId) && this.targetWalletId !== this.walletId;
        }

        return Boolean(this.categoryId);
    },
}));

Alpine.start();

function supportsWebGL() {
    try {
        const probe = document.createElement('canvas');
        return Boolean(
            window.WebGLRenderingContext &&
            (probe.getContext('webgl2') || probe.getContext('webgl') || probe.getContext('experimental-webgl'))
        );
    } catch {
        return false;
    }
}

function shouldDisableHeavy3D() {
    const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    const saveData = navigator.connection?.saveData === true;

    return reducedMotion || saveData || !supportsWebGL();
}

function initHero3D() {
    const container = document.querySelector('[data-rapcash-hero-3d]');
    if (!container) {
        return;
    }

    if (shouldDisableHeavy3D()) {
        container.dataset.threeState = 'fallback';
        return;
    }

    let initialized = false;
    let destroyScene = null;

    const mountScene = () => {
        if (initialized) {
            return;
        }
        initialized = true;

        const schedule = window.requestIdleCallback
            ? (fn) => window.requestIdleCallback(fn, { timeout: 500 })
            : (fn) => window.setTimeout(fn, 60);

        schedule(async () => {
            try {
                const { mountHeroWalletCard } = await import('./three/hero-wallet-card.js');
                destroyScene = mountHeroWalletCard(container);
            } catch {
                container.dataset.threeState = 'fallback';
            }
        });
    };

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                if (entries.some((entry) => entry.isIntersecting)) {
                    observer.disconnect();
                    mountScene();
                }
            },
            { rootMargin: '120px' }
        );

        observer.observe(container);
    } else {
        mountScene();
    }

    window.addEventListener('pagehide', () => {
        if (typeof destroyScene === 'function') {
            destroyScene();
            destroyScene = null;
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHero3D, { once: true });
} else {
    initHero3D();
}
