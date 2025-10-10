<template>
    <AppLayout hide-bottom-nav="true">
        <div class="flex flex-col h-screen bg-ex-gray1 dark:bg-dark-ex-gray1">
            <!-- Header -->
             <div class="dark:bg-dark-ex-white bg-ex-black flex items-center justify-between mt-2 px-6 pb-4 pt-4 border-b dark:border-dark-ex-gray2 border-ex-black1">
                <div class="flex items-center">
                    <Link :href="route('support.index')" class="mr-4">
                        <div class="text-gray-400 dark:text-dark-ex-gray5">
                            <Icon name="arrow-left" size="xl" />
                        </div>
                    </Link>
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-ex-gray1 dark:bg-dark-ex-white flex items-center justify-center mr-3 border-2 border-ex-gray2 dark:border-dark-ex-gray2">
                            <Icon name="user" size="xl" />
                        </div>
                        <div>
                            <h2 class="font-bold text-ex-black1 dark:text-dark-ex-black3">{{ headerTitle }}</h2>
                            <p v-if="isExistingTicket" class="text-xs text-ex-gray4 dark:text-dark-ex-gray5">{{ currentTicket.category.name }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sub-Header for existing tickets -->
            <div v-if="isExistingTicket" class="bg-ex-black dark:bg-dark-ex-white px-6 py-2 border-b-2 border-primary">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="edit-square" size="xl" />
                        </div>
                        <span class="font-semibold text-ex-black1 dark:text-dark-ex-black3">{{ currentTicket.title }}</span>
                    </div>
                    <span class="font-semibold text-ex-gray4 dark:text-dark-ex-gray5">{{ currentTicket.priority.name }}</span>
                </div>
            </div>

            <!-- Content -->
            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <!-- New Ticket Prompt / Conversation -->
                <div v-if="!isExistingTicket" class="flex justify-center">
                     <div class="bg-ex-info dark:bg-dark-ex-info border border-dashed border-ex-gray2 dark:border-dark-ex-gray2 rounded-lg p-4 text-center text-sm max-w-sm">
                        <p class="text-ex-white dark:text-dark-ex-white">{{ $t('support.new_ticket_prompt') }}</p>
                    </div>
                </div>
                <div v-else class="space-y-6">
                    <!-- Loading indicator -->
                    <div v-if="pollingLoading && currentMessages.length === 0" class="flex justify-center">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="loading" size="xl" class="animate-spin" />
                        </div>
                    </div>
                    
                    <div v-for="message in currentMessages" :key="message.id" :class="['flex flex-col', message.is_mine ? 'items-end' : 'items-start']">
                         <div class="flex items-center gap-2 mb-2" :class="{'flex-row-reverse': message.is_mine}">
                             <img 
                                v-if="message.is_mine"
                                :src="message.user.avatar || '/images/profile/default.png'" 
                                class="w-8 h-8 rounded-full" 
                                :alt="message.user.name"
                            />
                             <img 
                                v-else
                                src="/images/logo.svg" 
                                class="w-8 h-8 rounded-full bg-white p-1" 
                                alt="Safepocket Agent"
                            />
                             <span class="text-sm text-ex-black1 dark:text-dark-ex-black3">
                                {{ message.is_mine ? message.user.name : 'Safepocket Agent' }}
                            </span>
                         </div>
                        <div :class="['max-w-[70%] rounded-2xl p-4 flex flex-col', message.is_mine ? 'bg-ex-gray2 dark:bg-dark-ex-gray2 rounded-tr-none' : 'bg-ex-success dark:bg-dark-ex-success rounded-tl-none']">
                            <div :class="message.is_mine ? 'text-ex-black1 dark:text-dark-ex-black3' : 'text-ex-black1 dark:text-dark-ex-black3'">{{ message.content }}</div>
                            <div class="text-xs text-right mt-1" :class="[message.is_mine ? 'text-ex-black1 dark:text-dark-ex-black3' : 'text-ex-black1 dark:text-dark-ex-black3']">
                                {{ formattedTime(message.created_at) }}
                            </div>
                        </div>
                    </div>
                     <!-- System Message - Only show if no admin has replied -->
                    <div v-if="!hasAdminReplied" class="flex justify-center">
                        <div class="bg-ex-gray2 dark:bg-dark-ex-gray2 border border-dashed border-dark-600 rounded-lg p-4 text-center text-sm max-w-sm">
                            <div class="font-bold text-ex-warning mb-2">{{ $t('support.waiting_for_supporter_title') }}</div>
                            <p class="text-ex-gray5 dark:text-dark-ex-gray5">{{ $t('support.waiting_for_supporter_message') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-ex-black dark:bg-dark-ex-white mt-auto p-4 border-t dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                     <TextInput
                        v-model="messageInput"
                        type="text"
                        class="flex-1"
                        label="Message"
                        icon="attachment"
                        :placeholder="isExistingTicket ? $t('chat.messagePlaceholder') : $t('support.form.message')"
                        @keyup.enter="handleSend"
                    />
                    <button @click="handleSend" class="text-ex-black1 dark:text-dark-ex-black1 rotate-45">
                        <Icon name="Send" size="xl" />
                    </button>
                </div>
            </div>
        </div>

        <CreateTicketWithFirstMessageModal
            :show="showCreateTicketModal"
            :categories="categories"
            :priorities="priorities"
            :message="messageInput"
            :chatData="chatData"
            @close="showCreateTicketModal = false"
        />
    </AppLayout>
</template>

<script setup>
import { computed, ref, onMounted, onUnmounted, watch } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import CreateTicketWithFirstMessageModal from '@/Components/Modals/CreateTicketWithFirstMessageModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import { useI18n } from 'vue-i18n';
import { useSupportTicketPolling } from '@/composables/useSupportTicketPolling';

const { t } = useI18n();

const props = defineProps({
    ticket: Object,
    categories: Array,
    priorities: Array,
    chatData: Object,
});

const showCreateTicketModal = ref(false);

const isExistingTicket = computed(() => !!props.ticket);
const headerTitle = computed(() => {
    if (props.ticket?.title) {
        return props.ticket.title;
    }
    if (isExistingTicket.value) {
        return t('support.waiting_for_supporter_title');
    } else {
        return t('support.create_new_ticket');
    }
});

const replyForm = useForm({
    content: '',
});

const messageInput = ref('');

// Polling setup
const {
    messages: polledMessages,
    ticket: polledTicket,
    loading: pollingLoading,
    error: pollingError,
    isPolling,
    startPolling,
    stopPolling,
    fetchMessages,
    updateLastMessageId,
    reset
} = useSupportTicketPolling();

// Use polled data if available, otherwise use props
const currentTicket = computed(() => polledTicket.value || props.ticket);
const currentMessages = computed(() => {
    if (isExistingTicket.value && polledMessages.value.length > 0) {
        return polledMessages.value;
    }
    return props.ticket?.messages || [];
});

// Check if admin has replied (any message not from the current user)
const hasAdminReplied = computed(() => {
    if (!currentMessages.value || currentMessages.value.length === 0) {
        return false;
    }
    
    // Check if there's any message that's not from the current user
    return currentMessages.value.some(message => !message.is_mine);
});

// Start polling when component mounts and ticket exists
onMounted(() => {
    if (isExistingTicket.value && props.ticket?.id) {
        console.log('Starting support ticket polling for ticket:', props.ticket.id);
        startPolling(props.ticket.id);
    }
});

// Stop polling when component unmounts
onUnmounted(() => {
    if (isPolling.value) {
        console.log('Stopping support ticket polling');
        stopPolling();
    }
});

// Watch for ticket changes
watch(() => props.ticket?.id, (newTicketId) => {
    if (newTicketId) {
        console.log('Ticket changed, starting polling for:', newTicketId);
        stopPolling();
        startPolling(newTicketId);
    } else {
        console.log('No ticket, stopping polling');
        stopPolling();
    }
});

const submitReply = () => {
    replyForm.content = messageInput.value;
    replyForm.post(route('support.reply', { ticket: currentTicket.value.id }), {
        onSuccess: () => {
            replyForm.reset('content');
            messageInput.value = '';
            // Refresh messages after sending
            if (isExistingTicket.value) {
                fetchMessages(currentTicket.value.id);
            }
        },
        preserveScroll: true,
    });
};

const handleSend = () => {
    if (isExistingTicket.value) {
        submitReply();
    } else {
        if (messageInput.value.trim() !== '') {
            showCreateTicketModal.value = true;
        }
    }
};

const formattedTime = (datetime) => {
    const date = new Date(datetime);
    const now = new Date();
    const isToday = date.toDateString() === now.toDateString();
    const isYesterday = new Date(now.getTime() - 24 * 60 * 60 * 1000).toDateString() === date.toDateString();
    
    if (isToday) {
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false });
    } else if (isYesterday) {
        return `Yesterday ${date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false })}`;
    } else {
        return date.toLocaleDateString([], { 
            month: 'short', 
            day: 'numeric',
            hour: '2-digit', 
            minute: '2-digit', 
            hour12: false 
        });
    }
};
</script>
