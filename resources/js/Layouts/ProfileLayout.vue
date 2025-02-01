<script setup>
import { Link } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

defineProps({
    title: {
        type: String,
        required: true
    },
    showEditButton: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['edit']);
</script>

<template>
    <div class="dark:bg-dark-ex-gray1 bg-ex-black1 h-screen">
        <!-- Header -->
        <div class="dark:bg-dark-ex-white bg-ex-black1 flex items-center justify-between mt-12 mb-4 px-6 pb-12 pt-4">
            <div class="flex items-center">
                <Link :href="route('profile.index')" class="dark:text-dark-ex-black3 text-ex-black3">
                    <Icon name="arrow-left-2" size="2xl" />
                </Link>
                <h1 class="dark:text-dark-ex-black3 text-ex-black3 text-xl ml-4">{{ title }}</h1>
            </div>
            
            <!-- Edit Button -->
            <button v-if="showEditButton" 
                @click="$emit('edit')"
                class="dark:text-dark-ex-black3 text-ex-black3">
                <Icon name="Edit-Square-3" size="2xl" />
            </button>
        </div>

        <!-- Main Content -->
        <div class="space-y-4 px-3">
            <slot></slot>
        </div>
    </div>
</template> 