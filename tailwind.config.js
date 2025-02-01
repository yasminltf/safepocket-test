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
                'dark-ex-white': '#1A1A1A',
                'dark-ex-gray0': '#1A1A1A',
                'dark-ex-gray1': '#121212',
                'dark-ex-gray2': '#272727',
                'dark-ex-gray3': '#2F2F30',
                'dark-ex-gray4': '#404143',
                'dark-ex-gray5': '#717375',
                'dark-ex-black0': '#949494',
                'dark-ex-black1': '#CCCDCF',
                'dark-ex-black2': '#E6E7EA',
                'dark-ex-black3': '#F7F7FB',
                'dark-ex-black4': '#FAFAFA',
                'dark-black5': '#FFFFFF',
                'dark-ex-success': '#22D15E',
                'dark-ex-error': '#FF395D',
                'dark-ex-warning': '#FFB800',
                'ex-info': '#6184FF',
            },
        },
        darkMode: 'class',
        plugins: [forms],
    },
};
