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

const emit = defineEmits(['update:show', 'terminate']);
</script>

<template>
    <BaseModal :title="$t('settings.deviceDetails')" :show="show" @update:show="$emit('update:show', $event)">
        <div class="p-6 bg-ex-white dark:bg-dark-ex-white rounded-t-3xl">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-xl text-ex-black3 dark:text-dark-ex-black3">{{ device.name }}</h2>
            </div>

            <div class="space-y-6">
                <!-- OS Version -->
                <div class="flex items-center gap-4 border-b border-ex-gray2 dark:border-dark-ex-black2 pb-6">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="info-circle" size="xl" />
                    </div>
                    <span class="text-ex-black3 dark:text-dark-ex-black3">{{ device.details.os }}</span>
                </div>

                <!-- Location -->
                <div class="flex items-center gap-4 border-b border-ex-gray2 dark:border-dark-ex-black2 pb-6">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Location-3" size="xl" />
                    </div>
                    <span class="text-ex-black3 dark:text-dark-ex-black3">{{ device.details.location }}</span>
                </div>

                <!-- Last Active -->
                <div class="flex items-center gap-4 pb-6">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="clock" size="xl" />
                    </div>
                    <span class="text-ex-black3 dark:text-dark-ex-black3">{{ device.details.lastActive }}</span>
                </div>

                <!-- Terminate Session Button -->
                <button 
                    @click="$emit('terminate', device.id)"
                    class="w-full py-4 px-6 rounded-xl border-2 border-ex-error text-ex-error hover:bg-ex-error hover:text-white transition-colors dark:border-dark-ex-error dark:text-dark-ex-error dark:hover:bg-dark-ex-error dark:hover:text-white">
                    {{ $t('settings.terminateSession') }}
                </button>
            </div>
        </div>
    </BaseModal>
</template> 