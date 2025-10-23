import { computed } from 'vue';
import { useI18n } from 'vue-i18n';

export function useCompletionTime(completionTimestamp) {
    const { locale } = useI18n();

    const formattedCompletionTime = computed(() => {
        if (!completionTimestamp.value) {
            return null;
        }

        try {
            // The backend sends timestamps in UTC format like "2025-01-15 14:30:00"
            // We need to explicitly treat this as UTC and convert to local time
            let utcTimestamp = completionTimestamp.value;
            
            // If the timestamp doesn't have a 'Z' suffix, add it to indicate UTC
            if (!utcTimestamp.endsWith('Z') && !utcTimestamp.includes('+')) {
                // Replace space with 'T' for ISO format and add 'Z' for UTC
                utcTimestamp = utcTimestamp.replace(' ', 'T') + 'Z';
            }
            
            // Parse as UTC and automatically convert to local time
            const date = new Date(utcTimestamp);
            
            // Check if date is valid
            if (isNaN(date.getTime())) {
                console.error('Invalid date:', completionTimestamp.value);
                return null;
            }
            
            // Format time in user's local timezone and locale
            // Use the current i18n locale, falling back to browser's locale
            const userLocale = locale.value || navigator.language || 'en-US';
            
            // Format: "14:30 on Jan 15" (in user's local time and locale)
            const timeStr = date.toLocaleTimeString(userLocale, { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: false 
            });
            
            const dateStr = date.toLocaleDateString(userLocale, { 
                month: 'short', 
                day: 'numeric' 
            });

            return `${timeStr} - ${dateStr}`;
        } catch (error) {
            console.error('Error formatting completion time:', error);
            return null;
        }
    });

    const completionClass = computed(() => {
        return 'text-ex-success dark:text-dark-ex-success';
    });

    return {
        formattedCompletionTime,
        completionClass
    };
}

