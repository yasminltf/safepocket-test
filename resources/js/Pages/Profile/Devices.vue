<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import DeviceDetailModal from '@/Components/Modals/DeviceDetailModal.vue';
import { router } from '@inertiajs/vue3';
import { useToast } from '@/composables/useToast';
import axios from 'axios';

const props = defineProps({
    devices: {
        type: Array,
        required: true
    }
});

const selectedDevice = ref(null);
const showDeviceDetail = ref(false);
const { showSuccess, showError } = useToast();
const processing = ref(false);

const showDeviceDetails = (device) => {
    selectedDevice.value = device;
    showDeviceDetail.value = true;
};

const terminateSession = async (deviceId) => {
    if (processing.value) return;
    
    processing.value = true;
    
    try {
        const response = await axios.post(route('profile.devices.terminate', { deviceId }));
        
        if (response.data.success) {
            showSuccess('Session terminated successfully');
            showDeviceDetail.value = false;
            
            // Remove the device from the local devices list
            props.devices.splice(props.devices.findIndex(d => d.id === deviceId), 1);
            
            // Refresh the page data to get updated device list
            router.reload({ only: ['devices'] });
        } else {
            showError(response.data.message || 'Failed to terminate session');
        }
    } catch (error) {
        console.error('Error terminating session:', error);
        
        if (error.response?.data?.message) {
            showError(error.response.data.message);
        } else if (error.response?.status === 422) {
            showError('Invalid request. Please try again.');
        } else if (error.response?.status === 403) {
            showError('You cannot terminate your current device session.');
        } else {
            showError('Failed to terminate session. Please try again.');
        }
    } finally {
        processing.value = false;
    }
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
                :processing="processing"
                @update:show="showDeviceDetail = false"
                @terminate="terminateSession"
            />
        </div>
    </AppLayout>
</template> 