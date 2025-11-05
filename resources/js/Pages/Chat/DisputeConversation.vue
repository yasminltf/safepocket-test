<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { ref, watch, computed, nextTick, onMounted, onUnmounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import TextInput from '@/Components/TextInput.vue';
import SystemMessage from '@/Components/Chat/SystemMessage.vue';
import FileUploadModal from '@/Components/Modals/FileUploadModal.vue';
import { useI18n } from 'vue-i18n';
import axios from 'axios';
import { useToast } from '@/composables/useToast.js';

const { showError, showSuccess } = useToast();
const { t } = useI18n();

const props = defineProps({
    chat: {
        type: Object,
        required: true
    },
    messages: {
        type: Array,
        default: () => []
    },
    transaction: {
        type: Object,
        required: true
    },
    dispute: {
        type: Object,
        required: true
    },
    isAdmin: {
        type: Boolean,
        default: false
    },
    canCancelDispute: {
        type: Boolean,
        default: false
    }
});

const newMessage = ref('');
const messagesContainer = ref(null);
const localMessages = ref([...props.messages]);

const modalState = ref({
    fileUpload: false,
    cancelDispute: false,
    imagePreview: false
});

// Image preview state
const imagePreviewData = ref({
    src: '',
    alt: '',
    fileName: '',
    filePath: ''
});

// Function to format message time based on user's system clock
const formatMessageTime = (timestamp, fallbackTime) => {
    if (!timestamp && !fallbackTime) return '--:--';
    
    try {
        let date;
        
        if (timestamp && typeof timestamp === 'string') {
            date = new Date(timestamp);
        } else if (timestamp instanceof Date) {
            date = timestamp;
        } else if (fallbackTime && typeof fallbackTime === 'string') {
            if (/^\d{1,2}:\d{2}$/.test(fallbackTime)) {
                const [hours, minutes] = fallbackTime.split(':');
                date = new Date();
                date.setHours(parseInt(hours), parseInt(minutes), 0, 0);
            } else {
                date = new Date(fallbackTime);
            }
        } else {
            return '--:--';
        }
        
        if (isNaN(date.getTime())) {
            return '--:--';
        }
        
        const now = new Date();
        const isToday = date.toDateString() === now.toDateString();
        const isYesterday = new Date(now.getTime() - 24 * 60 * 60 * 1000).toDateString() === date.toDateString();
        
        if (isToday) {
            return date.toLocaleTimeString([], { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: false 
            });
        } else if (isYesterday) {
            return `Yesterday ${date.toLocaleTimeString([], { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: false 
            })}`;
        } else {
            return date.toLocaleDateString([], { 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit', 
                minute: '2-digit', 
                hour12: false 
            });
        }
    } catch (error) {
        console.error('Error formatting message time:', error, 'timestamp:', timestamp, 'fallback:', fallbackTime);
        return fallbackTime || '--:--';
    }
};

// Scroll to bottom of messages container
const scrollToBottom = () => {
    nextTick(() => {
        if (messagesContainer.value) {
            messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
        }
    });
};

// Auto-scroll to bottom when component mounts
onMounted(() => {
    scrollToBottom();
    // Start polling for new messages every 3 seconds
    startPolling();
});

onUnmounted(() => {
    stopPolling();
});

// Watch for new messages and scroll to bottom
watch(() => localMessages.value.length, () => {
    scrollToBottom();
}, { flush: 'post' });

// Message polling
let pollingInterval = null;

const startPolling = () => {
    pollingInterval = setInterval(async () => {
        try {
            const response = await axios.get(route('dispute.messages', props.transaction.id));
            if (response.data.success) {
                localMessages.value = response.data.messages;
            }
        } catch (error) {
            console.error('Error polling messages:', error);
        }
    }, 3000);
};

const stopPolling = () => {
    if (pollingInterval) {
        clearInterval(pollingInterval);
        pollingInterval = null;
    }
};

const sendMessage = async () => {
    if (!newMessage.value.trim()) return;
    
    const messageContent = newMessage.value.trim();
    newMessage.value = '';
    
    try {
        const response = await axios.post(route('dispute.send', props.transaction.id), {
            content: messageContent
        });

        if (response.data.success) {
            // Add message to local state immediately for better UX
            localMessages.value.push({
                id: response.data.message.id,
                content: messageContent,
                type: 'message',
                sender_id: response.data.message.sender_id,
                is_mine: true,
                is_admin_message: props.isAdmin,
                created_at: new Date().toISOString(),
                time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false }),
                metadata: null,
            });
            scrollToBottom();
        } else {
            newMessage.value = messageContent;
            showError(response.data.message || t('chat.errors.sendFailed'));
        }
    } catch (error) {
        console.error('Error sending message:', error);
        newMessage.value = messageContent;
        showError(error.response?.data?.message || t('chat.errors.sendFailed'));
    }
};

// Cancel dispute
const cancelDispute = async () => {
    try {
        const response = await axios.post(route('dispute.cancel', props.transaction.id));
        
        if (response.data.success) {
            showSuccess(t('dispute.cancelSuccess'));
            modalState.value.cancelDispute = false;
            // Redirect back to normal chat
            router.visit(route('chat.show', props.transaction.id));
        } else {
            showError(response.data.message || t('dispute.cancelError'));
        }
    } catch (error) {
        console.error('Error cancelling dispute:', error);
        showError(error.response?.data?.message || t('dispute.cancelError'));
    }
};

// Get status class for dispute status
const getDisputeStatusClass = (status) => {
    switch (status) {
        case 'open':
            return 'text-ex-warning dark:text-dark-ex-warning';
        case 'in_progress':
            return 'text-ex-info dark:text-dark-ex-info';
        case 'resolved':
            return 'text-ex-success dark:text-dark-ex-success';
        case 'cancelled':
            return 'text-ex-gray4 dark:text-dark-ex-gray4';
        default:
            return 'text-ex-gray4 dark:text-dark-ex-gray4';
    }
};

// Handle file upload and send
const handleFileSend = async (files) => {
    if (!files || files.length === 0) return;
    
    try {
        const formData = new FormData();
        
        files.forEach((file, index) => {
            formData.append('files[]', file);
        });
        
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        const response = await fetch(route('dispute.send.files', props.transaction.id), {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) {
            throw new Error('Failed to send files');
        }
        
        const data = await response.json();
        
        if (data.success) {
            showSuccess(t('chat.fileUpload.filesSentSuccessfully', { count: files.length }));
            modalState.value.fileUpload = false;
            
            // Add message to local state immediately for better UX
            if (data.message) {
                const newMessage = {
                    id: data.message.id,
                    content: data.message.content,
                    type: data.message.type,
                    sender_id: data.message.sender_id,
                    is_mine: true,
                    is_admin_message: props.isAdmin,
                    created_at: new Date().toISOString(),
                    time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false }),
                    metadata: data.message.metadata,
                };
                
                // Include files array if available (for file messages)
                if (data.message.files && Array.isArray(data.message.files)) {
                    newMessage.files = data.message.files;
                } else if (data.message.metadata && data.message.type === 'files') {
                    // Parse metadata if files array not provided
                    try {
                        const parsedFiles = typeof data.message.metadata === 'string' 
                            ? JSON.parse(data.message.metadata) 
                            : data.message.metadata;
                        if (Array.isArray(parsedFiles)) {
                            newMessage.files = parsedFiles;
                        }
                    } catch (e) {
                        console.error('Error parsing file metadata:', e);
                    }
                }
                
                localMessages.value.push(newMessage);
            }
            
            scrollToBottom();
        } else {
            showError(data.message || t('toast.genericError'));
        }
    } catch (error) {
        console.error('Error sending files:', error);
        showError(t('chat.errors.sendFailed'));
    }
};

// Helper functions for file handling
const getMessageFiles = (message) => {
    if (message.type !== 'files') return [];
    
    if (message.files && Array.isArray(message.files)) {
        return message.files;
    }
    
    if (message.metadata) {
        try {
            return typeof message.metadata === 'string' ? JSON.parse(message.metadata) : message.metadata;
        } catch (e) {
            console.error('Error parsing message metadata:', e);
            return [];
        }
    }
    
    return [];
};

const getFileIcon = (mimeType) => {
    if (mimeType.startsWith('image/')) {
        return 'Image';
    } else if (mimeType === 'application/pdf') {
        return 'pdf';
    }
    return 'document';
};

const isImage = (mimeType) => {
    return mimeType.startsWith('image/');
};

const formatFileSize = (bytes) => {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

const previewChatFile = (file) => {
    console.log('Preview file:', file);
    if (isImage(file.mime_type)) {
        const fileUrl = route('chat.files.get', encodeURIComponent(file.path));
        console.log('File URL:', fileUrl);
        imagePreviewData.value = {
            src: fileUrl,
            alt: file.name,
            fileName: file.name,
            filePath: file.path
        };
        modalState.value.imagePreview = true;
        
        document.addEventListener('keydown', handleImagePreviewKeydown);
    }
};

const closeImagePreview = () => {
    modalState.value.imagePreview = false;
    imagePreviewData.value = {
        src: '',
        alt: '',
        fileName: '',
        filePath: ''
    };
    
    document.removeEventListener('keydown', handleImagePreviewKeydown);
};

const handleImagePreviewKeydown = (event) => {
    if (event.key === 'Escape') {
        closeImagePreview();
    }
};

const downloadChatFile = (file) => {
    const fileUrl = route('chat.files.get', encodeURIComponent(file.path));
    const link = document.createElement('a');
    link.href = fileUrl;
    link.download = file.name;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
};

// Group messages by date
const groupedMessages = computed(() => {
    const groups = {};
    const sortedMessages = [...localMessages.value].sort((a, b) => {
        const dateA = new Date(a.created_at || a.time || 0);
        const dateB = new Date(b.created_at || b.time || 0);
        return dateA.getTime() - dateB.getTime();
    });

    sortedMessages.forEach(message => {
        const messageDate = message.created_at 
            ? new Date(message.created_at)
            : (message.time ? new Date(message.time) : new Date());
        
        const dateKey = messageDate.toISOString().split('T')[0]; // YYYY-MM-DD
        
        if (!groups[dateKey]) {
            groups[dateKey] = [];
        }
        groups[dateKey].push(message);
    });

    return groups;
});

// Format date for display
const formatDateHeader = (dateString) => {
    const date = new Date(dateString);
    const today = new Date();
    const yesterday = new Date(today);
    yesterday.setDate(yesterday.getDate() - 1);
    
    const dateStr = date.toDateString();
    const todayStr = today.toDateString();
    const yesterdayStr = yesterday.toDateString();
    
    if (dateStr === todayStr) {
        return t('common.today');
    } else if (dateStr === yesterdayStr) {
        return t('common.yesterday');
    } else {
        return date.toLocaleDateString([], {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }
};

// Get sorted date keys (oldest first, newest last)
const sortedDateKeys = computed(() => {
    return Object.keys(groupedMessages.value).sort((a, b) => {
        return new Date(a).getTime() - new Date(b).getTime();
    });
});

// Get system message title from metadata or fallback to default
const getSystemMessageTitle = (message) => {
    // Check if message exists and has metadata
    if (message && message.metadata) {
        try {
            const metadata = typeof message.metadata === 'string' ? JSON.parse(message.metadata) : message.metadata;
            if (metadata.title) {
                return metadata.title;
            }
        } catch (e) {
            console.error('Error parsing message metadata:', e);
        }
    }
    
    // Fallback: try to determine title from message content
    if (message && message.content) {
        if (message.content.includes('Dispute opened:')) {
            return t('dispute.disputeOpened');
        } else if (message.content.includes('Dispute cancelled by')) {
            return t('dispute.disputeCancelled');
        } else if (message.content.includes('Admin') && message.content.includes('joined the dispute')) {
            return t('dispute.adminJoined');
        }
    }
    
    return t('dispute.systemMessage');
};
</script>

<template>
    <AppLayout hide-bottom-nav="true">
        <div class="relative">
            <!-- Wrapper for entire content -->
            <div class="flex flex-col h-screen bg-ex-black dark:bg-dark-ex-white">
                <!-- Header -->
                <div class="dark:bg-dark-ex-white bg-ex-black flex items-center justify-between mt-12 px-6 pb-4 pt-4 border-b dark:border-dark-ex-gray2 border-ex-black1">
                    <div class="flex items-center">
                        <Link :href="route('chat.index')" class="mr-4">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon name="arrow-left" size="xl" />
                            </div>
                        </Link>
                        <div class="flex items-center">
                            <img :src="chat.avatar" class="w-10 h-10 rounded-full mr-3" :alt="chat.name" />
                            <div>
                                <h2 class="text-ex-black1 dark:text-dark-ex-black3 font-bold">{{ chat.name }}</h2>
                                <div class="flex items-center gap-1 text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                                    <span>{{ $t('chat.' + chat.role.toLowerCase()) }}</span>
                                    <span>|</span>
                                    <span>{{ chat.phone }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Dispute Status Badge -->
                    <div class="flex items-center gap-3">
                        <div class="px-3 py-1 rounded-full bg-ex-error dark:bg-ex-error text-white text-sm font-medium">
                            <div class="flex items-center gap-2">
                                <Icon name="warning-2" size="sm"/>
                                <span>{{ $t('dispute.active') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dispute Info -->
                <div class="bg-ex-error dark:bg-ex-error px-6 py-3">
                    <div class="flex items-center justify-between text-white">
                        <div class="flex items-center gap-3">
                            <div class="text-white">
                                <Icon name="warning-2" size="lg" />
                            </div>
                            <div>
                                <div class="font-semibold">{{ $t('dispute.disputeOpened') }}</div>
                                <div class="text-sm opacity-90">{{ $t('dispute.by') }}: {{ dispute.initiated_by }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm opacity-90" :class="getDisputeStatusClass(dispute.status)">
                                {{ $t('dispute.status.' + dispute.status) }}
                            </span>
                            <button
                                v-if="canCancelDispute"
                                @click="modalState.cancelDispute = true"
                                class="px-3 py-1 bg-white bg-opacity-20 hover:bg-opacity-30 rounded text-white text-sm transition-colors"
                            >
                                {{ $t('dispute.cancel') }}
                            </button>
                        </div>
                    </div>
                    
                    <!-- Dispute Reason -->
                    <div class="mt-2 p-3 bg-black bg-opacity-20 rounded text-white text-sm">
                        <strong>{{ $t('dispute.reason') }}:</strong> {{ dispute.reason }}
                    </div>

                    <!-- Admin Info -->
                    <div v-if="dispute.assigned_admin" class="mt-2 flex items-center gap-2 text-white text-sm">
                        <Icon name="Shield-Done" size="sm"/>
                        <span>{{ $t('dispute.assignedTo') }}: {{ dispute.assigned_admin.name }}</span>
                    </div>
                    
                    <!-- Admin Notice -->
                    <div v-if="isAdmin" class="mt-2 p-2 bg-ex-warning dark:bg-ex-warning text-ex-black rounded text-sm font-medium">
                        <div class="flex items-center gap-2">
                            <Icon name="Shield-Done" size="sm"/>
                            <span>{{ $t('dispute.adminModeActive') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="bg-ex-black dark:bg-dark-ex-white px-6 py-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 cursor-pointer" @click="router.visit(route('transaction.show', transaction.reference_code))">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon name="package-box-01" size="xl" />
                            </div>
                            <div>
                                <div class="text-ex-black1 dark:text-dark-ex-black3 font-semibold hover:text-ex-success dark:hover:text-dark-ex-success transition-colors">{{ chat.product }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 font-semibold">{{ $t('currency.euro') }}{{ chat.price }}</div>
                        </div>
                    </div>
                </div>

                <!-- Chat Messages Area -->
                <div ref="messagesContainer" class="flex-1 overflow-y-auto px-6 py-4 bg-ex-gray1 dark:bg-dark-ex-gray1">
                    <template v-for="dateKey in sortedDateKeys" :key="dateKey">
                        <!-- Date Header -->
                        <div class="flex items-center justify-center my-6">
                            <div class="px-4 py-2 bg-ex-gray2 dark:bg-dark-ex-gray2 rounded-full">
                                <span class="text-sm font-medium text-ex-gray4 dark:text-dark-ex-gray4">
                                    {{ formatDateHeader(dateKey) }}
                                </span>
                            </div>
                        </div>

                        <!-- Messages for this date -->
                        <template v-for="message in groupedMessages[dateKey]" :key="message.id || `${message.type}-${message.created_at}`">
                            <!-- System Message -->
                            <SystemMessage
                                v-if="message.type === 'system'"
                                :title="getSystemMessageTitle(message)"
                                :message="message.content"
                                :metadata="message.metadata"
                                :user-locale="$page.props.auth.user.locale || 'en'"
                            />

                            <!-- Regular Message -->
                            <div v-else class="mb-8">
                            <div :class="[
                                'flex flex-col',
                                message.is_mine ? 'items-end' : 'items-start'
                            ]">
                                <!-- User Avatar and Name -->
                                <div class="flex items-center gap-2 mb-2">
                                    <template v-if="!message.is_mine">
                                        <img
                                            v-if="message.is_admin_message"
                                            src="/images/logo.svg"
                                            class="w-8 h-8 rounded-full bg-white p-1"
                                            alt="Safepocket Agent"
                                        />
                                        <img
                                            v-else
                                            :src="chat.avatar"
                                            class="w-8 h-8 rounded-full"
                                            :alt="chat.name"
                                        />
                                        <span class="text-sm font-medium" :class="[
                                            message.is_admin_message 
                                                ? 'text-ex-warning dark:text-dark-ex-warning' 
                                                : 'text-ex-black1 dark:text-dark-ex-black3'
                                        ]">
                                            {{ message.is_admin_message ? 'Safepocket Agent' : chat.name }}
                                        </span>
                                        <Icon v-if="message.is_admin_message" name="Shield-Done" size="sm" class="text-ex-warning dark:text-dark-ex-warning"/>
                                    </template>
                                    <template v-else>
                                        <Icon v-if="isAdmin" name="Shield-Done" size="sm" class="text-ex-warning dark:text-dark-ex-warning"/>
                                        <span class="text-sm font-medium" :class="[
                                            isAdmin 
                                                ? 'text-ex-warning dark:text-dark-ex-warning' 
                                                : 'text-ex-black1 dark:text-dark-ex-black3'
                                        ]">
                                            {{ isAdmin ? 'Safepocket agent (' + $page.props.auth.user.name + ')' : $page.props.auth.user.name }}
                                        </span>
                                        <img
                                            v-if="isAdmin"
                                            src="/images/logo.svg"
                                            class="w-8 h-8 rounded-full bg-white p-1"
                                            :alt="$page.props.auth.user.name"
                                        />
                                        <img
                                            v-else
                                            :src="$page.props.auth.user.avatar"
                                            class="w-8 h-8 rounded-full"
                                            :alt="$page.props.auth.user.name"
                                        />
                                    </template>
                                </div>

                                <!-- Message Bubble -->
                                <div :class="[
                                    'max-w-[70%] rounded-2xl p-4',
                                    message.is_mine
                                        ? (isAdmin ? 'bg-ex-warning' : 'bg-ex-success')
                                        : (message.is_admin_message ? 'bg-ex-warning dark:bg-ex-warning' : 'bg-ex-black1 dark:bg-dark-ex-white')
                                ]">
                                    <!-- Text Message -->
                                    <div v-if="message.type === 'message'" class="flex flex-row items-center gap-2">
                                        <div :class="[
                                            message.is_mine 
                                                ? 'text-ex-black3 dark:text-dark-ex-black3' 
                                                : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-gray1 dark:text-dark-ex-black3')
                                        ]">
                                            {{ message.content }}
                                        </div>
                                        <div :class="[
                                            'text-xs text-right mt-1',
                                            message.is_mine 
                                                ? 'text-ex-black3 dark:text-dark-ex-black3' 
                                                : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-white dark:text-dark-ex-black3')
                                        ]">
                                            {{ formatMessageTime(message.created_at, message.time) }}
                                            <Icon v-if="message.is_mine && (message.seen || message.is_read)" name="tick-double" size="sm" class="ml-1" />
                                        </div>
                                    </div>

                                    <!-- Files Message -->
                                    <div v-else-if="message.type === 'files'" class="space-y-3">
                                        <div :class="[
                                            'text-sm',
                                            message.is_mine 
                                                ? 'text-ex-black3 dark:text-dark-ex-black3' 
                                                : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-gray1 dark:text-dark-ex-black3')
                                        ]">
                                            {{ message.content }}
                                        </div>
                                        
                                        <!-- File List -->
                                        <div v-if="getMessageFiles(message).length > 0" class="space-y-2">
                                            <div
                                                v-for="(file, index) in getMessageFiles(message)"
                                                :key="index"
                                                class="flex items-center gap-3 p-2 bg-black bg-opacity-10 rounded-lg"
                                                :class="{ 'cursor-pointer hover:bg-black hover:bg-opacity-20 transition-colors': isImage(file.mime_type) }"
                                                @click="isImage(file.mime_type) ? previewChatFile(file) : null"
                                            >
                                                <!-- File Icon/Thumbnail -->
                                                <div class="flex-shrink-0">
                                                    <div v-if="isImage(file.mime_type)" class="w-12 h-12 bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden">
                                                        <img 
                                                            :src="route('chat.files.get', encodeURIComponent(file.path))" 
                                                            :alt="file.name"
                                                            class="w-full h-full object-cover"
                                                        />
                                                    </div>
                                                    <div v-else :class="[
                                                        'text-lg',
                                                        message.is_mine 
                                                            ? 'text-ex-black3 dark:text-dark-ex-black3' 
                                                            : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-gray1 dark:text-dark-ex-black3')
                                                    ]">
                                                        <Icon :name="getFileIcon(file.mime_type)" size="lg" />
                                                    </div>
                                                </div>
                                                
                                                <!-- File Info -->
                                                <div class="flex-1 min-w-0">
                                                    <p :class="[
                                                        'font-medium text-xs truncate',
                                                        message.is_mine 
                                                            ? 'text-ex-black3 dark:text-dark-ex-black3' 
                                                            : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-gray1 dark:text-dark-ex-black3')
                                                    ]">
                                                        {{ file.name }}
                                                    </p>
                                                    <p :class="[
                                                        'text-xs',
                                                        message.is_mine 
                                                            ? 'text-ex-black3 dark:text-dark-ex-black3 opacity-80' 
                                                            : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3 opacity-80' : 'text-ex-gray1 dark:text-dark-ex-black3 opacity-80')
                                                    ]">
                                                        {{ formatFileSize(file.size) }}
                                                    </p>
                                                </div>
                                                
                                                <!-- Action Buttons -->
                                                <div class="flex items-center gap-1">
                                                    <!-- Preview Button for Images -->
                                                    <button
                                                        v-if="isImage(file.mime_type)"
                                                        @click="previewChatFile(file)"
                                                        :class="[
                                                            'p-1 rounded transition-colors',
                                                            message.is_mine 
                                                                ? 'text-ex-black3 dark:text-dark-ex-black3 hover:bg-black hover:bg-opacity-20' 
                                                                : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3 hover:bg-black hover:bg-opacity-20' : 'text-ex-gray1 dark:text-dark-ex-black3 hover:bg-white hover:bg-opacity-20')
                                                        ]"
                                                    >
                                                        <Icon name="eye" size="sm" />
                                                    </button>
                                                    
                                                    <!-- Download Button -->
                                                    <button
                                                        @click="downloadChatFile(file)"
                                                        :class="[
                                                            'p-1 rounded transition-colors',
                                                            message.is_mine 
                                                                ? 'text-ex-black3 dark:text-dark-ex-black3 hover:bg-black hover:bg-opacity-20' 
                                                                : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3 hover:bg-black hover:bg-opacity-20' : 'text-ex-gray1 dark:text-dark-ex-black3 hover:bg-white hover:bg-opacity-20')
                                                        ]"
                                                    >
                                                        <Icon name="Download" size="sm" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Time -->
                                        <div :class="[
                                            'text-xs text-right',
                                            message.is_mine 
                                                ? 'text-ex-black3 dark:text-dark-ex-black3' 
                                                : (message.is_admin_message ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-white dark:text-dark-ex-black3')
                                        ]">
                                            {{ formatMessageTime(message.created_at, message.time) }}
                                            <Icon v-if="message.is_mine && (message.seen || message.is_read)" name="tick-double" size="sm" class="ml-1" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </template>
                    </template>
                </div>

                <!-- Message Input -->
                <div class="bg-ex-black dark:bg-dark-ex-gray1 mt-auto">
                    <div class="px-6 py-4 border-t dark:border-dark-ex-gray2 border-ex-black">
                        <div class="flex items-center gap-4">
                            <div class="relative flex-1">
                                <input
                                    v-model="newMessage"
                                    type="text"
                                    :placeholder="isAdmin ? $t('dispute.adminMessagePlaceholder') : $t('chat.messagePlaceholder')"
                                    @keyup.enter="sendMessage"
                                    class="w-full px-4 py-2.5 pl-12 pr-4 rounded-lg border-2 border-ex-gray2 dark:border-dark-ex-gray2 focus:ring-ex-gray3 dark:focus:ring-dark-ex-gray2 focus:border-ex-gray3 dark:focus:border-dark-ex-gray2 bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-dark-ex-black1 placeholder-ex-gray4 dark:placeholder-dark-ex-gray3 transition-colors duration-200"
                                />
                                
                                <!-- Attachment Button -->
                                <button
                                    @click="modalState.fileUpload = true"
                                    class="absolute inset-y-0 left-0 pl-3 flex items-center text-ex-gray4 dark:text-dark-ex-gray5 hover:text-ex-success dark:hover:text-dark-ex-success transition-colors"
                                    type="button"
                                >
                                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 hover:text-ex-success dark:hover:text-dark-ex-success transition-colors">
                                        <Icon name="attachment" size="2xl" />
                                    </div>
                                </button>
                            </div>
                            
                            <button
                                @click="sendMessage"
                                class="text-ex-black1 dark:text-dark-ex-black1 rotate-45"
                            >
                                <Icon name="Send" size="xl" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cancel Dispute Confirmation Modal -->
        <Transition
            enter-active-class="transition-all duration-150 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-all duration-100 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="modalState.cancelDispute"
                class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center p-4"
                @click="modalState.cancelDispute = false"
            >
                <Transition
                    enter-active-class="transition-all duration-150 ease-out"
                    enter-from-class="scale-90 opacity-0"
                    enter-to-class="scale-100 opacity-100"
                    leave-active-class="transition-all duration-100 ease-in"
                    leave-from-class="scale-100 opacity-100"
                    leave-to-class="scale-90 opacity-0"
                >
                    <div class="bg-ex-white dark:bg-dark-ex-gray2 rounded-xl p-6 max-w-md w-full" @click.stop>
                        <div class="text-center">
                            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-ex-warning bg-opacity-10 mb-4">
                                <Icon name="warning-2" size="xl" class="text-ex-warning"/>
                            </div>
                            <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black4 mb-2">
                                {{ $t('dispute.cancelConfirmTitle') }}
                            </h3>
                            <p class="text-ex-gray4 dark:text-dark-ex-gray4 mb-6">
                                {{ $t('dispute.cancelConfirmMessage') }}
                            </p>
                            <div class="flex gap-3">
                                <button
                                    @click="modalState.cancelDispute = false"
                                    class="flex-1 px-4 py-2 bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-black1 dark:text-dark-ex-black4 rounded-lg hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors"
                                >
                                    {{ $t('common.no') }}
                                </button>
                                <button
                                    @click="cancelDispute"
                                    class="flex-1 px-4 py-2 bg-ex-warning text-white rounded-lg hover:bg-opacity-90 transition-colors"
                                >
                                    {{ $t('dispute.cancelDispute') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>

        <!-- File Upload Modal -->
        <FileUploadModal
            :show="modalState.fileUpload"
            @close="modalState.fileUpload = false"
            @send="handleFileSend"
        />

        <!-- Image Preview Modal (same as original) -->
        <Transition
            enter-active-class="transition-all duration-150 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-all duration-100 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="modalState.imagePreview"
                class="fixed inset-0 z-50 bg-black bg-opacity-90 flex items-center justify-center p-4"
                @click="closeImagePreview"
            >
                <Transition
                    enter-active-class="transition-all duration-150 ease-out"
                    enter-from-class="scale-75 opacity-0"
                    enter-to-class="scale-100 opacity-100"
                    leave-active-class="transition-all duration-100 ease-in"
                    leave-from-class="scale-100 opacity-100"
                    leave-to-class="scale-75 opacity-0"
                >
                    <div class="relative max-w-4xl max-h-full" @click.stop>
                        <img
                            :src="imagePreviewData.src"
                            :alt="imagePreviewData.alt"
                            class="max-w-full max-h-full object-contain rounded-lg shadow-2xl"
                        />
                        
                        <button
                            @click="closeImagePreview"
                            class="absolute top-4 right-4 p-2 bg-black bg-opacity-50 text-white rounded-full hover:bg-opacity-75 transition-colors"
                        >
                            <Icon name="Close-Square-3" size="lg" />
                        </button>
                        
                        <button
                            @click="downloadChatFile({ name: imagePreviewData.fileName, path: imagePreviewData.filePath })"
                            class="absolute top-4 left-4 p-2 bg-black bg-opacity-50 text-white rounded-full hover:bg-opacity-75 transition-colors"
                        >
                            <Icon name="Download" size="lg" />
                        </button>
                        
                        <div class="absolute bottom-4 left-4 right-4 text-center">
                            <p class="text-white bg-black bg-opacity-60 px-4 py-2 rounded-lg backdrop-blur-sm">
                                {{ imagePreviewData.fileName }}
                            </p>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>
    </AppLayout>
</template>

<style scoped>
.router-link-active {
    color: theme('colors.ex-info');
}

/* Hide scrollbar but keep functionality */
.scrollbar-hide {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
}
.scrollbar-hide::-webkit-scrollbar {
    display: none;  /* Chrome, Safari and Opera */
}
</style> 