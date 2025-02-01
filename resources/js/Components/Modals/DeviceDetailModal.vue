<script setup>
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    device: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['update:show', 'sign-out']);

const handleSignOut = () => {
    emit('sign-out', props.device.id);
};
</script>

<template>
    <BaseModal :show="show" @update:show="$emit('update:show', $event)">
        <div class="p-6 space-y-6">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-bold dark:text-dark-ex-black3 text-ex-black3">{{ device.name }}</h2>
                <button @click="$emit('update:show', false)" class="text-ex-gray4">
                    <Icon name="close" size="xl" />
                </button>
            </div>

            <!-- Device Info -->
            <div class="space-y-6">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray4">
                        <Icon name="info-circle" size="2xl" />
                    </div>
                    <div class="space-y-1">
                        <div class="text-ex-gray4 text-sm">Android Version</div>
                        <div class="dark:text-dark-ex-black3 text-ex-black3">Android 11.4.2</div>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-ex-gray4">
                        <Icon name="location" size="2xl" />
                    </div>
                    <div class="space-y-1">
                        <div class="text-ex-gray4 text-sm">Location</div>
                        <div class="dark:text-dark-ex-black3 text-ex-black3">{{ device.location }}</div>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-ex-gray4">
                        <Icon name="clock" size="2xl" />
                    </div>
                    <div class="space-y-1">
                        <div class="text-ex-gray4 text-sm">Last Active</div>
                        <div class="dark:text-dark-ex-black3 text-ex-black3">Today At 16:50</div>
                    </div>
                </div>
            </div>

            <!-- Sign Out Button -->
            <button @click="handleSignOut"
                class="w-full bg-ex-danger text-white rounded-xl py-4 font-semibold">
                Terminate Session
            </button>
        </div>
    </BaseModal>
</template> 