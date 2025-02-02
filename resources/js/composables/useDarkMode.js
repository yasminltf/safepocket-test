// src/composables/useDarkMode.js
import { ref } from 'vue';

// Initialize theme based on localStorage or system preference
const initializeTheme = () => {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        return savedTheme === 'dark';
    }
    const systemPreference = window.matchMedia('(prefers-color-scheme: dark)').matches;
    return systemPreference;
};

// Initialize the dark mode state immediately
const isDark = ref(initializeTheme());

// Apply the initial theme
const applyTheme = (dark) => {
    const html = document.documentElement;
    
    // Force remove first
    html.classList.remove('dark');
    
    if (dark) {
        html.classList.add('dark');
        html.style.colorScheme = 'dark';
    } else {
        html.style.colorScheme = 'light';
    }
};

// Apply theme immediately
applyTheme(isDark.value);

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
