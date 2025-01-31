<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { ref } from 'vue';

const userLevel = ref(2);

defineProps({
    user: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <AppLayout>
        <!-- Header with back button and menu -->
        <div class="dark:bg-dark-ex-gray1 bg-ex-black1 relative overflow-hidden h-[480px]">
            <div class="animated-gradients opacity-20">
                <div class="gradient-circle blue" style="left: -10%; height: 60%; width: 60%;"></div>
                <div class="gradient-circle green" style="height: 60%; width: 60%;"></div>
                <div class="gradient-circle red" style="left: 40%; height: 20%; width: 20%;"></div>
            </div>
            <div class="relative z-10 mt-10">
                <!-- Header -->
                <div class="lg:hidden sm:flex md:flex justify-between items-center p-4 px-8">
                    <Link href="/" class="text-white dark:bg-dark-ex-gray1 rounded-full p-3">
                        <Icon name="Arrow---Left-3" size="2xl" />
                    </Link>
                    <div class="dark:text-ex-success text-center">
                        User ID: 501213
                    </div>
                    <button class="text-white dark:bg-dark-ex-gray1 rounded-full p-3">
                        <Icon name="menu" size="2xl" />
                    </button>
                </div>

                <!-- Profile Info -->
                <div class="flex flex-col items-center mt-4">
                    <div class="relative">
                        <img 
                            src="https://i.pravatar.cc/150?img=1" 
                            alt="Profile" 
                            class="w-20 h-20 rounded-full object-cover p-1 border-2 dark:border-dark-ex-gray2 border-ex-black1"
                        />
                    </div>
                    <h1 class="dark:text-dark-ex-black3 text-ex-black3 text-2xl font-bold mt-4">Emma Wantson</h1>
                    <p class="dark:text-dark-ex-gray5 text-ex-gray5">Maximdesign2020@Gmail.Com</p>
                </div>

                <!-- Stats -->
                <div class="flex justify-around px-12 mt-4">
                    <div class="flex flex-col items-center">
                        <div class="dark:text-dark-ex-gray5">
                            <Icon name="lock-7" size="3xl" class="mb-2" />
                        </div>
                        <span class="text-[#00FF85] text-2xl font-bold">-</span>
                        <span class="text-white text-sm text-center">Completed<br/>Transactions</span>
                    </div>
                    <div class="w-0.5 h-7 dark:bg-dark-ex-gray3 my-auto"></div>
                    <div class="flex flex-col items-center">
                        <div class="dark:text-dark-ex-gray5">
                            <Icon name="Swap" size="3xl" class="mb-2" />
                        </div>
                        <span class="text-[#00FF85] text-2xl font-bold">0</span>
                        <span class="text-white text-sm text-center">Total<br/>Transactions</span>
                    </div>
                    <div class="w-0.5 h-7 dark:bg-dark-ex-gray3 my-auto"></div>
                    <div class="flex flex-col items-center">
                        <div class="dark:text-dark-ex-gray5">
                            <Icon name="Star-3" size="3xl" class="mb-2" />
                        </div>
                        <span class="text-[#00FF85] text-2xl font-bold">-</span>
                        <span class="text-white text-sm text-center">Review</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Items -->
        <div class="px-4 pt-6 pb-24 dark:bg-dark-ex-white bg-ex-black1 rounded-t-[32px] -mt-8 relative z-20">
            <Link :href="route('profile.personal-information')" class="flex items-center justify-between p-4 border-b dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="dark:text-dark-ex-gray5">
                        <Icon name="Document-3" size="2xl" />
                    </div>
                    <span class="text-white text-lg">Personal Information</span>
                </div>
                <div class="dark:text-dark-ex-black3 ml-2 mt-2">
                    <Icon name="arrow-right-1" size="xl" />
                </div>
            </Link>

            <Link :href="route('profile.level')" class="flex items-center justify-between p-4 border-b dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="dark:text-dark-ex-gray5">
                        <Icon name="ranking" size="2xl" />
                    </div>
                    <span class="text-white text-lg">Level</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="dark:text-dark-ex-warning">Starter</span>
                    <div class="dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>

            <Link :href="route('profile.verification')" class="flex items-center justify-between p-4 border-b dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="dark:text-dark-ex-gray5">
                        <Icon name="Scan-3" size="2xl" />
                    </div>
                    <span class="text-white text-lg">Verification</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-500">Not Verified</span>
                    <div class="dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>

            <Link :href="route('profile.address')" class="flex items-center justify-between p-4 border-b dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="dark:text-dark-ex-gray5">
                        <Icon name="Location-3" size="2xl" />
                    </div>
                    <span class="text-white text-lg">Address</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-500">Not Set</span>
                    <div class="dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>

            <Link :href="route('profile.bank')" class="flex items-center justify-between p-4 border-b dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="dark:text-dark-ex-gray5">
                        <Icon name="bank" size="2xl" />
                    </div>
                    <span class="text-white text-lg">Bank</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-500">Not Set</span>
                    <div class="dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>

            <Link :href="route('profile.support')" class="flex items-center justify-between p-4 border-b dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="dark:text-dark-ex-gray5">
                        <Icon name="headphones-1" size="2xl" />
                    </div>
                    <span class="text-white text-lg">Support</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>
        </div>
    </AppLayout>
</template> 