<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { router } from '@inertiajs/vue3';
import SignOutConfirmModal from './SignOutConfirmModal.vue';

const props = defineProps({
    show: Boolean
});

const emit = defineEmits(['update:show']);

const showSignOutConfirm = ref(false);

const menuItems = [
    {
        id: 'setting',
        name: 'Setting',
        icon: 'setting-2',
        route: 'profile.settings'
    },
    {
        id: 'agreement',
        name: 'User Agreement',
        icon: 'document-text',
        route: 'agreement'
    },
    {
        id: 'privacy',
        name: 'Privacy And Policy',
        icon: 'shield-tick',
        route: 'privacy'
    }
];

const handleItemClick = (route) => {
    emit('update:show', false);
    router.visit(route(route));
};

const handleSignOut = () => {
    showSignOutConfirm.value = true;
};

const confirmSignOut = () => {
    router.post(route('logout'));
};

const version = 'V23.8.2/2023';
</script>

<template>
    <BaseModal :show="show" @update:show="$emit('update:show', $event)" position="top">
        <div class="p-6">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold dark:text-dark-ex-black3 text-ex-black3">Menu</h2>
                <button @click="$emit('update:show', false)" class="text-ex-gray4">
                    <Icon name="close" size="xl" />
                </button>
            </div>

            <!-- Menu Items -->
            <div class="space-y-4">
                <div v-for="item in menuItems" 
                    :key="item.id"
                    class="flex items-center justify-between cursor-pointer"
                    @click="handleItemClick(item.route)">
                    <div class="flex items-center gap-4">
                        <div class="text-ex-gray4">
                            <Icon :name="item.icon" size="2xl" />
                        </div>
                        <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ item.name }}</span>
                    </div>
                    <div class="text-ex-gray4">
                        <Icon name="arrow-right-3" size="xl" />
                    </div>
                </div>

                <!-- Sign Out Button -->
                <div class="flex items-center gap-4 cursor-pointer" @click="handleSignOut">
                    <div class="text-ex-danger">
                        <Icon name="logout" size="2xl" />
                    </div>
                    <span class="text-ex-danger text-lg">Sign Out</span>
                </div>
            </div>

            <!-- Version -->
            <div class="text-center text-ex-gray4 text-sm mt-8">
                {{ version }}
            </div>
        </div>
    </BaseModal>

    <!-- Sign Out Confirmation Modal -->
    <SignOutConfirmModal
        v-model:show="showSignOutConfirm"
        @confirm="confirmSignOut"
    />
</template> 