<script setup>
import { ref, computed, watch } from 'vue';
import ProfileLayoutWithTabs from '@/Layouts/ProfileLayoutWithTabs.vue';
import Icon from '@/Components/Icon.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import { Link, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    transaction: {
        type: Object,
        required: true,
        default: () => ({
            id: '501213',
            type: 'buy',
            status: 'pending_join',
            creator: {
                name: 'Arash.Sh',
                phone: '+989336670092',
                avatar: '/path-to-avatar.jpg',
                isMe: false
            },
            product: {
                name: 'MacBook Air 13-Inch With M2 Chip',
                category: 'Laptop',
                url: 'Apple.Com/Shop/Buy-Mac/Macbook-Air/13...',
                price: '999.00'
            },
            delivery: {
                address: '123 Main St, New York, NY 10001',
                shipping: {
                    payer: 'buyer',
                    timeToPost: '2h',
                    provider: 'DHL',
                    cost: '25.00'
                },
                timeToConfirm: '24h'
            },
            description: 'Brand new MacBook Air with M2 chip, 8GB RAM, 256GB SSD, Space Gray color.',
            fees: {
                productPrice: '999.00',
                shippingCost: '25.00',
                platformFee: '15.00',
                total: '1039.00'
            },
            created_at: '2024-04-15 16:30'
        })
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

// Computed properties
const isCreator = computed(() => props.transaction.creator.isMe);
const otherParty = computed(() => isCreator.value ? 'buyer' : 'seller');
const myRole = computed(() => isCreator.value ? 'seller' : 'buyer');

// Modals
const showJoinConfirmModal = ref(false);

// Handle join transaction
const handleJoinTransaction = () => {
    // Close modal
    showJoinConfirmModal.value = false;
    
    // In a real implementation, this would make an API call
    // For now, we'll just redirect to a success page or the transaction chat
    router.visit(route('transaction.success'));
};

// Format currency
const formatCurrency = (amount) => {
    return `€${parseFloat(amount).toFixed(2)}`;
};
</script>

<template>
    <ProfileLayoutWithTabs 
        :title="$t('transaction.details')" 
        :tabs="tabs" 
        :active-tab="activeTab" 
        :back-button-route="route('transaction.index')"
    >
        <!-- Transaction ID and Status -->
        <div class="bg-ex-black dark:bg-dark-ex-white p-4 mb-2 rounded-xl">
            <div class="flex items-center justify-between">
                <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                    {{ $t('transaction.id') }}: {{ transaction.id }}
                </div>
                <div class="flex items-center gap-2 text-ex-warning dark:text-dark-ex-warning">
                    <div class="flex items-center justify-center">
                        <Icon name="timer" size="lg" />
                    </div>
                    <span class="text-sm font-medium">{{ $t('transaction.status.pendingJoin') }}</span>
                </div>
            </div>
        </div>

        <!-- Product Tab Content -->
        <div v-if="activeTab === 'product'" class="space-y-4">
            <div class="bg-ex-black dark:bg-dark-ex-white p-4 rounded-xl">
                <div class="space-y-4">
                    <div>
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">{{ $t('transaction.productName') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black4 font-medium">{{ transaction.product.name }}</div>
                    </div>
                    
                    <div>
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">{{ $t('transaction.category') }}</div>
                        <div class="inline-block bg-ex-gray1 dark:bg-dark-ex-gray2 px-3 py-1 rounded-xl text-ex-black1 dark:text-dark-ex-black1">
                            {{ transaction.product.category }}
                        </div>
                    </div>
                    
                    <div>
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">{{ $t('transaction.productLink') }}</div>
                        <div class="text-ex-info dark:text-dark-ex-info underline">
                            {{ transaction.product.url }}
                        </div>
                    </div>
                    
                    <div>
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">{{ $t('transaction.description') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black4">
                            {{ transaction.description }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Information -->
            <div class="bg-ex-black dark:bg-dark-ex-white p-4 rounded-xl">
                <h2 class="text-ex-black1 dark:text-dark-ex-black4 font-bold text-lg mb-4">{{ $t('transaction.paymentInfo') }}</h2>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('transaction.productPrice') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black4 font-medium">{{ formatCurrency(transaction.fees.productPrice) }}</div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('transaction.shippingCost') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black4 font-medium">{{ formatCurrency(transaction.fees.shippingCost) }}</div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('transaction.platformFee') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black4 font-medium">{{ formatCurrency(transaction.fees.platformFee) }}</div>
                    </div>
                    
                    <div class="h-px bg-ex-gray2 dark:bg-dark-ex-gray2 my-2"></div>
                    
                    <div class="flex items-center justify-between">
                        <div class="text-ex-black1 dark:text-dark-ex-black4 font-bold">{{ $t('transaction.total') }}</div>
                        <div class="text-ex-black1 dark:text-dark-ex-black4 font-bold">{{ formatCurrency(transaction.fees.total) }}</div>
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

        <!-- Fixed Bottom Button -->
        <div class="fixed bottom-0 left-0 right-0 p-4 bg-ex-black dark:bg-dark-ex-white border-t border-ex-gray2 dark:border-dark-ex-gray2">
            <button 
                @click="showJoinConfirmModal = true"
                class="w-full py-4 bg-ex-success rounded-xl text-white font-bold text-center"
            >
                {{ $t('transaction.joinTransaction') }}
            </button>
        </div>

        <!-- Join Confirmation Modal -->
        <BaseModal 
            :show="showJoinConfirmModal" 
            :title="$t('transaction.joinConfirmation')"
            @update:show="showJoinConfirmModal = $event"
        >
            <div class="space-y-6">
                <p class="text-ex-black1 dark:text-dark-ex-black4">
                    {{ $t('transaction.joinConfirmationText') }}
                </p>
                
                <div class="flex flex-col gap-3">
                    <button 
                        @click="handleJoinTransaction"
                        class="w-full py-3 bg-ex-success rounded-xl text-white font-bold text-center"
                    >
                        {{ $t('transaction.confirm') }}
                    </button>
                    
                    <button 
                        @click="showJoinConfirmModal = false"
                        class="w-full py-3 bg-ex-gray2 dark:bg-dark-ex-gray2 rounded-xl text-ex-black1 dark:text-dark-ex-black4 font-bold text-center"
                    >
                        {{ $t('transaction.cancel') }}
                    </button>
                </div>
            </div>
        </BaseModal>
    </ProfileLayoutWithTabs>
</template> 