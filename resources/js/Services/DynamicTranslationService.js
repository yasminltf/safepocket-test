class DynamicTranslationService {
    constructor() {
        this.translations = {};
        this.currentLocale = document.documentElement.lang || 'en';
        this.fallbackLocale = 'en';
        this.isLoaded = false;
        this.loadingPromise = null;
        // Cache-busting version: set once per page load to ensure fresh translations after deployments
        // This version stays constant for all requests in this session
        this.cacheVersion = new Date().getTime();
    }

    /**
     * Initialize the translation service
     */
    async init() {
        if (this.isLoaded) {
            return;
        }

        if (this.loadingPromise) {
            return this.loadingPromise;
        }

        this.loadingPromise = this.loadTranslations(this.currentLocale);
        await this.loadingPromise;
        this.isLoaded = true;
    }

    /**
     * Load translations for a specific locale
     */
    async loadTranslations(locale) {
        try {
            console.log(`Loading translations for locale: ${locale}`);
            // Add cache-busting query parameter to prevent browser caching during deployments
            // Using a per-page-load version ensures all requests in this session use the same version
            const response = await fetch(`/api/translations/${locale}?v=${this.cacheVersion}`);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                this.translations[locale] = data.translations;
                console.log(`Loaded ${Object.keys(data.translations).length} translations for ${locale}`);
                return data.translations;
            } else {
                console.error('Failed to load translations:', data);
                return {};
            }
        } catch (error) {
            console.error('Error loading translations:', error);
            // Return empty object to prevent crashes
            return {};
        }
    }

    /**
     * Set the current locale and reload translations
     */
    async setLocale(locale) {
        if (this.currentLocale === locale && this.isLoaded) {
            return;
        }

        this.currentLocale = locale;
        this.isLoaded = false;
        this.loadingPromise = null;
        
        await this.init();
        
        // Update document lang attribute
        document.documentElement.lang = locale;
        
        // Dispatch event for components to react
        window.dispatchEvent(new CustomEvent('localeChanged', { detail: { locale } }));
    }

    /**
     * Get a translation by key
     */
    t(key, params = {}) {
        if (!this.isLoaded) {
            console.warn('Translations not loaded yet, returning key:', key);
            return key;
        }

        let value = this.getNestedValue(this.translations[this.currentLocale], key);
        
        // Fallback to fallback locale if not found
        if (!value && this.currentLocale !== this.fallbackLocale) {
            value = this.getNestedValue(this.translations[this.fallbackLocale], key);
        }
        
        // Fallback to key if still not found
        if (!value) {
            console.warn(`Translation key not found: ${key}`);
            return key;
        }

        // Replace parameters
        return this.replaceParams(value, params);
    }

    /**
     * Get nested value from object using dot notation
     */
    getNestedValue(obj, path) {
        return path.split('.').reduce((current, key) => {
            return current && current[key] !== undefined ? current[key] : null;
        }, obj);
    }

    /**
     * Replace parameters in translation string
     */
    replaceParams(text, params) {
        return text.replace(/\{(\w+)\}/g, (match, key) => {
            return params[key] !== undefined ? params[key] : match;
        });
    }

    /**
     * Get current locale
     */
    getLocale() {
        return this.currentLocale;
    }

    /**
     * Get available locales
     */
    getAvailableLocales() {
        return ['en', 'et', 'ru'];
    }

    /**
     * Check if translations are loaded
     */
    isTranslationsLoaded() {
        return this.isLoaded;
    }

    /**
     * Clear cache and reload translations
     */
    async refresh() {
        try {
            await fetch(`/api/translations/${this.currentLocale}/cache`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                }
            });
        } catch (error) {
            console.error('Error clearing translation cache:', error);
        }

        this.isLoaded = false;
        this.loadingPromise = null;
        await this.init();
    }
}

// Create singleton instance
const dynamicTranslationService = new DynamicTranslationService();

export default dynamicTranslationService; 