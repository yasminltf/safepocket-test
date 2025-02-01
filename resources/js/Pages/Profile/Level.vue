<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import PhoneModal from '@/Components/Modals/PhoneModal.vue';

const { t } = useI18n();

const expandedLevel = ref('starter');
const showPhoneModal = ref(false);

const userLevel = ref(2);

const getIconClass = (levelId) => {
    if (userLevel.value === levelId) {
        return 'dark:text-dark-ex-black3 text-ex-black3';
    } else if (userLevel.value > levelId) {
        return 'dark:text-ex-success text-ex-success';
    } else {
        return 'dark:text-dark-ex-gray4 text-ex-gray4';
    }
};

const getTextClass = (levelId) => {
    if (userLevel.value >= levelId) {
        return 'dark:text-dark-ex-black3 text-ex-black3';
    } else {
        return 'dark:text-dark-ex-gray4 text-ex-gray4';
    }
};

const levels = [
    {
        id: 1,
        name: t('level.starter'),
        isActive: true,
        isCompleted: true,
        abilities: [
            t('level.joiningInBuyingAndSellingTransactions'),
            t('level.createSalesTransaction'),
            t('level.theWalletAmountCannotBeWithdrawn'),
            t('level.maximumOneOpenTransaction'),
            t('level.maximumTransactionAmount500Euros')
        ]
    },
    {
        id: 2,
        name: t('level.intermediate'),
        isActive: false,
        isCompleted: false,
        abilities: [
            t('level.joiningInBuyingAndSellingTransactions'),
            t('level.createSalesTransaction'),
            t('level.theWalletAmountCannotBeWithdrawn'),
            t('level.maximumOneOpenTransaction'),
            t('level.maximumTransactionAmount1000Euros')
        ]
    },
    {
        id: 3,
        name: t('level.advanced'),
        isActive: false,
        isCompleted: false,
        abilities: [
            t('level.joiningInBuyingAndSellingTransactions'),
            t('level.createSalesTransaction'),
            t('level.theWalletAmountCannotBeWithdrawn'),
            t('level.maximumOneOpenTransaction'),
            t('level.maximumTransactionAmount2000Euros')
        ]
    },
    {
        id: 4,
        name: t('level.trustedMerchant'),
        isActive: false,
        isCompleted: false,
        abilities: [
            t('level.joiningInBuyingAndSellingTransactions'),
            t('level.createSalesTransaction'),
            t('level.theWalletAmountCannotBeWithdrawn'),
            t('level.maximumOneOpenTransaction'),
            t('level.maximumTransactionAmount5000Euros')
        ]
    }
];

const toggleLevel = (levelId) => {
    expandedLevel.value = expandedLevel.value === levelId ? null : levelId;
};
</script>

<template>
    <AppLayout>
        <ProfileLayout title="Level">
            <div class="dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-4">
                <div class="relative">
                    <!-- Vertical Timeline Line -->
                    <div class="absolute left-[22px] top-8 bottom-8 w-[2px] dark:bg-dark-ex-gray3 bg-ex-gray3"></div>

                    <!-- Level Items -->
                    <div class="space-y-4">
                        <div v-for="(level, index) in levels" :key="level.id" class="relative">
                            <button @click="toggleLevel(level.id)"
                                class="w-full rounded-xl flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="relative z-10 flex items-center justify-center w-12 h-12">
                                        <div :class="getIconClass(level.id)">
                                            <Icon name="Tick-Square" 
                                                  size="2xl" 
                                                  class="relative z-20 transition-transform duration-300"
                                                  :class="{'rotate-180': userLevel !== level.id}" />
                                        </div>
                                    </div>
                                    <span class="text-lg" :class="getTextClass(level.id)">{{ level.name }}</span>
                                </div>
                                <div  
                                :class="[
                                    getTextClass(level.id),
                                    'transition-transform duration-300',
                                    {'rotate-180': expandedLevel !== level.id}
                                ]">
                                    <Icon name="arrow-up-1" size="xl" />
                                </div>
                            </button>

                            <!-- Expanded Content -->
                            <transition
                                enter-active-class="transition-all duration-300 ease-out"
                                enter-from-class="transform -translate-y-4 opacity-0"
                                enter-to-class="transform translate-y-0 opacity-100"
                                leave-active-class="transition-all duration-200 ease-in"
                                leave-from-class="transform translate-y-0 opacity-100"
                                leave-to-class="transform -translate-y-4 opacity-0"
                            >
                                <div v-if="expandedLevel === level.id"
                                    class="mt-4 space-y-4">
                                    <!-- Verification Buttons for Starter -->
                                    <template v-if="level.id === 1">
                                        <div class="ml-16 p-4 dark:bg-dark-ex-white bg-ex-black1 border border-dark-ex-gray3 rounded-xl flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="dark:text-dark-ex-gray5 text-ex-gray5 mt-2"><Icon name="Message-3" size="xl" /></div>
                                                <span class="text-white">{{ t('level.emailConfirmation') }}</span>
                                            </div>
                                            <span class="text-ex-success font-semibold">{{ t('common.done') }}</span>
                                        </div>
                                        <button @click="showPhoneModal = true"
                                            class="ml-16 w-[calc(100%-64px)] p-4 dark:bg-dark-ex-black4 bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-center">
                                            <span class="text-dark-ex-gray1 font-semibold">{{ t('level.mobileNumberVerification') }}</span>
                                            <Icon name="arrow-right-1" size="xl" class="text-dark-ex-gray5" />
                                        </button>
                                    </template>

                                    <!-- Verification Link for Intermediate -->
                                    <template v-if="level.id === 2">
                                        <Link :href="route('profile.verification')"
                                            class="ml-16 w-[calc(100%-64px)] p-4 dark:bg-dark-ex-black4 bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-center">
                                            <span class="text-dark-ex-gray1 font-semibold">{{ t('level.verification') }}</span>
                                            <Icon name="arrow-right-1" size="xl" class="text-dark-ex-gray5" />
                                        </Link>
                                    </template>

                                    <!-- Abilities Section -->
                                    <div class="ml-16 space-y-1">
                                        <div class="text-dark-ex-gray5 mb-1">{{ t('level.youCan') }}:</div>
                                        <div v-for="ability in level.abilities" 
                                             :key="ability"
                                             class="flex items-center gap-2 ml-4">
                                            <div class="w-1.5 h-1.5 rounded-full dark:bg-dark-ex-gray5 bg-ex-gray5"></div>
                                            <span class="dark:text-dark-ex-gray5 text-ex-gray5 font-semibold text-sm">{{ ability }}</span>
                                        </div>
                                    </div>
                                </div>
                            </transition>

                            <!-- Horizontal Divider -->
                            <div v-if="index < levels.length - 1" class="flex justify-end">
                                <div class="w-[92%] h-[1px] dark:bg-dark-ex-gray3 bg-ex-gray3 my-4"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </ProfileLayout>

        <!-- Phone Modal -->
        <PhoneModal v-model:show="showPhoneModal" />
    </AppLayout>
</template>

<style scoped>
.level-line {
    position: absolute;
    left: 22px;
    width: 2px;
    background-color: currentColor;
    z-index: 0;
}
</style> 
