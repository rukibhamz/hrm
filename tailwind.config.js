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
                sans: ['Poppins', 'sans-serif', ...defaultTheme.fontFamily.sans],
                secondary: ['Montserrat', 'sans-serif'],
            },
            colors: {
                // Apple-inspired "System" colors
                apple: {
                    50: '#F5F5F7', // Reference background grey
                    100: '#E5E5E7',
                    200: '#D2D2D7',
                    300: '#C7C7CC',
                    400: '#AEAEB2',
                    500: '#8E8E93',
                    600: '#636366', // Text secondary
                    700: '#3A3A3C',
                    800: '#1C1C1E', // Text primary (Dark Mode)
                    900: '#000000',
                    blue: '#007AFF', // System Blue
                    green: '#34C759', // System Green
                    red: '#FF3B30',   // System Red
                    orange: '#FF9500', // System Orange
                    yellow: '#FFCC00', // System Yellow
                    purple: '#AF52DE', // System Purple
                    teal: '#5AC8FA',   // System Teal
                    indigo: '#5856D6', // System Indigo
                },
                slate: {
                    850: '#182030', // Custom dark shade for better contrast
                }
            },
            boxShadow: {
                'apple-card': '0 4px 24px rgba(0, 0, 0, 0.06)', // Soft, diffuse shadow
                'apple-hover': '0 8px 32px rgba(0, 0, 0, 0.12)', // Deeper shadow for hover
                'glass-sm': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
            },
            backdropBlur: {
                xs: '2px',
            }
        },
    },

    plugins: [forms],
};
