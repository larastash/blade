import colors from 'tailwindcss/colors';
import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './**/*.blade.php',
        './**/*.js',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Noto Sans"', ...defaultTheme.fontFamily.sans],
                serif: ['"Noto Serif"', ...defaultTheme.fontFamily.serif],
                mono: ['"Noto Sans Mono"', ...defaultTheme.fontFamily.mono],
            },
            fontSize: {
                'xs': ['0.6875rem', { lineHeight: '1rem' }], // 11px / 16px
                'sm': ['0.8125rem', { lineHeight: '1.25rem' }], // 13px / 20px
                'base': ['0.9375rem', { lineHeight: '1.375rem' }], // 15px / 22px
                'lg': ['1.0625rem', { lineHeight: '1.5rem' }], // 17px / 24px
                'xl': ['1.1875rem', { lineHeight: '1.75rem' }], // 19px / 28px
                '2xl': ['1.375rem', { lineHeight: '1.875rem' }], // 22px / 30px
                '3xl': ['1.75rem', { lineHeight: '2.25rem' }], // 28px / 36px
            },
        },
    },
}
