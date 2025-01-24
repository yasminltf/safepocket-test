<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';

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
        <div class="flex justify-between items-center p-4">
            <Link href="/" class="text-white">
                <Icon name="Arrow---Left-3" size="2xl" />
            </Link>
            <div class="text-[#00FF85] text-center">
                User ID: 501213
            </div>
            <button class="text-white">
                <Icon name="menu" size="2xl" />
            </button>
        </div>

        <!-- Profile Info -->
        <div class="flex flex-col items-center mt-4">
            <div class="relative">
                <img 
                    src="/images/profile-placeholder.jpg" 
                    alt="Profile" 
                    class="w-24 h-24 rounded-full object-cover border-2 border-[#2A2A2A]"
                />
            </div>
            <h1 class="text-white text-2xl font-bold mt-4">Emma Wantson</h1>
            <p class="text-gray-400 mt-1">Maximdesign2020@Gmail.Com</p>
        </div>

        <!-- Stats -->
        <div class="flex justify-between px-12 mt-8">
            <div class="flex flex-col items-center">
                <Icon name="lock-7" size="3xl" class="text-white mb-2" />
                <span class="text-[#00FF85] text-2xl font-bold">-</span>
                <span class="text-white text-sm">Completed<br/>Transactions</span>
            </div>
            <div class="flex flex-col items-center">
                <Icon name="arrow-up-down" size="3xl" class="text-white mb-2" />
                <span class="text-[#00FF85] text-2xl font-bold">0</span>
                <span class="text-white text-sm">Total<br/>Transactions</span>
            </div>
            <div class="flex flex-col items-center">
                <Icon name="star" size="3xl" class="text-white mb-2" />
                <span class="text-[#00FF85] text-2xl font-bold">-</span>
                <span class="text-white text-sm">Review</span>
            </div>
        </div>

        <!-- Menu Items -->
        <div class="mt-12 px-4">
            <Link :href="route('profile.personal-information')" class="flex items-center justify-between p-4 border-b border-[#2A2A2A]">
                <div class="flex items-center gap-4">
                    <Icon name="user" size="2xl" class="text-white" />
                    <span class="text-white text-lg">Personal Information</span>
                </div>
                <Icon name="Arrow---Right-2" size="xl" class="text-gray-500" />
            </Link>

            <Link :href="route('profile.level')" class="flex items-center justify-between p-4 border-b border-[#2A2A2A]">
                <div class="flex items-center gap-4">
                    <Icon name="chart" size="2xl" class="text-white" />
                    <span class="text-white text-lg">Level</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[#FFB800]">Starter</span>
                    <Icon name="Arrow---Right-2" size="xl" class="text-gray-500" />
                </div>
            </Link>

            <Link :href="route('profile.verification')" class="flex items-center justify-between p-4 border-b border-[#2A2A2A]">
                <div class="flex items-center gap-4">
                    <Icon name="shield-check" size="2xl" class="text-white" />
                    <span class="text-white text-lg">Verification</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-500">Not Verified</span>
                    <Icon name="Arrow---Right-2" size="xl" class="text-gray-500" />
                </div>
            </Link>

            <Link :href="route('profile.address')" class="flex items-center justify-between p-4 border-b border-[#2A2A2A]">
                <div class="flex items-center gap-4">
                    <Icon name="location" size="2xl" class="text-white" />
                    <span class="text-white text-lg">Address</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-500">Not Set</span>
                    <Icon name="Arrow---Right-2" size="xl" class="text-gray-500" />
                </div>
            </Link>

            <Link :href="route('profile.bank')" class="flex items-center justify-between p-4 border-b border-[#2A2A2A]">
                <div class="flex items-center gap-4">
                    <Icon name="bank" size="2xl" class="text-white" />
                    <span class="text-white text-lg">Bank</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-500">Not Set</span>
                    <Icon name="Arrow---Right-2" size="xl" class="text-gray-500" />
                </div>
            </Link>

            <Link :href="route('profile.support')" class="flex items-center justify-between p-4 border-b border-[#2A2A2A]">
                <div class="flex items-center gap-4">
                    <Icon name="headphones" size="2xl" class="text-white" />
                    <span class="text-white text-lg">Support</span>
                </div>
                <Icon name="Arrow---Right-2" size="xl" class="text-gray-500" />
            </Link>
        </div>
    </AppLayout>
</template> 