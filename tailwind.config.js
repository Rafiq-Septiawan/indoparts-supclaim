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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    navy: '#1F2A5C',
                    'navy-dark': '#141C3E',
                    'navy-light': '#2A3875',
                    sky: '#29A8E0',
                    'sky-light': '#EBF7FD',
                    'sky-dark': '#1C88B8',
                    red: '#E3262E',
                    'red-dark': '#C51C23',
                    'red-light': '#FDE8E9',
                    gray: '#F5F7FB',
                },
            },
        },
    },

    plugins: [forms],
};
