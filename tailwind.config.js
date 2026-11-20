import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Soft mailbox red (the mailboxes in the meadow background): buttons and focus states.
                mailbox: {
                    50: '#fdf3f2',
                    100: '#fbe4e1',
                    200: '#f6cbc6',
                    300: '#eda69d',
                    400: '#e0796f',
                    500: '#c45d55',
                    600: '#b04c45',
                    700: '#8f3d37',
                    800: '#74332f',
                    900: '#5f2c29',
                    950: '#33140f',
                },
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0) rotate(-2deg)' },
                    '50%': { transform: 'translateY(-8px) rotate(2deg)' },
                },
            },
            animation: {
                float: 'float 3s ease-in-out infinite',
            },
        },
    },

    plugins: [forms, typography],
};
