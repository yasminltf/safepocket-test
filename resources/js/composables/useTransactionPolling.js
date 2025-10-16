import { ref, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

export function useTransactionPolling(transactionReferenceCode, onUpdate) {
    const pollingInterval = ref(null);
    const isPolling = ref(false);
    const pollCount = ref(0);
    const maxPolls = ref(30); // Poll for maximum 30 times (5 minutes at 10-second intervals)

    const startPolling = () => {
        if (isPolling.value) return;
        
        isPolling.value = true;
        pollCount.value = 0;
        
        pollingInterval.value = setInterval(async () => {
            try {
                pollCount.value++;
                
                const response = await axios.get(route('api.transactions.show', transactionReferenceCode));
                
                if (response.data && response.data.transaction) {
                    onUpdate(response.data.transaction);
                }
                
                // Stop polling after max attempts
                if (pollCount.value >= maxPolls.value) {
                    stopPolling();
                }
            } catch (error) {
                // Stop polling on error
                stopPolling();
            }
        }, 2000); // Poll every 2 seconds
    };

    const stopPolling = () => {
        if (pollingInterval.value) {
            clearInterval(pollingInterval.value);
            pollingInterval.value = null;
        }
        isPolling.value = false;
        pollCount.value = 0;
    };

    const startTemporaryPolling = (duration = 2000) => {
        startPolling();
        // Stop polling after specified duration (default 2 seconds)
        setTimeout(() => {
            stopPolling();
        }, duration);
    };

    onUnmounted(() => {
        stopPolling();
    });

    return {
        startPolling,
        stopPolling,
        startTemporaryPolling,
        isPolling
    };
} 