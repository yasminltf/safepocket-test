import { ref } from 'vue';
import { useI18n } from 'vue-i18n';
import ToastService from '@/Services/ToastService';

export function useToast() {
    const { t } = useI18n();
    
    /**
     * Show a toast notification
     * 
     * @param {string} title - The toast title
     * @param {string} message - The toast message
     * @param {string} type - The toast type (success, error, warning, info)
     * @param {Object} options - Additional options for the toast
     * @returns {number} - The toast ID
     */
    const showToast = (title, message, type = 'info', options = {}) => {
        return ToastService.show({
            title,
            message,
            type,
            ...options
        });
    };
    
    /**
     * Show a success toast notification
     * 
     * @param {string} message - The toast message
     * @param {string} title - The toast title (defaults to 'Success')
     * @param {Object} options - Additional options for the toast
     * @returns {number} - The toast ID
     */
    const showSuccess = (message, title = t('toast.success'), options = {}) => {
        return ToastService.success(message, { title, ...options });
    };
    
    /**
     * Show an error toast notification
     * 
     * @param {string} message - The toast message
     * @param {string} title - The toast title (defaults to 'Error')
     * @param {Object} options - Additional options for the toast
     * @returns {number} - The toast ID
     */
    const showError = (message, title = t('toast.error'), options = {}) => {
        return ToastService.error(message, { title, ...options });
    };
    
    /**
     * Show a warning toast notification
     * 
     * @param {string} message - The toast message
     * @param {string} title - The toast title (defaults to 'Warning')
     * @param {Object} options - Additional options for the toast
     * @returns {number} - The toast ID
     */
    const showWarning = (message, title = t('toast.warning'), options = {}) => {
        return ToastService.warning(message, { title, ...options });
    };
    
    /**
     * Show an info toast notification
     * 
     * @param {string} message - The toast message
     * @param {string} title - The toast title (defaults to 'Information')
     * @param {Object} options - Additional options for the toast
     * @returns {number} - The toast ID
     */
    const showInfo = (message, title = t('toast.info'), options = {}) => {
        return ToastService.info(message, { title, ...options });
    };
    
    /**
     * Hide a toast notification
     * 
     * @param {number} id - The toast ID
     */
    const hideToast = (id) => {
        ToastService.hide(id);
    };
    
    /**
     * Clear all toast notifications
     */
    const clearToasts = () => {
        ToastService.clear();
    };
    
    return {
        showToast,
        showSuccess,
        showError,
        showWarning,
        showInfo,
        hideToast,
        clearToasts
    };
} 