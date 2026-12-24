import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                rapcash: {
                    primary: '#10B981',
                    'primary-deep': '#059669',
                    'primary-container': '#D1FAE5',
                    'canvas-light': '#F3F8F5',
                    'canvas-dark': '#091410',
                    income: '#10B981',
                    expense: '#F43F5E',
                    warning: '#F59E0B',
                    transfer: '#0EA5E9',
                },
            },
            boxShadow: {
                glass: '0 20px 44px -20px rgba(6, 78, 59, 0.16), 0 4px 14px -4px rgba(15, 41, 30, 0.06)',
                'glass-dark': '0 24px 48px -18px rgba(0, 0, 0, 0.55), 0 4px 16px -4px rgba(0, 0, 0, 0.35)',
                'emerald-soft': '0 14px 28px -12px rgba(16, 185, 129, 0.42)',
            },
        },
    },

    plugins: [forms],
};
