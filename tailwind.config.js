import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                // Warna hangat & elegan kustom
                luxury: {
                    cream: '#FDFBF7',   // Background utama hangat
                    clay: '#F4EFE6',    // Background sekunder/card
                    gold: '#C5A880',    // Warna aksen emas/mewah
                    darkgold: '#A38458',// Hover emas
                    navy: '#1E232A',    // Teks utama / Footer
                }
            },
            fontFamily: {
                serif: ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [],
};
