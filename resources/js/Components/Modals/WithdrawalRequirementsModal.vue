<template>
    <BaseModal
        :show="show"
        @close="$emit('update:show', false)"
        title="Withdrawal Requirements"
        max-width="md"
    >
        <div class="space-y-6">
            <!-- Header -->
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-ex-warning/10 dark:bg-dark-ex-warning/10 rounded-full flex items-center justify-center">
                    <Icon name="wallet-2" size="2xl" class="text-ex-warning dark:text-dark-ex-warning" />
                </div>
                <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                    {{ $t('withdrawal.requirements.title') }}
                </h3>
                <p class="text-ex-gray4 dark:text-dark-ex-gray5">
                    {{ $t('withdrawal.requirements.description') }}
                </p>
            </div>

            <!-- Current Level -->
            <div class="bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('withdrawal.requirements.currentLevel') }}</span>
                    <span class="font-semibold text-ex-black1 dark:text-dark-ex-black1">{{ getLevelName(requirements.current_level) }}</span>
                </div>
            </div>

            <!-- Required Level -->
            <div class="bg-ex-info/10 dark:bg-dark-ex-info/10 rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <span class="text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('withdrawal.requirements.requiredLevel') }}</span>
                    <span class="font-semibold text-ex-info dark:text-dark-ex-info">{{ getLevelName(requirements.required_level) }}</span>
                </div>
            </div>

            <!-- Missing Requirements -->
            <div v-if="requirements.missing_requirements.length > 0" class="space-y-3">
                <h4 class="font-semibold text-ex-black1 dark:text-dark-ex-black1">
                    {{ $t('withdrawal.requirements.missingRequirements') }}:
                </h4>
                
                <div class="space-y-2">
                    <div v-for="requirement in requirements.missing_requirements" :key="requirement" 
                         class="flex items-center gap-3 p-3 bg-ex-error/10 dark:bg-dark-ex-error/10 rounded-lg">
                        <div class="w-8 h-8 bg-ex-error/20 dark:bg-dark-ex-error/20 rounded-full flex items-center justify-center">
                            <Icon name="close-circle" size="sm" class="text-ex-error dark:text-dark-ex-error" />
                        </div>
                        <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium">
                            {{ getRequirementName(requirement) }}
                        </span>
                    </div>
                </div>
            </div>



            <!-- Action Buttons -->
            <div class="flex flex-col gap-3">
                <Link :href="route('profile.level')" 
                      class="w-full py-3 px-4 bg-ex-success dark:bg-dark-ex-success text-white rounded-xl font-semibold text-center hover:bg-ex-success-dark dark:hover:bg-dark-ex-success-dark transition-colors">
                    {{ $t('withdrawal.requirements.upgradeAccount') }}
                </Link>
                
                <button @click="$emit('update:show', false)" 
                        class="w-full py-3 px-4 border border-ex-gray2 dark:border-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-black1 rounded-xl font-semibold hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray2 transition-colors">
                    {{ $t('common.cancel') }}
                </button>
            </div>
        </div>
    </BaseModal>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    requirements: {
        type: Object,
        default: () => ({
            can_withdraw: false,
            current_level: 'starter',
            required_level: 'advanced',
            missing_requirements: [],
            verification_status: {
                email: false,
                phone: false,
                biometric: false,
                address: false
            }
        })
    }
});

const emit = defineEmits(['update:show']);

const getLevelName = (level) => {
    const levelNames = {
        'starter': t('level.starter'),
        'intermediate': t('level.intermediate'),
        'advanced': t('level.advanced'),
        'trusted_merchant': t('level.trustedMerchant')
    };
    return levelNames[level] || level;
};

const getRequirementName = (requirement) => {
    const requirementNames = {
        'biometric': t('level.biometricVerification'),
        'address': t('level.addressVerification')
    };
    return requirementNames[requirement] || requirement;
};
</script> 