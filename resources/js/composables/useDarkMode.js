// src/composables/useDarkMode.js
import { ref } from 'vue';

// Initialize theme based on localStorage or system preference
const initializeTheme = () => {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        return savedTheme === 'dark';
    }
    return window.matchMedia('(prefers-color-scheme: dark)').matches;
};

// Initialize the dark mode state
const isDark = ref(initializeTheme());

// Apply theme changes
const applyTheme = (dark) => {
    const html = document.documentElement;
    
    if (dark) {
        html.classList.add('dark');
        html.style.colorScheme = 'dark';
    } else {
        html.classList.remove('dark');
        html.style.colorScheme = 'light';
    }
};

export function useDarkMode() {
    const toggleDarkMode = () => {
        isDark.value = !isDark.value;
        localStorage.setItem('theme', isDark.value ? 'dark' : 'light');
        applyTheme(isDark.value);
    };

    return {
        isDark,
        toggleDarkMode,
    };
}
