import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
        './app/View/Components/**/*.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50:  '#f0f7ff',
                    100: '#e0eefe',
                    200: '#bae0fd',
                    300: '#7dc6fc',
                    400: '#38a8f8',
                    500: '#0e8be9',
                    600: '#016ec7',
                    700: '#0257a1',
                    800: '#064a85',
                    900: '#0b3f6e',
                },
            },
        },
    },
    plugins: [forms, typography],
};
