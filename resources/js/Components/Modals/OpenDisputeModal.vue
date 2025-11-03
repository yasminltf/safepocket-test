<script setup>
import { ref, watch, onMounted } from 'vue';
import Icon from '@/Components/Icon.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import { useI18n } from 'vue-i18n';
import axios from 'axios';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    title: {
        type: String,
        default: ''
    },
    transaction: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['close', 'submit']);

const reason = ref('');
const isSubmitting = ref(false);
const disputeMessages = ref([]);
const isLoading = ref(false);

const resetForm = () => {
    reason.value = '';
    isSubmitting.value = false;
};

const handleClose = () => {
    resetForm();
    emit('close');
};

const handleSubmit = async () => {
    if (!reason.value.trim() || isSubmitting.value) return;
    
    isSubmitting.value = true;
    emit('submit', reason.value.trim());
    // Keep loading state until modal is closed (parent will handle async operation)
};

// Fetch dispute messages from database
const fetchDisputeMessages = async () => {
    if (!props.transaction?.reference_code) return;
    
    isLoading.value = true;
    try {
        const response = await axios.get(route('dispute.templates', props.transaction.reference_code));
        if (response.data.success) {
            disputeMessages.value = response.data.messages;
        }
    } catch (error) {
        console.error('Error fetching dispute messages:', error);
        // Fallback to default reasons if API fails
        disputeMessages.value = [];
    } finally {
        isLoading.value = false;
    }
};

// Watch for modal opening to fetch messages
watch(() => props.show, (newValue) => {
    if (newValue) {
        fetchDisputeMessages();
    }
});

const selectMessage = (message) => {
    reason.value = message.content;
};

// Pre-defined dispute reasons (fallback)
const disputeReasons = [
    'dispute.reasons.notReceived',
    'dispute.reasons.differentProduct',
    'dispute.reasons.damaged',
    'dispute.reasons.notAsDescribed',
    'dispute.reasons.sellerUnresponsive',
    'dispute.reasons.paymentIssue',
    'dispute.reasons.other'
];

const selectReason = (reasonKey) => {
    reason.value = t(reasonKey);
};
</script>

<template>
    <BaseModal 
        :show="show" 
        :title="title || $t('dispute.openDispute')"
        @close="handleClose"
    >
        <div class="space-y-6">
            <!-- Warning Notice -->
            <div class="bg-ex-warning bg-opacity-10 dark:bg-ex-warning dark:bg-opacity-10 border border-ex-warning border-opacity-30 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <div class="text-ex-warning dark:text-ex-warning mt-1">
                        <Icon name="warning-2" size="lg"/>
                    </div>
                    <div>
                        <h4 class="text-ex-warning dark:text-ex-warning font-semibold text-sm mb-1">
                            {{ $t('dispute.warning.title') }}
                        </h4>
                        <p class="text-ex-warning dark:text-ex-warning text-sm opacity-90">
                            {{ $t('dispute.warning.message') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quick Reason Selection -->
            <div>
                <label class="block text-ex-black1 dark:text-dark-ex-black4 font-medium text-sm mb-3">
                    {{ $t('dispute.selectReason') }}
                </label>
                
                <!-- Loading State -->
                <div v-if="isLoading" class="flex items-center justify-center py-8">
                    <div class="animate-spin">
                        <Icon name="Loading" size="lg"/>
                    </div>
                </div>
                
                <!-- Database Messages -->
                <div v-else-if="disputeMessages.length > 0" class="grid grid-cols-1 gap-2">
                    <button
                        v-for="message in disputeMessages"
                        :key="message.id"
                        @click="selectMessage(message)"
                        class="text-left p-3 rounded-lg border border-ex-gray3 dark:border-dark-ex-gray3 hover:border-ex-success dark:hover:border-ex-success hover:bg-ex-success hover:bg-opacity-5 dark:hover:bg-ex-success dark:hover:bg-opacity-5 transition-colors text-sm"
                        :class="{ 
                            'border-ex-success dark:border-ex-success bg-ex-success bg-opacity-5 dark:bg-ex-success dark:bg-opacity-5': reason === message.content 
                        }"
                    >
                        <div class="font-medium text-ex-black1 dark:text-dark-ex-black4 mb-1">
                            {{ message.title }}
                        </div>
                        <div class="text-ex-gray4 dark:text-dark-ex-black1 text-xs">
                            {{ message.content }}
                        </div>
                    </button>
                </div>
                
                <!-- Fallback to default reasons if no database messages -->
                <div v-else class="grid grid-cols-1 gap-2">
                    <button
                        v-for="reasonKey in disputeReasons"
                        :key="reasonKey"
                        @click="selectReason(reasonKey)"
                        class="text-left p-3 rounded-lg border border-ex-gray3 dark:border-dark-ex-gray3 hover:border-ex-success dark:hover:border-ex-success hover:bg-ex-success hover:bg-opacity-5 dark:hover:bg-ex-success dark:hover:bg-opacity-5 transition-colors text-sm"
                        :class="{ 
                            'border-ex-success dark:border-ex-success bg-ex-success bg-opacity-5 dark:bg-ex-success dark:bg-opacity-5': reason === $t(reasonKey) 
                        }"
                    >
                        {{ $t(reasonKey) }}
                    </button>
                </div>
            </div>

            <!-- Custom Reason Input -->
            <div>
                <label class="block text-ex-black1 dark:text-dark-ex-black4 font-medium text-sm mb-2">
                    {{ $t('dispute.reasonLabel') }}
                </label>
                <textarea
                    v-model="reason"
                    :placeholder="$t('dispute.reasonPlaceholder')"
                    rows="4"
                    class="w-full px-4 py-3 rounded-lg border border-ex-gray3 dark:border-dark-ex-gray3 focus:ring-2 focus:ring-ex-success dark:focus:ring-ex-success focus:border-ex-success dark:focus:border-ex-success bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-dark-ex-black1 placeholder-ex-gray4 dark:placeholder-dark-ex-gray3 resize-none transition-colors duration-200"
                    maxlength="1000"
                ></textarea>
                <div class="text-right text-xs text-ex-gray4 dark:text-dark-ex-gray4 mt-1">
                    {{ reason.length }}/1000
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-3 pt-4 border-t border-ex-gray3 dark:border-dark-ex-gray3">
                <button
                    @click="handleClose"
                    class="flex-1 px-4 py-2.5 bg-ex-gray2 dark:bg-dark-ex-gray3 text-ex-black1 dark:text-dark-ex-black4 rounded-lg hover:bg-ex-gray3 dark:hover:bg-dark-ex-gray4 transition-colors font-medium"
                    :disabled="isSubmitting"
                >
                    {{ $t('common.cancel') }}
                </button>
                <button
                    @click="handleSubmit"
                    :disabled="!reason.trim() || isSubmitting"
                    class="flex-1 px-4 py-2.5 bg-ex-error text-white rounded-lg hover:bg-opacity-90 transition-colors font-medium disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                >
                    <div v-if="isSubmitting" class="flex items-center justify-center">
                        <div class="text-white animate-spin">
                            <Icon name="Loading" size="sm"/>
                        </div>
                    </div>
                    <span v-if="!isSubmitting">{{ $t('dispute.openDispute') }}</span>
                    <span v-else>{{ $t('common.submitting') }}</span>
                </button>
            </div>
        </div>
    </BaseModal>
</template> 