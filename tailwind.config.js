import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
           fontFamily: {
            sans: ['Outfit', ...defaultTheme.fontFamily.sans],
            display: ['Bricolage Grotesque', 'sans-serif'],
        },

            colors: {
                'azul-oscuro-logiui': 'rgb(7, 19, 38)',
            },
        },
    },

    plugins: [forms, typography],
};
