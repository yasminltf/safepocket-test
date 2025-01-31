<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';

const expandedLevel = ref('starter');

const levels = [
    {
        id: 'starter',
        name: 'Starter',
        isActive: true,
        isCompleted: true
    },
    {
        id: 'intermediate',
        name: 'Intermediate',
        isActive: false,
        isCompleted: false
    },
    {
        id: 'advanced',
        name: 'Advanced',
        isActive: false,
        isCompleted: false
    },
    {
        id: 'trusted',
        name: 'Trusted Merchant',
        isActive: false,
        isCompleted: false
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
                                        <div :class="level.isCompleted ? 'dark:text-ex-success text-ex-success' : 'dark:text-dark-ex-black2 text-ex-black2'">
                                            <Icon name="Tick-Square" 
                                                  size="2xl" 
                                                  class="relative z-20"
                                                  :class="{'rotate-180': !level.isCompleted && expandedLevel !== level.id}" />
                                        </div>
                                    </div>
                                    <span class="text-white text-lg">{{ level.name }}</span>
                                </div>
                                <div class="dark:text-dark-ex-black3 text-ex-black3" :class="[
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
                                    class="mt-2 ml-16 p-4 dark:bg-dark-ex-gray1 bg-ex-gray1 rounded-xl overflow-hidden">
                                    <div class="space-y-4">
                                        <div class="flex items-center gap-2">
                                            <Icon name="Info-Circle" size="xl" class="dark:text-dark-ex-gray5 text-ex-gray5" />
                                            <span class="dark:text-dark-ex-gray5 text-ex-gray5">Requirements for {{ level.name }}</span>
                                        </div>
                                        <div class="pl-8 space-y-2">
                                            <div class="flex items-center gap-2">
                                                <div class="w-2 h-2 rounded-full dark:bg-dark-ex-gray5 bg-ex-gray5"></div>
                                                <span class="dark:text-dark-ex-gray5 text-ex-gray5">Complete profile information</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <div class="w-2 h-2 rounded-full dark:bg-dark-ex-gray5 bg-ex-gray5"></div>
                                                <span class="dark:text-dark-ex-gray5 text-ex-gray5">Verify your email address</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <div class="w-2 h-2 rounded-full dark:bg-dark-ex-gray5 bg-ex-gray5"></div>
                                                <span class="dark:text-dark-ex-gray5 text-ex-gray5">Complete KYC verification</span>
                                            </div>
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
