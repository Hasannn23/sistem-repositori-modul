import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                reading: ['"Literata"', ...defaultTheme.fontFamily.serif],
                serif: ['"Literata"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                // Tema resmi logo UINSSC: Hijau Zamrud Tua (#065A3C)
                emerald: {
                    50: '#EEF6F2',
                    100: '#D6EBE1',
                    200: '#B0D8C5',
                    300: '#7DC0A2',
                    400: '#49A37C',
                    500: '#1D845B',
                    600: '#0E6E4A',
                    700: '#065A3C',
                    800: '#054931',
                    900: '#043826',
                    950: '#022418',
                },
                // Tema resmi logo UINSSC: Emas / Ochre (#BA8A30)
                amber: {
                    50: '#FBF7EC',
                    100: '#F5E9CC',
                    200: '#E9CF94',
                    300: '#DAB362',
                    400: '#CA9B3E',
                    500: '#BA8A30',
                    600: '#9E7124',
                    700: '#825B1C',
                    800: '#694816',
                    900: '#4F3511',
                    950: '#301F08',
                },
                uinssc: {
                    green: '#065A3C',
                    'green-dark': '#054931',
                    'green-deep': '#03261A',
                    gold: '#BA8A30',
                    'gold-dark': '#966C36',
                    'gold-soft': '#F5E9CC',
                },
            },
            zIndex: {
                '35': '35',
            },
        },
    },

    plugins: [forms],
};
