<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import MenuModal from '@/Components/Modals/MenuModal.vue';

defineProps({
    title: {
        type: String,
        required: true
    },
    showEditButton: {
        type: Boolean,
        default: false
    },
    showMenuButton: {
        type: Boolean,
        default: false
    },
    backRoute: {
        type: String,
        required: false
    }
});

const emit = defineEmits(['edit']);
const showMenuModal = ref(false);
</script>

<template>
    <div class="dark:bg-dark-ex-gray1 bg-ex-gray1 h-screen">
        <!-- Header -->
        <div class="profile-layout-header dark:bg-dark-ex-white bg-ex-white border-b border-ex-gray2 dark:border-ex-black2 flex items-center justify-between mt-12 mb-4 px-6 pb-12 pt-4">
            <div class="flex items-center">
                <Link :href="backRoute ? route(backRoute) : route('profile.index')" class="dark:text-dark-ex-black3 text-ex-black3">
                    <Icon name="arrow-left-2" size="2xl" />
                </Link>
                <h1 class="dark:text-dark-ex-black3 text-ex-black3 text-xl ml-4">{{ title }}</h1>
            </div>

            <div class="flex items-center gap-4">
                <!-- Edit Button -->
                <button v-if="showEditButton"
                    @click="$emit('edit')"
                    class="dark:text-dark-ex-black3 text-ex-black3">
                    <Icon name="edit-2" size="2xl" />
                </button>

                <!-- Menu Button -->
                <button v-if="showMenuButton"
                    @click="showMenuModal = true"
                    class="dark:text-dark-ex-black3 text-ex-black3">
                    <Icon name="menu" size="2xl" />
                </button>
            </div>
        </div>

        <!-- Main Content -->
        <div class="space-y-4 px-3">
            <slot></slot>
        </div>

        <!-- Menu Modal -->
        <MenuModal v-model:show="showMenuModal" />
    </div>
</template>
