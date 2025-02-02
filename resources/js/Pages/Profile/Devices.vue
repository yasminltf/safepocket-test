<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import DeviceDetailModal from '@/Components/Modals/DeviceDetailModal.vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    devices: {
        type: Array,
        required: true
    }
});

const selectedDevice = ref(null);
const showDeviceDetail = ref(false);

const showDeviceDetails = (device) => {
    selectedDevice.value = device;
    showDeviceDetail.value = true;
};

const terminateSession = (deviceId) => {
    router.post(route('profile.settings.devices.terminate', { deviceId }), {}, {
        preserveScroll: true,
        onSuccess: () => {
            showDeviceDetail.value = false;
        }
    });
};
</script>

<template>
    <AppLayout>
        <div class="min-h-screen">
            <ProfileLayout :title="$t('settings.devices')" backRoute="profile.settings">
                <div class="space-y-4">
                    <!-- Current Device Section -->
                    <div class="mb-6">
                        <h2 class="text-ex-success mb-4">{{ $t('settings.thisDevice') }}</h2>
                        <div v-for="device in devices.filter(d => d.isCurrentDevice)" 
                             :key="device.id"
                             class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                             @click="showDeviceDetails(device)">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="text-ex-gray4">
                                        <Icon :name="device.type === 'mobile' ? 'mobile-2' : 'monitor'" size="2xl" />
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ device.name }}</span>
                                        <span class="text-ex-gray4 text-sm">{{ device.date }}</span>
                                    </div>
                                </div>
                                <div class="text-ex-gray4">
                                    {{ device.location }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Other Devices Section -->
                    <div>
                        <h2 class="text-ex-gray4 mb-4">{{ $t('settings.otherDevices') }}</h2>
                        <div v-for="device in devices.filter(d => !d.isCurrentDevice)" 
                             :key="device.id"
                             class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer mb-4"
                             @click="showDeviceDetails(device)">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="text-ex-gray4">
                                        <Icon :name="device.type === 'mobile' ? 'mobile-2' : 'monitor'" size="2xl" />
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ device.name }}</span>
                                        <span class="text-ex-gray4 text-sm">{{ device.date }}</span>
                                    </div>
                                </div>
                                <div class="text-ex-gray4">
                                    {{ device.location }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </ProfileLayout>

            <!-- Device Detail Modal -->
            <DeviceDetailModal
                v-if="selectedDevice"
                :show="showDeviceDetail"
                :device="selectedDevice"
                @update:show="showDeviceDetail = false"
                @terminate="terminateSession"
            />
        </div>
    </AppLayout>
</template> 