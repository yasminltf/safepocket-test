import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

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
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'ex-white': '#FFFFFF',
                'ex-gray0': '#FAFAFA',
                'ex-gray1': '#F7F7FB',
                'ex-gray2': '#E6E7EA',
                'ex-gray3': '#CCCDCF',
                'ex-gray4': '#949494',
                'ex-gray5': '#717375',
                'ex-black0': '#404143',
                'ex-black1': '#2F2F30',
                'ex-black2': '#272727',
                'ex-black3': '#202020',
                'ex-black4': '#121212',
                'black5': '#000000',
                'ex-success': '#22D15E',
                'ex-error': '#FF395D',
                'ex-warning': '#FFB800',
            },
        },
        darkMode: 'class',
        plugins: [forms],
    },
};
