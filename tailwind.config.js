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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                rapcash: {
                    primary: '#10B981',
                    'primary-deep': '#059669',
                    'primary-container': '#D1FAE5',
                    'canvas-light': '#F6FAF7',
                    'canvas-dark': '#091410',
                    income: '#10B981',
                    expense: '#F43F5E',
                    warning: '#F59E0B',
                    transfer: '#0EA5E9',
                },
            },
            boxShadow: {
                glass: '0 12px 32px -18px rgba(6, 78, 59, 0.14), 0 2px 8px -2px rgba(6, 78, 59, 0.05)',
                'glass-dark': '0 18px 38px -16px rgba(0, 0, 0, 0.52), 0 2px 10px -2px rgba(0, 0, 0, 0.32)',
                'emerald-soft': '0 12px 26px -10px rgba(5, 150, 105, 0.42)',
            },
        },
    },

    plugins: [forms],
};
