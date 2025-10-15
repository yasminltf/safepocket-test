import { createI18n } from 'vue-i18n';
import dynamicTranslationService from './Services/DynamicTranslationService.js';

// Convert flat translations to nested structure for i18n
const convertToNested = (translations) => {
    const nested = {};
    Object.keys(translations).forEach(key => {
        const keys = key.split('.');
        let current = nested;
        keys.forEach((k, index) => {
            if (index === keys.length - 1) {
                current[k] = translations[key];
            } else {
                // If current[k] exists and is not an object, convert it to an object
                if (current[k] && typeof current[k] !== 'object') {
                    current[k] = {};
                }
                current[k] = current[k] || {};
                current = current[k];
            }
        });
    });
    return nested;
};

// Create i18n instance with empty messages initially
const i18n = createI18n({
    legacy: false,
    globalInjection: true,
    locale: document.documentElement.lang || 'en',
    fallbackLocale: 'en',
    messages: {
        en: {},
        et: {},
        ru: {},
        lt: {},
        lv: {}
    },
    missing: (locale, key) => {
        // Fallback to key if translation not found
        console.warn(`Translation missing: ${key} for locale: ${locale}`);
        return key;
    }
});

// Initialize the dynamic translation service and update i18n messages
const initializeTranslations = async () => {
    try {
        await dynamicTranslationService.init();
        
        // Update i18n messages with loaded translations
        const currentLocale = dynamicTranslationService.getLocale();
        const translations = dynamicTranslationService.translations[currentLocale] || {};
        
        // Convert and set messages
        const nestedTranslations = convertToNested(translations);
        i18n.global.setLocaleMessage(currentLocale, nestedTranslations);
        
        console.log('Dynamic translations loaded and integrated with i18n');
    } catch (error) {
        console.error('Failed to load dynamic translations:', error);
    }
};

// Listen for locale changes
window.addEventListener('localeChanged', async (event) => {
    const newLocale = event.detail.locale;
    i18n.global.locale.value = newLocale;
    
    // Load translations for the new locale if not already loaded
    if (!dynamicTranslationService.translations[newLocale]) {
        await dynamicTranslationService.loadTranslations(newLocale);
    }
    
    // Update i18n messages for the new locale
    const translations = dynamicTranslationService.translations[newLocale] || {};
    const nestedTranslations = convertToNested(translations);
    i18n.global.setLocaleMessage(newLocale, nestedTranslations);
});

// Initialize translations immediately
initializeTranslations();

export default i18n; 