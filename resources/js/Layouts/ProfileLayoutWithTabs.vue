<script setup>
import { Link } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

defineProps({
    title: {
        type: String,
        required: true
    },
    tabs: {
        type: Array,
        default: () => []
    },
    activeTab: {
        type: String,
        default: ''
    },
    backButtonRoute: {
        type: String,
        default: null
    }
});
</script>

<template>
    <div class="dark:bg-dark-ex-white bg-ex-white h-screen lg:w-[40%] mx-auto">
        <!-- Header -->
        <div class="dark:bg-dark-ex-white bg-ex-white flex items-center mt-12 px-6 pb-12 pt-4 border-b dark:border-dark-ex-gray2 border-ex-black1">
            <Link :href="backButtonRoute ? backButtonRoute : route('profile.index')" class="text-ex-black1 dark:text-dark-ex-black1">
                <Icon name="arrow-left-2" size="2xl" />
            </Link>
            <h1 class="text-ex-black1 dark:text-dark-ex-black1 text-xl ml-4">{{ title }}</h1>
        </div>

        <!-- Tabs if provided -->
        <div v-if="tabs.length > 0" class="top-[88px] left-0 right-0 z-30 overflow-x-auto scrollbar-hide">
            <div class="flex items-center gap-4 h-16 dark:bg-dark-ex-white bg-ex-white relative">
                <template v-for="(tab, index) in tabs" :key="tab.id">
                    <div class="flex items-center justify-center gap-2 flex-1 px-4" :class="activeTab === tab.id ? 'text-ex-success' : 'dark:text-dark-ex-black3 text-ex-black1'">
                        <div :class="activeTab === tab.id ? 'text-ex-success' : 'dark:text-dark-ex-black3 text-ex-black3'">
                            <Icon :name="tab.icon" size="2xl" />
                        </div>
                        <span class="whitespace-nowrap">{{ tab.name }}</span>
                    </div>
                    <div v-if="index < tabs.length - 1" class="dark:text-dark-ex-gray5 text-ex-gray5">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </template>
                <!-- Active indicator line -->
                <div 
                    class="absolute bottom-0 h-0.5 bg-ex-success transition-all duration-300"
                    :style="{ 
                        left: `${2 + (tabs.findIndex(tab => tab.id === activeTab) * (90 / tabs.length))}%`,
                        width: `${90 / tabs.length}%`
                    }"
                ></div>
            </div>
            <div class="h-[1px] w-full dark:bg-dark-ex-gray2 bg-ex-black1"></div>
        </div>

        <!-- Main Content -->
        <div :class="[tabs.length > 0 ? 'mt-4' : 'mt-0', 'space-y-4 px-3']">
            <slot></slot>
        </div>
    </div>
</template> 