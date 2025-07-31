import { ref, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

const pollingInterval = ref(null);
const lastMessageId = ref(null);
const isPolling = ref(false);
const messages = ref([]);
const ticket = ref(null);
const loading = ref(false);
const error = ref(null);

export function useSupportTicketPolling() {
    const startPolling = (ticketId) => {
        if (isPolling.value) return;
        
        isPolling.value = true;
        loading.value = true;
        
        // Initial fetch
        fetchMessages(ticketId);
        
        // Start polling every 3 seconds
        pollingInterval.value = setInterval(async () => {
            await fetchMessages(ticketId);
        }, 3000);
    };

    const stopPolling = () => {
        if (pollingInterval.value) {
            clearInterval(pollingInterval.value);
            pollingInterval.value = null;
        }
        isPolling.value = false;
        loading.value = false;
    };

    const fetchMessages = async (ticketId) => {
        try {
            const response = await axios.get(route('api.support.messages', ticketId));
            
            if (response.data.messages) {
                const newMessages = response.data.messages;
                
                // Always update messages from server to ensure consistency
                if (newMessages.length > 0) {
                    const latestMessage = newMessages[newMessages.length - 1];
                    console.log('Updating support ticket messages from polling:', newMessages.length, 'messages, latest ID:', latestMessage.id);
                    messages.value = newMessages;
                    lastMessageId.value = latestMessage.id;
                } else {
                    console.log('No support ticket messages received from polling');
                    messages.value = [];
                }
                
                // Update ticket data even if no new messages
                ticket.value = response.data.ticket;
            }
            
            error.value = null;
        } catch (err) {
            console.error('Error fetching support ticket messages:', err);
            error.value = err.response?.data?.message || 'Failed to fetch messages';
        } finally {
            loading.value = false;
        }
    };

    const updateLastMessageId = (id) => {
        lastMessageId.value = id;
        console.log('Updated support ticket last message ID to:', id);
    };

    const reset = () => {
        messages.value = [];
        ticket.value = null;
        lastMessageId.value = null;
        error.value = null;
        loading.value = false;
    };

    return {
        messages,
        ticket,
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