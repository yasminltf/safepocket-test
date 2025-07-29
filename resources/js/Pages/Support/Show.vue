<template>
    <AppLayout hide-bottom-nav="true">
        <div class="flex flex-col h-screen bg-ex-gray1 dark:bg-dark-ex-gray1">
            <!-- Header -->
             <div class="dark:bg-dark-ex-white bg-ex-black flex items-center justify-between mt-12 px-6 pb-4 pt-4 border-b dark:border-dark-ex-gray2 border-ex-black1">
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
                            <p v-if="isExistingTicket" class="text-xs text-ex-gray4 dark:text-dark-ex-gray5">{{ ticket.category.name }}</p>
                        </div>
                    </div>
                </div>
                <div class="text-ex-black1 dark:text-dark-ex-black1">
                    <Icon name="more-square" size="xl" />
                </div>
            </div>

            <!-- Sub-Header for existing tickets -->
            <div v-if="isExistingTicket" class="bg-ex-black dark:bg-dark-ex-white px-6 py-2 border-b-2 border-primary">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="edit-square" size="xl" />
                        </div>
                        <span class="font-semibold text-ex-black1 dark:text-dark-ex-black3">{{ ticket.title }}</span>
                    </div>
                    <span class="font-semibold text-ex-gray4 dark:text-dark-ex-gray5">{{ ticket.priority.name }}</span>
                </div>
            </div>

            <!-- Content -->
            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <!-- New Ticket Prompt / Conversation -->
                <div v-if="!isExistingTicket" class="flex justify-center">
                     <div class="bg-ex-black1 border border-dashed border-dark-600 rounded-lg p-4 text-center text-sm max-w-sm">
                        <p class="text-gray-400">{{ $t('support.new_ticket_prompt') }}</p>
                    </div>
                </div>
                <div v-else class="space-y-6">
                    <div v-for="message in ticket.messages" :key="message.id" :class="['flex flex-col', message.is_mine ? 'items-end' : 'items-start']">
                         <div class="flex items-center gap-2 mb-2" :class="{'flex-row-reverse': message.is_mine}">
                             <img :src="message.user.avatar || '/images/profile/default.png'" class="w-8 h-8 rounded-full" :alt="message.user.name"/>
                             <span class="text-sm text-ex-black1 dark:text-dark-ex-black3">{{ message.user.name }}</span>
                         </div>
                        <div :class="['max-w-[70%] rounded-2xl p-4 flex flex-col', message.is_mine ? 'bg-primary rounded-br-none' : 'bg-ex-black1 dark:bg-dark-ex-white rounded-bl-none']">
                            <div :class="message.is_mine ? 'text-ex-white' : 'text-ex-white dark:text-dark-ex-black3'">{{ message.content }}</div>
                            <div class="text-xs text-right mt-1" :class="[message.is_mine ? 'text-gray-200' : 'text-gray-400']">
                                {{ formattedTime(message.created_at) }}
                            </div>
                        </div>
                    </div>
                     <!-- System Message -->
                    <div class="flex justify-center">
                        <div class="bg-ex-black1 border border-dashed border-dark-600 rounded-lg p-4 text-center text-sm max-w-sm">
                            <div class="font-bold text-ex-warning mb-2">{{ $t('support.waiting_for_supporter_title') }}</div>
                            <p class="text-gray-400">{{ $t('support.waiting_for_supporter_message') }}</p>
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
import { computed, ref, onMounted } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import CreateTicketWithFirstMessageModal from '@/Components/Modals/CreateTicketWithFirstMessageModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    ticket: Object,
    categories: Array,
    priorities: Array,
    chatData: Object,
});

const showCreateTicketModal = ref(false);

const isExistingTicket = computed(() => !!props.ticket);
const headerTitle = computed(() => isExistingTicket.value ? t('support.waiting_for_supporter_title') : t('support.create_new_ticket'));

const replyForm = useForm({
    content: '',
});

const messageInput = ref('');

// Pre-populate message if coming from chat
onMounted(() => {
    // Removed auto-filling of message - users should write their own message
});

const submitReply = () => {
    replyForm.content = messageInput.value;
    replyForm.post(route('support.reply', { ticket: props.ticket.id }), {
        onSuccess: () => {
            replyForm.reset('content');
            messageInput.value = '';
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
