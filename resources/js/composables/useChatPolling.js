import { ref, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

const pollingInterval = ref(null);
const lastMessageId = ref(null);
const isPolling = ref(false);
const messages = ref([]);
const transaction = ref(null);
const loading = ref(false);
const error = ref(null);

export function useChatPolling() {
    const startPolling = (transactionId) => {
        if (isPolling.value) return;
        
        isPolling.value = true;
        loading.value = true;
        
        // Initial fetch
        fetchMessages(transactionId);
        
        // Start polling every 2 seconds
        pollingInterval.value = setInterval(async () => {
            await fetchMessages(transactionId);
        }, 2000);
    };

    const stopPolling = () => {
        if (pollingInterval.value) {
            clearInterval(pollingInterval.value);
            pollingInterval.value = null;
        }
        isPolling.value = false;
        loading.value = false;
    };

    const fetchMessages = async (transactionId) => {
        try {
            const response = await axios.get(route('api.chat.messages', transactionId));
            
            if (response.data.messages) {
                const newMessages = response.data.messages;
                
                // Always update messages from server to ensure consistency
                if (newMessages.length > 0) {
                    const latestMessage = newMessages[newMessages.length - 1];
                    console.log('Updating messages from polling:', newMessages.length, 'messages, latest ID:', latestMessage.id);
                    messages.value = newMessages;
                    lastMessageId.value = latestMessage.id;
                } else {
                    console.log('No messages received from polling');
                    messages.value = [];
                }
                
                // Update transaction data even if no new messages
                transaction.value = response.data.transaction;
            }
            
            error.value = null;
        } catch (err) {
            console.error('Error fetching chat messages:', err);
            error.value = err.response?.data?.message || 'Failed to fetch messages';
        } finally {
            loading.value = false;
        }
    };

    const updateLastMessageId = (id) => {
        lastMessageId.value = id;
        console.log('Updated last message ID to:', id);
    };

    const reset = () => {
        messages.value = [];
        transaction.value = null;
        lastMessageId.value = null;
        error.value = null;
        loading.value = false;
    };

    return {
        messages,
        transaction,
        loading,
        error,
        isPolling,
        startPolling,
        stopPolling,
        fetchMessages,
        updateLastMessageId,
        reset
    };
} 