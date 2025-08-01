import { ref } from 'vue';

export function useCsrfToken() {
    const csrfToken = ref(null);

    // Get CSRF token from meta tag
    const getCsrfToken = () => {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (token) {
            csrfToken.value = token;
            return token;
        }
        return null;
    };

    // Refresh CSRF token from server
    const refreshCsrfToken = async () => {
        try {
            const response = await fetch('/csrf-token', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                }
            });

            if (response.ok) {
                const data = await response.json();
                csrfToken.value = data.token;
                
                // Update the meta tag
                const metaTag = document.querySelector('meta[name="csrf-token"]');
                if (metaTag) {
                    metaTag.setAttribute('content', data.token);
                }
                
                return data.token;
            }
        } catch (error) {
            console.error('Failed to refresh CSRF token:', error);
        }
        return null;
    };

    // Get a valid CSRF token (refresh if needed)
    const getValidCsrfToken = async () => {
        let token = getCsrfToken();
        if (!token) {
            token = await refreshCsrfToken();
        }
        return token;
    };

    return {
        csrfToken,
        getCsrfToken,
        refreshCsrfToken,
        getValidCsrfToken
    };
} 