<script setup>
import { computed } from 'vue';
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
    }
});

const emit = defineEmits(['update:show']);

const closeModal = () => {
    emit('update:show', false);
};

// Get user level text
const userLevelText = computed(() => {
    switch(props.userLevel) {
        case 'starter': return t('profile.starter');
        case 'intermediate': return t('profile.intermediate');
        case 'advanced': return t('profile.advanced');
        case 'trusted_merchant': return t('profile.trustedMerchant');
        default: return t('profile.starter');
    }
});

// Get user level capabilities based on level
const getUserLevelCapabilities = computed(() => {
    switch(props.userLevel) {
        case 'intermediate':
            return [
                'Joining In Buying And Selling Transactions',
                'Create Sales Transaction',
                'The Wallet Amount Cannot Be Withdrawn.',
                'Maximum One Open Transaction',
                'Maximum Transaction Amount 1,000 Euros'
            ];
        case 'advanced':
            return [
                'Joining In Buying And Selling Transactions',
                'Create Sales Transaction',
                'Wallet Amount Can Be Withdrawn',
                'Maximum Three Open Transactions',
                'Maximum Transaction Amount 5,000 Euros'
            ];
        case 'trusted_merchant':
            return [
                'Joining In Buying And Selling Transactions',
                'Create Sales Transaction',
                'Wallet Amount Can Be Withdrawn',
                'Unlimited Open Transactions',
                'No Transaction Amount Limit'
            ];
        default:
            return [
                'Joining In Buying And Selling Transactions',
                'Maximum Three Open Transactions',
                'Maximum Transaction Amount 500 Euros'
            ];
    }
});
</script>

<template>
    <BaseModal
        :show="show"
        @close="closeModal"
    >
        <div class="text-center space-y-6">
            <!-- Success Icon -->
            <div class="flex justify-center">
                <div class="w-20 h-20 bg-ex-success/10 rounded-full flex items-center justify-center">
                    <div class="flex justify-center mb-8 mt-12">
                        <img src="/images/check.svg" alt="Money" class="w-32 h-32">
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            <div class="space-y-3">
                <h3 class="text-xl font-semibold text-ex-black1 dark:text-dark-ex-black1">
                    Verification Successfully Confirmed
                </h3>
                <p class="text-ex-black1 dark:text-dark-ex-black1">
                    Your User Level Has Been Upgraded To {{ userLevelText }}
                </p>
            </div>

            <!-- User Level Capabilities -->
            <div class="text-left space-y-3">
                <p class="text-ex-gray4 dark:text-dark-ex-gray4 text-sm">You Can:</p>
                <ul class="space-y-2">
                    <li v-for="capability in getUserLevelCapabilities" :key="capability" class="flex items-start gap-2">
                        <span class="text-ex-black1 dark:text-dark-ex-black1 text-sm">•</span>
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
