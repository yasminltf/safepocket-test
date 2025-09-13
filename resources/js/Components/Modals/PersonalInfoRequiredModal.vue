<script setup>
import { defineProps, defineEmits } from 'vue';
import { Link } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    userType: {
        type: String,
        default: 'personal'
    }
});

const emit = defineEmits(['close']);
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center px-4">
        <!-- Backdrop (non-clickable) -->
        <div class="absolute inset-0 bg-black/50 dark:bg-black/50 backdrop-blur"></div>

        <!-- Modal -->
        <div class="relative w-full max-w-md bg-ex-white dark:bg-ex-black3 rounded-[32px] p-6 shadow-xl">
            <!-- Content -->
            <div class="text-center">
                <h2 class="text-2xl font-bold text-ex-black1 dark:text-white mb-16">
                    {{ userType === 'company' ? t('verification.companyInfoRequired') : t('verification.personalInfoRequired') }}
                </h2>

                <!-- Lock Icon -->
                <div class="w-32 h-32 mx-auto mb-8">
                    <img src="/images/lock.png" alt="Lock Icon" class="w-full h-full">
                </div>

                <!-- Message -->
                <div class="space-y-4 mb-8">
                    <h3 class="text-ex-error dark:text-ex-error text-2xl font-bold">{{ t('verification.cannotAccess') }}</h3>
                    <div class="text-ex-black1 dark:text-white text-lg space-y-2">
                        <p>{{ userType === 'company' ? t('verification.companyInfoMessage') : t('verification.personalInfoMessage') }}</p>
                        <p class="text-ex-gray5 dark:text-ex-gray5">{{ t('verification.pleaseCompleteFirst') }}</p>
                    </div>
                </div>

                <!-- Action Button -->
                <Link
                    href="/profile/personal-information"
                    class="block w-full py-4 px-6 bg-ex-success hover:bg-[#1ea34d] dark:bg-ex-success dark:hover:bg-[#1ea34d] text-white text-xl font-bold rounded-2xl transition-colors duration-200"
                >
                    {{ userType === 'company' ? t('verification.completeCompanyInfo') : t('verification.completePersonalInfo') }}
                </Link>
            </div>
        </div>
    </div>
</template>
