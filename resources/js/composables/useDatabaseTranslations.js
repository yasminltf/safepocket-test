import { ref } from 'vue';

/**
 * Composable to load translations from the database API
 * Converts flat translation keys to nested structure matching static language files
 */
export function useDatabaseTranslations() {
    const translations = ref({});
    const isLoading = ref(false);
    const error = ref(null);

    /**
     * Convert flat translation object to nested structure
     * Example: { 'auth.login': 'Login' } -> { auth: { login: 'Login' } }
     */
    const convertToNested = (flatTranslations) => {
        const nested = {};
        
        for (const [key, value] of Object.entries(flatTranslations)) {
            const keys = key.split('.');
            let current = nested;
            
            for (let i = 0; i < keys.length; i++) {
                const k = keys[i];
                
                // If this is the last key, set the value
                if (i === keys.length - 1) {
                    current[k] = value;
                } else {
                    // Otherwise, create nested object if it doesn't exist
                    if (!current[k] || typeof current[k] !== 'object') {
                        current[k] = {};
                    }
                    current = current[k];
                }
            }
        }
        
        return nested;
    };

    /**
     * Load translations for a specific locale from the database
     */
    const loadTranslations = async (locale) => {
        isLoading.value = true;
        error.value = null;

        try {
            // Add cache-busting query parameter
            const cacheVersion = new Date().getTime();
            const response = await fetch(`/api/translations/${locale}?v=${cacheVersion}`);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success && data.translations) {
                // Convert flat translations to nested structure
                translations.value = convertToNested(data.translations);
                return translations.value;
            } else {
                throw new Error('Failed to load translations');
            }
        } catch (err) {
            console.error('Error loading translations from database:', err);
            error.value = err;
            // Return empty object to prevent crashes
            return {};
        } finally {
            isLoading.value = false;
        }
    };

    return {
        translations,
        isLoading,
        error,
        loadTranslations
    };
}

