<script setup>
import { computed, ref, onMounted, watch } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    userLevel: {
        type: String,
        default: 'starter'
    },
    userType: {
        type: String,
        default: 'personal'
    }
});

const emit = defineEmits(['update:show']);

const closeModal = () => {
    emit('update:show', false);
};

// Verification config data
const verificationConfig = ref(null);
const loading = ref(false);
const error = ref(null);

// Fetch verification config data
const fetchVerificationConfig = async () => {
    // Skip fetching config for companies as they have unlimited capabilities
    if (props.userType === 'company') {
        loading.value = false;
        return;
    }
    
    if (!props.userLevel) return;
    
    loading.value = true;
    error.value = null;
    
    try {
        const response = await fetch(`/api/verification-configs/${props.userLevel}`);
        if (!response.ok) {
            throw new Error('Failed to fetch verification config');
        }
        verificationConfig.value = await response.json();
    } catch (err) {
        error.value = err.message;
        console.error('Error fetching verification config:', err);
    } finally {
        loading.value = false;
    }
};

// Get user level text
const userLevelText = computed(() => {
    if (props.userType === 'company') {
        return t('profile.company');
    }
    
    switch(props.userLevel) {
        case 'starter': return t('profile.starter');
        case 'intermediate': return t('profile.intermediate');
        case 'advanced': return t('profile.advanced');
        case 'trusted_merchant': return t('profile.trustedMerchant');
        default: return t('profile.starter');
    }
});

// Get user level capabilities based on config
const getUserLevelCapabilities = computed(() => {
    // For companies, show unlimited capabilities
    if (props.userType === 'company') {
        return [
            t('profile.verificationSuccess.capabilitiesList.canCreateTransactions'),
            t('profile.verificationSuccess.capabilitiesList.canJoinTransactions'),
            t('profile.verificationSuccess.capabilitiesList.canWithdrawFunds'),
            t('profile.verificationSuccess.capabilitiesList.unlimitedTransactions'),
            t('profile.verificationSuccess.capabilitiesList.noAmountLimit')
        ];
    }
    
    if (!verificationConfig.value) return [];
    
    // If localized abilities are available from the database, use them
    if (verificationConfig.value.abilities && verificationConfig.value.abilities.length > 0) {
        return verificationConfig.value.abilities;
    }
    
    // Otherwise, fall back to the old logic with translations
    const capabilities = [];
    
    // Add permission-based capabilities
    if (verificationConfig.value.can_create_transactions) {
        capabilities.push(t('profile.verificationSuccess.capabilitiesList.canCreateTransactions'));
    }
    
    if (verificationConfig.value.can_join_transactions) {
        capabilities.push(t('profile.verificationSuccess.capabilitiesList.canJoinTransactions'));
    }
    
    if (verificationConfig.value.can_withdraw_funds) {
        capabilities.push(t('profile.verificationSuccess.capabilitiesList.canWithdrawFunds'));
    }
    
    // Add transaction limits
    if (verificationConfig.value.max_open_transactions > 0) {
        if (verificationConfig.value.max_open_transactions >= 10) {
            capabilities.push(t('profile.verificationSuccess.capabilitiesList.unlimitedTransactions'));
        } else {
            capabilities.push(t('profile.verificationSuccess.capabilitiesList.maxOpenTransactions', { count: verificationConfig.value.max_open_transactions }));
        }
    }
    
    if (verificationConfig.value.max_transaction_amount > 0) {
        if (verificationConfig.value.max_transaction_amount >= 10000) {
            capabilities.push(t('profile.verificationSuccess.capabilitiesList.noAmountLimit'));
        } else {
            const amount = new Intl.NumberFormat('de-DE', {
                style: 'currency',
                currency: 'EUR'
            }).format(verificationConfig.value.max_transaction_amount);
            capabilities.push(t('profile.verificationSuccess.capabilitiesList.maxTransactionAmount', { amount }));
        }
    }
    
    return capabilities;
});

// Fetch config when component mounts or userLevel changes
onMounted(() => {
    fetchVerificationConfig();
});

// Watch for userLevel changes
watch(() => props.userLevel, () => {
    fetchVerificationConfig();
});
</script>

<template>
    <BaseModal
        :show="show"
        @close="closeModal"
        title="Verification Success"
    >
        <div class="text-center space-y-6">
            <!-- Success Icon -->
            <div class="flex justify-center">
                <div class="flex justify-center mb-8">
                    <img src="/images/check.svg" alt="Success" class="w-32 h-32">
                </div>
            </div>

            <!-- Success Message -->
            <div class="space-y-3">
                <h3 class="text-xl font-semibold text-ex-black1 dark:text-dark-ex-black1">
                    {{ t('profile.verificationSuccess.title') }}
                </h3>
                <p class="text-ex-black1 dark:text-dark-ex-black1">
                    <span v-html="t('profile.verificationSuccess.description', { level: `<strong>${userLevelText}</strong>` })"></span>
                </p>
            </div>

            <!-- Loading State (only for personal accounts) -->
            <div v-if="loading && userType !== 'company'" class="text-center">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-ex-success mx-auto"></div>
                <p class="text-ex-gray4 dark:text-dark-ex-gray4 mt-2">Loading capabilities...</p>
            </div>

            <!-- Error State (only for personal accounts) -->
            <div v-else-if="error && userType !== 'company'" class="text-center">
                <p class="text-ex-error dark:text-dark-ex-error text-sm">{{ error }}</p>
            </div>

            <!-- User Level Capabilities -->
            <div v-else-if="verificationConfig || userType === 'company'" class="text-left space-y-3">
                <p class="text-ex-black1 dark:text-dark-ex-black1 text-base font-semibold">{{ t('profile.verificationSuccess.capabilities') }}</p>
                <ul class="space-y-2">
                    <li v-for="capability in getUserLevelCapabilities" :key="capability" class="flex items-start gap-2">
                        <div class="text-ex-success dark:text-dark-ex-success">
                            <Icon name="Tick-Square" class="w-4 h-4" />
                        </div>
                        <span class="text-ex-black1 dark:text-dark-ex-black1 text-sm">{{ capability }}</span>
                    </li>
                </ul>
            </div>

            <!-- Close Button -->
            <button
                @click="closeModal"
                class="w-full py-4 px-6 bg-ex-success dark:bg-dark-ex-success text-white rounded-xl font-semibold text-lg hover:bg-ex-success/90 transition-all duration-200"
            >
                {{ t('common.ok') }}
            </button>
        </div>
    </BaseModal>
</template>
