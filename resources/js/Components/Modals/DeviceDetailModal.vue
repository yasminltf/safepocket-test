<script setup>
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    device: {
        type: Object,
        required: true
    },
    processing: {
        type: Boolean,
        default: false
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
                        <Icon name="Devices-3" size="xl" />
                    </div>
                    <div>
                        <div class="text-ex-black3 dark:text-dark-ex-black3 font-medium">{{ $t('devices.androidVersion') }}</div>
                        <div class="text-ex-gray4 text-sm">{{ device.details.os }}</div>
                    </div>
                </div>

                <!-- Browser -->
                <div v-if="device.details.browser" class="flex items-center gap-4 border-b border-ex-gray2 dark:border-dark-ex-black2 pb-6">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Global-3" size="xl" />
                    </div>
                    <div>
                        <div class="text-ex-black3 dark:text-dark-ex-black3 font-medium">Browser</div>
                        <div class="text-ex-gray4 text-sm">{{ device.details.browser }}</div>
                    </div>
                </div>

                <!-- Location -->
                <div class="flex items-center gap-4 border-b border-ex-gray2 dark:border-dark-ex-black2 pb-6">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Location-3" size="xl" />
                    </div>
                    <div>
                        <div class="text-ex-black3 dark:text-dark-ex-black3 font-medium">{{ $t('devices.location') }}</div>
                        <div class="text-ex-gray4 text-sm">{{ device.details.location }}</div>
                    </div>
                </div>

                <!-- IP Address -->
                <div v-if="device.details.ipAddress" class="flex items-center gap-4 border-b border-ex-gray2 dark:border-dark-ex-black2 pb-6">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Network-3" size="xl" />
                    </div>
                    <div>
                        <div class="text-ex-black3 dark:text-dark-ex-black3 font-medium">IP Address</div>
                        <div class="text-ex-gray4 text-sm">{{ device.details.ipAddress }}</div>
                    </div>
                </div>

                <!-- Last Active -->
                <div class="flex items-center gap-4 pb-6">
                    <div class="text-ex-gray4 dark:text-dark-ex-gray4">
                        <Icon name="Clock-3" size="xl" />
                    </div>
                    <div>
                        <div class="text-ex-black3 dark:text-dark-ex-black3 font-medium">{{ $t('devices.lastActive') }}</div>
                        <div class="text-ex-gray4 text-sm">{{ device.details.lastActive }}</div>
                    </div>
                </div>

                <!-- Terminate Session Button -->
                <button 
                    v-if="!device.isCurrentDevice"
                    @click="$emit('terminate', device.id)"
                    :disabled="processing"
                    class="w-full py-4 px-6 rounded-xl border-2 border-ex-error text-ex-error hover:bg-ex-error hover:text-white transition-colors disabled:opacity-50 disabled:cursor-not-allowed dark:border-dark-ex-error dark:text-dark-ex-error dark:hover:bg-dark-ex-error dark:hover:text-white">
                    <span v-if="processing" class="flex items-center justify-center gap-2">
                        <Icon name="Loading-3" class="animate-spin" size="lg" />
                        {{ $t('devices.terminating') }}
                    </span>
                    <span v-else>{{ $t('devices.terminateSession') }}</span>
                </button>

                <!-- Current Device Notice -->
                <div v-else class="w-full py-4 px-6 rounded-xl bg-ex-success/10 border border-ex-success/20 text-center">
                    <div class="text-ex-success font-medium">{{ $t('settings.thisDevice') }}</div>
                    <div class="text-ex-gray4 text-sm mt-1">You cannot terminate your current session</div>
                </div>
            </div>
        </div>
    </BaseModal>
</template> 