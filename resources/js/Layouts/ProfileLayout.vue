<script setup>
import { Link } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

defineProps({
    title: {
        type: String,
        required: true
    }
});
</script>

<template>
    <div class="dark:bg-dark-ex-gray1 bg-ex-black1 h-screen">
        <!-- Header -->
        <div class="dark:bg-dark-ex-white bg-ex-black1 flex items-center mt-12 mb-4 px-6 pb-12 pt-4">
            <Link :href="route('profile.index')" class="text-white">
                <Icon name="arrow-left-2" size="2xl" />
            </Link>
            <h1 class="text-white text-xl ml-4">{{ title }}</h1>
        </div>

        <!-- Main Content -->
        <div class="space-y-4 px-3">
            <slot></slot>
        </div>
    </div>
</template> 