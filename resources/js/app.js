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
