import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    // Menghapus atau mengembalikan konfigurasi dark mode ke 'media' (default Tailwind)
    // Jika Anda tidak ingin dark mode sama sekali, Anda bisa menghapus baris ini.
    // darkMode: 'media', // Atau hapus baris ini jika Anda tidak ingin deteksi dark mode otomatis dari sistem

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
        },
    },

    plugins: [forms],
};
