import { ref, reactive } from 'vue';

const toasts = reactive([]);
let toastId = 0;

export default {
    toasts,
    
    show(options) {
        const id = toastId++;
        const toast = {
            id,
            show: true,
            message: options.message || '',
            title: options.title || '',
            type: options.type || 'success',
            duration: options.duration !== undefined ? options.duration : 3000,
            position: options.position || 'top-right',
        };
        
        toasts.push(toast);
        
        if (toast.duration > 0) {
            setTimeout(() => {
                this.hide(id);
            }, toast.duration);
        }
        
        return id;
    },
    
    hide(id) {
        const index = toasts.findIndex(toast => toast.id === id);
        if (index !== -1) {
            toasts.splice(index, 1);
        }
    },
    
    success(message, options = {}) {
        return this.show({
            message,
            type: 'success',
            ...options
        });
    },
    
    error(message, options = {}) {
        return this.show({
            message,
            type: 'error',
            ...options
        });
    },
    
    warning(message, options = {}) {
        return this.show({
            message,
            type: 'warning',
            ...options
        });
    },
    
    info(message, options = {}) {
        return this.show({
            message,
            type: 'info',
            ...options
        });
    },
    
    clear() {
        toasts.splice(0, toasts.length);
    }
}; 