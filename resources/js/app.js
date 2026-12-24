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
