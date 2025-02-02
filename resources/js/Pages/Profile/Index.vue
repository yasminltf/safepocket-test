<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { ref } from 'vue';
import MenuModal from '@/Components/Modals/MenuModal.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const userLevel = ref(2);

const showMenuModal = ref(false);

defineProps({
    user: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <AppLayout :hide-bottom-nav="showMenuModal">
        <!-- Header with back button and menu -->
        <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 relative overflow-hidden h-[480px]">
            <div class="animated-gradients opacity-20">
                <div class="gradient-circle blue" style="left: -10%; height: 60%; width: 60%;"></div>
                <div class="gradient-circle green" style="height: 60%; width: 60%;"></div>
                <div class="gradient-circle red" style="left: 40%; height: 20%; width: 20%;"></div>
            </div>
            <div class="relative z-10 mt-10">
                <!-- Header -->
                <div class="lg:hidden sm:flex md:flex justify-between items-center p-4 px-8">
                    <Link href="/" class="text-ex-black1 dark:text-white bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-full p-3">
                        <Icon name="Arrow---Left-3" size="2xl" />
                    </Link>
                    <div class="text-ex-success dark:text-ex-success text-center">
                        {{ t('profile.userId') }}: 501213
                    </div>
                    <button @click="showMenuModal = true" class="text-ex-black1 dark:text-white bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-full p-3">
                        <Icon name="menu" size="2xl" />
                    </button>
                </div>

                <!-- Profile Info -->
                <div class="flex flex-col items-center mt-4">
                    <div class="relative">
                        <img 
                            src="https://i.pravatar.cc/150?img=1" 
                            alt="Profile" 
                            class="w-20 h-20 rounded-full object-cover p-1 border-2 border-ex-gray2 dark:border-dark-ex-gray2"
                        />
                    </div>
                    <h1 class="text-ex-black3 dark:text-dark-ex-black3 text-2xl font-bold mt-4">Emma Wantson</h1>
                    <p class="text-ex-gray5 dark:text-dark-ex-gray5">Maximdesign2020@Gmail.Com</p>
                </div>

                <!-- Stats -->
                <div class="flex flex-row justify-around px-12 mt-4">
                    <div class="flex flex-col items-center w-1/3">
                        <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                            <Icon name="lock-7" size="3xl" class="mb-2" />
                        </div>
                        <span class="text-ex-success text-2xl font-bold">-</span>
                        <span class="text-ex-black1 dark:text-white text-sm text-center">{{ t('profile.completedTransactions') }}</span>
                    </div>
                    <div class="w-0.5 h-7 bg-ex-gray3 dark:bg-dark-ex-gray3 my-auto"></div>
                    <div class="flex flex-col items-center w-1/3">
                        <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                            <Icon name="Swap" size="3xl" class="mb-2" />
                        </div>
                        <span class="text-ex-success text-2xl font-bold">0</span>
                        <span class="text-ex-black1 dark:text-white text-sm text-center">{{ t('profile.totalTransactions') }}</span>
                    </div>
                    <div class="w-0.5 h-7 bg-ex-gray3 dark:bg-dark-ex-gray3 my-auto"></div>
                    <div class="flex flex-col items-center w-1/3">
                        <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                            <Icon name="Star-3" size="3xl" class="mb-2" />
                        </div>
                        <span class="text-ex-success text-2xl font-bold">-</span>
                        <span class="text-ex-black1 dark:text-white text-sm text-center">{{ t('profile.review') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Items -->
        <div class="px-4 pt-6 pb-24 bg-ex-gray1 dark:bg-dark-ex-white rounded-t-[32px] -mt-8 relative z-20">
            <Link :href="route('profile.personal-information')" class="flex items-center justify-between p-4 border-b border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="Document-3" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-white text-lg">{{ t('profile.personalInformation') }}</span>
                </div>
                <div class="text-ex-black3 dark:text-dark-ex-black3 ml-2 mt-2">
                    <Icon name="arrow-right-1" size="xl" />
                </div>
            </Link>

            <Link :href="route('profile.level')" class="flex items-center justify-between p-4 border-b border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="ranking" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-white text-lg">{{ t('profile.level') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-ex-warning dark:text-dark-ex-warning">{{ t('profile.starter') }}</span>
                    <div class="text-ex-black3 dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>

            <Link :href="route('profile.verification')" class="flex items-center justify-between p-4 border-b border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="Scan-3" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-white text-lg">{{ t('profile.verification') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-ex-gray4">{{ t('profile.notVerified') }}</span>
                    <div class="text-ex-black3 dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>

            <Link :href="route('profile.address')" class="flex items-center justify-between p-4 border-b border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="Location-3" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-white text-lg">{{ t('profile.address') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-ex-gray4">{{ t('profile.notSet') }}</span>
                    <div class="text-ex-black3 dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>

            <Link :href="route('profile.bank')" class="flex items-center justify-between p-4 border-b border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="bank" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-white text-lg">{{ t('profile.bank') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-ex-gray4">{{ t('profile.notSet') }}</span>
                    <div class="text-ex-black3 dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>

            <Link :href="route('profile.support')" class="flex items-center justify-between p-4 border-b border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="headphones-1" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-white text-lg">{{ t('profile.support') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="text-ex-black3 dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>
        </div>

        <!-- Menu Modal -->
        <MenuModal :show="showMenuModal" />
    </AppLayout>
</template> 