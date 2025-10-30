<template>
    <BaseModal
        :show="show"
        @close="$emit('close')"
        :title="$t('transaction.history.title')"
        max-width="2xl"
    >
        <div class="space-y-4">
            <!-- Loading State -->
            <div v-if="loading" class="flex items-center justify-center py-8">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-ex-primary dark:border-dark-ex-primary"></div>
            </div>

            <!-- Error State -->
            <div v-else-if="error" class="text-center py-8">
                <div class="text-ex-error dark:text-dark-ex-error mb-2">
                    <Icon name="warning-2" size="xl" />
                </div>
                <p class="text-ex-gray4 dark:text-dark-ex-gray5">{{ error }}</p>
                <button @click="loadHistory" class="mt-4 px-4 py-2 bg-ex-primary dark:bg-dark-ex-primary text-white rounded-lg hover:bg-ex-primary-dark dark:hover:bg-dark-ex-primary-dark transition-colors">
                    {{ $t('common.tryAgain') }}
                </button>
            </div>

            <!-- History List -->
            <div v-else-if="history.length > 0" class="space-y-4">
                <div class="text-sm text-ex-gray4 dark:text-dark-ex-gray5 mb-4">
                    {{ $t('transaction.history.description') }}
                </div>
                
                <div class="space-y-3 max-h-96 overflow-y-auto">
                    <div
                        v-for="(item, index) in history"
                        :key="index"
                        class="flex items-start gap-3 p-3 bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-lg"
                    >
                        <!-- Action Icon -->
                        <div class="flex-shrink-0 my-auto">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center" :class="getActionIconClass(item.action)">
                                <Icon :name="getActionIcon(item.action)" size="2xl" />
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-1">
                                <h4 class="font-semibold text-ex-black1 dark:text-dark-ex-black1">
                                    {{ getActionName(item.action) }}
                                </h4>
                                <span class="text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                                    {{ formatLocalTime(item.created_at) }}
                                </span>
                            </div>
                            
                            <p v-if="item.description" class="text-sm text-ex-gray4 dark:text-dark-ex-gray5 mb-1">
                                {{ item.description }}
                            </p>
                            
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-ex-gray4 dark:text-dark-ex-gray5">
                                    {{ $t('transaction.history.by') }}: {{ item.user_name || $t('transaction.history.system') }}
                                </span>
                                <span v-if="item.ip_address" class="text-ex-gray4 dark:text-dark-ex-gray5">
                                    IP: {{ item.ip_address }}
                                </span>
                            </div>

                            <!-- Status Change -->
                            <div v-if="item.status_change_description" class="mt-2 p-2 bg-ex-gray2 dark:bg-dark-ex-gray3 rounded text-xs">
                                <span class="text-ex-info dark:text-dark-ex-info font-medium">
                                    {{ $t('transaction.history.statusChange') }}:
                                </span>
                                <span class="text-ex-gray4 dark:text-dark-ex-gray5 ml-1">
                                    {{ item.status_change_description }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-8">
                <div class="text-ex-gray4 dark:text-dark-ex-gray5 mb-2">
                    <Icon name="clock" size="xl" />
                </div>
                <p class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('transaction.history.noHistory') }}</p>
            </div>
        </div>
    </BaseModal>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { useI18n } from 'vue-i18n';
import axios from 'axios';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    transactionId: {
        type: [String, Number],
        required: true
    }
});

const emit = defineEmits(['close']);

const history = ref([]);
const loading = ref(false);
const error = ref(null);

// Load transaction history
const loadHistory = async () => {
    if (!props.transactionId) return;
    
    loading.value = true;
    error.value = null;
    
    try {
        const response = await axios.get(route('api.transactions.history', props.transactionId));
        history.value = response.data.history || [];
    } catch (err) {
        console.error('Error loading transaction history:', err);
        error.value = t('transaction.history.loadError');
    } finally {
        loading.value = false;
    }
};

// Watch for modal show/hide
watch(() => props.show, (newVal) => {
    if (newVal) {
        loadHistory();
    }
});

// Get action icon
const getActionIcon = (action) => {
    const iconMap = {
        'created': 'plus-circle',
        'buyer_confirmed': 'tick-circle',
        'seller_confirmed': 'tick-circle',
        'payment_completed': 'wallet-2',
        'shipping_started': 'truck-time',
        'shipping_completed': 'truck-tick',
        'delivery_confirmed': 'box-tick',
        'dispute_opened': 'warning-2',
        'dispute_resolved': 'shield-tick',
        'cancelled': 'close-circle',
        'expired': 'close-circle',
        'refunded': 'wallet-minus',
        'status_changed': 'refresh',
        'edited': 'edit',
        'closed': 'close-circle',
        'reported': 'flag',
        'refused': 'x-circle',
        'default': 'info-circle'
    };
    return iconMap[action] || iconMap.default;
};

// Get action icon class (adds visible background colors in light/dark modes)
const getActionIconClass = (action) => {
    const success = 'bg-ex-success dark:bg-dark-ex-success text-white';
    const info = 'bg-ex-info dark:bg-dark-ex-info text-white';
    const warning = 'bg-ex-warning dark:bg-dark-ex-warning text-white';
    const error = 'bg-ex-error dark:bg-dark-ex-error text-white';

    const classMap = {
        // success-like actions
        'created': success,
        'buyer_confirmed': success,
        'seller_confirmed': success,
        'payment_completed': success,
        'shipping_completed': success,
        'delivery_confirmed': success,
        'dispute_resolved': success,

        // informational/state change
        'shipping_started': info,
        'status_changed': info,
        'edited': info,
        'reported': info,

        // warnings/errors/cancellations
        'dispute_opened': warning,
        'refunded': warning,
        'cancelled': error,
        'expired': error,
        'closed': error,
        'refused': error,

        // default
        'default': info,
    };

    return classMap[action] || classMap.default;
};

// Get action name
const getActionName = (action) => {
    const nameMap = {
        'created': t('transaction.history.actions.created'),
        'buyer_confirmed': t('transaction.history.actions.buyerConfirmed'),
        'seller_confirmed': t('transaction.history.actions.sellerConfirmed'),
        'payment_completed': t('transaction.history.actions.paymentCompleted'),
        'shipping_started': t('transaction.history.actions.shippingStarted'),
        'shipping_completed': t('transaction.history.actions.shippingCompleted'),
        'delivery_confirmed': t('transaction.history.actions.deliveryConfirmed'),
        'dispute_opened': t('transaction.history.actions.disputeOpened'),
        'dispute_resolved': t('transaction.history.actions.disputeResolved'),
        'cancelled': t('transaction.history.actions.cancelled'),
        'expired': t('transaction.history.actions.expired'),
        'refunded': t('transaction.history.actions.refunded'),
        'status_changed': t('transaction.history.actions.statusChanged'),
        'edited': t('transaction.history.actions.edited'),
        'closed': t('transaction.history.actions.closed'),
        'reported': t('transaction.history.actions.reported'),
        'refused': t('transaction.history.actions.refused'),
        'default': action.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())
    };
    return nameMap[action] || nameMap.default;
};

// Format time to user's local timezone
const formatLocalTime = (dateString) => {
    if (!dateString) return '';
    
    const date = new Date(dateString);
    return date.toLocaleString();
};
</script> 