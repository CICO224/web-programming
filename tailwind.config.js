import colors from 'tailwindcss/colors';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                // System font first (Apple HIG default); self-hosted Inter is the
                // fallback for platforms with no San Francisco, e.g. Windows/Android.
                sans: [
                    '-apple-system',
                    'BlinkMacSystemFont',
                    'Inter',
                    'system-ui',
                    'Segoe UI',
                    'Roboto',
                    'Helvetica Neue',
                    'Arial',
                    'sans-serif',
                ],
            },
            colors: {
                // The site's main color. Change it here to re-theme every page.
                brand: colors.orange,
                // Text tokens (light / dark), named after the Design System doc.
                ink: {
                    DEFAULT: '#1D1D1F',
                    secondary: '#6E6E73',
                    // #6E6E73 (not #86868B): 4.5:1 on white and the grey page.
                    tertiary: '#6E6E73',
                    dark: '#F5F5F7',
                    'dark-secondary': '#98989D',
                    // #8E8E93 (not #6E6E73): 4.5:1+ on the #1C1C1E cards.
                    'dark-tertiary': '#8E8E93',
                },
                // Background surfaces (light / dark).
                surface: {
                    page: '#F5F5F7',
                    card: '#FFFFFF',
                    'page-dark': '#000000',
                    'card-dark': '#1C1C1E',
                    'raised-dark': '#2C2C2E',
                },
                hairline: 'rgba(0, 0, 0, 0.08)',
                'hairline-dark': 'rgba(255, 255, 255, 0.12)',
            },
            borderRadius: {
                control: '10px',
                card: '16px',
                sheet: '22px',
                // Large hero / feature panels (the dark wave panels).
                panel: '28px',
            },
            boxShadow: {
                card: '0 1px 2px rgba(0, 0, 0, .04), 0 8px 24px rgba(0, 0, 0, .06)',
                sheet: '0 2px 8px rgba(0, 0, 0, .06), 0 24px 48px rgba(0, 0, 0, .16)',
                // Floating glass bars (nav, tab bar).
                float: '0 1px 1px rgba(0, 0, 0, .04), 0 12px 32px rgba(0, 0, 0, .08)',
            },
            fontSize: {
                'large-title': ['2.125rem', { lineHeight: '2.5625rem', fontWeight: '600' }],
                title: ['1.75rem', { lineHeight: '2.125rem', fontWeight: '600' }],
                headline: ['1.0625rem', { lineHeight: '1.375rem', fontWeight: '600' }],
                body: ['1.0625rem', { lineHeight: '1.375rem', fontWeight: '400' }],
                callout: ['1rem', { lineHeight: '1.375rem', fontWeight: '400' }],
                footnote: ['0.8125rem', { lineHeight: '1.125rem', fontWeight: '400' }],
            },
            transitionTimingFunction: {
                apple: 'cubic-bezier(.25, .1, .25, 1)',
            },
            transitionDuration: {
                250: '250ms',
            },
            scale: {
                97: '.97',
            },
        },
    },

    plugins: [forms],
};
