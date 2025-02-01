// src/composables/useDarkMode.js
import { ref } from 'vue';

// Initialize theme based on localStorage or system preference
const initializeTheme = () => {
    const savedTheme = localStorage.getItem('theme');
    console.log('Saved theme:', savedTheme);
    if (savedTheme) {
        return savedTheme === 'dark';
    }
    const systemPreference = window.matchMedia('(prefers-color-scheme: dark)').matches;
    console.log('System preference dark:', systemPreference);
    return systemPreference;
};

// Initialize the dark mode state immediately
const isDark = ref(initializeTheme());
console.log('Initial dark mode state:', isDark.value);

// Apply the initial theme
const applyTheme = (dark) => {
    console.log('Applying theme, dark:', dark);
    const html = document.documentElement;
    
    // Force remove first
    html.classList.remove('dark');
    
    if (dark) {
        html.classList.add('dark');
        html.style.colorScheme = 'dark';
    } else {
        html.style.colorScheme = 'light';
    }
    
    // Double-check the result
    console.log('Dark class present:', html.classList.contains('dark'));
};

// Apply theme immediately
applyTheme(isDark.value);

export function useDarkMode() {
    const toggleDarkMode = () => {
        isDark.value = !isDark.value;
        console.log('Toggling dark mode to:', isDark.value);
        localStorage.setItem('theme', isDark.value ? 'dark' : 'light');
        applyTheme(isDark.value);
    };

    return {
        isDark,
        toggleDarkMode,
    };
}
