<script setup>
import { ref, computed, watch } from 'vue';
import ProfileLayoutWithTabs from '@/Layouts/ProfileLayoutWithTabs.vue';
import Icon from '@/Components/Icon.vue';
import ConfirmationStep from '@/Components/Transaction/Steps/ConfirmationStep.vue';
import PaymentStep from '@/Components/Transaction/Steps/PaymentStep.vue';
import ShippingStep from '@/Components/Transaction/Steps/ShippingStep.vue';
import DeliveryStep from '@/Components/Transaction/Steps/DeliveryStep.vue';
import { router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    },
    activeTab: {
        type: String,
        default: 'product'
    }
});

// Define tabs
const tabs = [
    { id: 'product', name: t('transaction.tabs.product'), icon: 'box-tick' },
    { id: 'parties', name: t('transaction.tabs.parties'), icon: 'profile-2user' },
    { id: 'delivery', name: t('transaction.tabs.delivery'), icon: 'truck-time' }
];

// Active tab
const activeTab = ref(props.activeTab);

// Watch for tab changes and update the URL
watch(activeTab, (newTab) => {
    router.get(route('transaction.show', props.transaction.id), { tab: newTab }, { preserveState: true, replace: true });
});

// Handle tab change from ProfileLayoutWithTabs
const handleTabChange = (tabId) => {
    activeTab.value = tabId;
};

// Computed properties
const isCreator = computed(() => props.transaction.creator.isMe);
const otherParty = computed(() => isCreator.value ? 'buyer' : 'seller');
const myRole = computed(() => isCreator.value ? 'seller' : 'buyer');

// Format currency
const formatCurrency = (amount) => {
    return `€${parseFloat(amount).toFixed(2)}`;
};

// Steps logic from TransactionBlock
const expandedSteps = ref({
    1: false,
    2: false,
    3: false,
    4: false
});

// Toggle step expansion - fix the step number handling
const toggleStepExpand = (stepNumber) => {
    expandedSteps.value[stepNumber] = !expandedSteps.value[stepNumber];
};

// Handle transaction updates from step components
const handleTransactionUpdated = () => {
    // Optionally refresh the page or update local state
    window.location.reload();
};

// Get step status based on transaction status
const getStepStatus = (step) => {
    const status = props.transaction.status;
    
    switch (step) {
        case 1: // Confirmation
            if (['pending_join', 'waiting_confirmation'].includes(status)) return 'pending';
            if (['waiting_payment', 'payment_confirmed', 'waiting_shipping', 'shipped', 'delivered', 'successful'].includes(status)) return 'completed';
            return 'inactive';
        case 2: // Payment
            if (status === 'waiting_payment') return 'pending';
            if (['payment_confirmed', 'waiting_shipping', 'shipped', 'delivered', 'successful'].includes(status)) return 'completed';
            return 'inactive';
        case 3: // Shipping
            if (['waiting_shipping', 'payment_confirmed'].includes(status)) return 'pending';
            if (['shipped', 'delivered', 'successful'].includes(status)) return 'completed';
            return 'inactive';
        case 4: // Delivery
            if (['shipped', 'waiting_delivery_confirmation'].includes(status)) return 'pending';
            if (['delivered', 'successful'].includes(status)) return 'completed';
            return 'inactive';
        default:
            return 'inactive';
    }
};

// Status display helpers
const getStatusClass = (status) => {
    switch (status) {
        case 'successful':
        case 'delivered':
            return 'text-ex-success dark:text-dark-ex-success';
        case 'waiting_payment':
        case 'pending_join':
        case 'waiting_confirmation':
        case 'shipped':
            return 'text-ex-warning dark:text-dark-ex-warning';
        case 'canceled':
        case 'expired':
        case 'refunded':
            return 'text-ex-error dark:text-dark-ex-error';
        case 'dispute':
            return 'text-orange-500 dark:text-orange-400';
        default:
            return 'text-ex-gray4 dark:text-dark-ex-gray4';
    }
};

const getStatusIcon = (status) => {
    switch (status) {
        case 'successful':
        case 'delivered':
            return 'tick-circle';
        case 'waiting_payment':
        case 'pending_join':
        case 'waiting_confirmation':
            return 'timer';
        case 'shipped':
            return 'truck-time';
        case 'canceled':
        case 'expired':
            return 'close-circle';
        case 'refunded':
            return 'wallet-minus';
        case 'dispute':
            return 'warning-2';
        default:
            return 'info-circle';
    }
};
</script>

<template>
    <ProfileLayoutWithTabs 
        :title="$t('transaction.details')" 
        :tabs="tabs" 
        :active-tab="activeTab" 
        :back-button-route="route('transaction.index')"
        :clickable-tabs="true"
        @tab-change="handleTabChange"
    >
        <!-- Product Tab Content -->
        <div v-if="activeTab === 'product'" class="space-y-4">
            <!-- Transaction Info Block -->
            <div class="bg-ex-black dark:bg-dark-ex-white p-4 rounded-xl">
                <!-- Transaction Header -->
                <div class="flex items-center justify-between mb-4">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                        {{ $t('transaction.id') }}: {{ transaction.id }}
                    </div>
                    <div class="text-ex-black1 dark:text-dark-ex-black4 font-bold text-lg">
                        {{ formatCurrency(transaction.fees.total) }}
                    </div>
                </div>

                <!-- Product Info -->
                <div class="mb-4">
                    <div class="text-ex-black1 dark:text-dark-ex-black4 font-semibold text-lg mb-2">
                        {{ transaction.product.name }}
                    </div>
                    <div class="flex items-center gap-2 mb-2">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                            {{ $t('transaction.category') }}:
                        </div>
                        <div class="bg-ex-gray1 dark:bg-dark-ex-gray2 px-2 py-1 rounded-lg text-ex-black1 dark:text-dark-ex-black1 text-xs">
                            {{ transaction.product.category }}
                        </div>
                    </div>
                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                        {{ transaction.product.url }}
                    </div>
                </div>

                <!-- Current Status -->
                <div class="border-t border-ex-gray2 dark:border-dark-ex-gray2 pt-4">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-2">
                        {{ $t('transaction.status.title') }}
                    </div>
                    <div class="flex items-center gap-2" :class="getStatusClass(transaction.status)">
                        <div class="flex items-center justify-center">
                            <Icon :name="getStatusIcon(transaction.status)" size="lg" />
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold">
                                {{ $t(`transaction.status.${transaction.status === 'waiting_payment' ? 'waitingPayment' : transaction.status === 'waiting_shipping' ? 'waitingShipping' : transaction.status}`) }}
                            </span>
                            <span v-if="transaction.status === 'waiting_payment'" class="text-sm">16:50</span>
                            <div v-if="transaction.status === 'waiting_payment'" class="flex items-center justify-center">
                                <Icon name="timer" size="sm" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaction Status Steps -->
            <div class="bg-ex-black dark:bg-dark-ex-white p-4 rounded-xl">
                <div class="text-ex-black1 dark:text-dark-ex-black4 font-semibold text-lg mb-4">
                    {{ $t('transaction.status.latestTransactionStatus') }}
                </div>
                
                <div class="relative">
                    <!-- Vertical Line -->
                    <div class="absolute z-1 left-2 top-0 bottom-0 w-px bg-ex-gray4 dark:bg-dark-ex-gray4 opacity-20"></div>

                    <!-- Steps -->
                    <div class="space-y-6">
                        <!-- Step 1: Confirmation -->
                        <ConfirmationStep
                            :transaction="transaction"
                            :step-status="getStepStatus(1)"
                            :is-expanded="expandedSteps[1]"
                            @toggle-expand="() => toggleStepExpand(1)"
                            @transaction-updated="handleTransactionUpdated"
                        />

                        <!-- Step 2: Payment -->
                        <PaymentStep
                            :transaction="transaction"
                            :step-status="getStepStatus(2)"
                            :is-expanded="expandedSteps[2]"
                            @toggle-expand="() => toggleStepExpand(2)"
                        />
                            
                        <!-- Step 3: Shipping -->
                        <ShippingStep
                            :transaction="transaction"
                            :step-status="getStepStatus(3)"
                            :is-expanded="expandedSteps[3]"
                            @toggle-expand="() => toggleStepExpand(3)"
                            @transaction-updated="handleTransactionUpdated"
                        />
                                
                        <!-- Step 4: Delivery -->
                        <DeliveryStep
                            :transaction="transaction"
                            :step-status="getStepStatus(4)"
                            :is-expanded="expandedSteps[4]"
                            @toggle-expand="() => toggleStepExpand(4)"
                            @transaction-updated="handleTransactionUpdated"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Parties Tab Content -->
        <div v-if="activeTab === 'parties'" class="space-y-4">
            <div class="bg-ex-black dark:bg-dark-ex-white p-4 rounded-xl">
                <div class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-xl mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full overflow-hidden">
                            <img :src="transaction.creator.avatar" alt="Creator Avatar" class="w-full h-full object-cover" />
                        </div>
                        <div>
                            <div class="text-ex-black1 dark:text-dark-ex-black4 font-medium">{{ transaction.creator.name }}</div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ transaction.creator.phone }}</div>
                        </div>
                    </div>
                    <div class="bg-ex-info dark:bg-dark-ex-info bg-opacity-10 px-3 py-1 rounded-xl">
                        <span class="text-ex-info dark:text-dark-ex-info font-medium">{{ $t(`transaction.role.${isCreator ? 'seller' : 'buyer'}`) }}</span>
                    </div>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-xl">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full overflow-hidden bg-ex-gray2 dark:bg-dark-ex-gray3 flex items-center justify-center">
                            <div class="flex items-center justify-center">
                                <Icon name="profile" size="2xl" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                            </div>
                        </div>
                        <div>
                            <div class="text-ex-black1 dark:text-dark-ex-black4 font-medium">{{ $t('transaction.waitingForYou') }}</div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ $t('transaction.joinToComplete') }}</div>
                        </div>
                    </div>
                    <div class="bg-ex-warning dark:bg-dark-ex-warning bg-opacity-10 px-3 py-1 rounded-xl">
                        <span class="text-ex-warning dark:text-dark-ex-warning font-medium">{{ $t(`transaction.role.${!isCreator ? 'seller' : 'buyer'}`) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delivery Tab Content -->
        <div v-if="activeTab === 'delivery'" class="space-y-4">
            <div class="bg-ex-black dark:bg-dark-ex-white p-4 rounded-xl">
                <div class="space-y-4">
                    <div>
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">{{ $t('transaction.deliveryAddress') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black4">{{ transaction.delivery.address }}</div>
                    </div>
                    
                    <div>
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">{{ $t('transaction.shippingProvider') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black4">{{ transaction.delivery.shipping.provider }}</div>
                    </div>
                    
                    <div>
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">{{ $t('transaction.shippingPayer') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black4">
                            {{ $t(`transaction.${transaction.delivery.shipping.payer}Pays`) }}
                        </div>
                    </div>
                    
                    <div>
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">{{ $t('transaction.timeToPost') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black4">{{ transaction.delivery.shipping.timeToPost }}</div>
                    </div>
                    
                    <div>
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">{{ $t('transaction.timeToConfirm') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black4">{{ transaction.delivery.timeToConfirm }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction Date -->
        <div class="bg-ex-black dark:bg-dark-ex-white p-4 rounded-xl">
            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm text-center">
                {{ $t('transaction.createdAt') }}: {{ transaction.created_at }}
            </div>
        </div>
    </ProfileLayoutWithTabs>
</template> 