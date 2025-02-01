<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import DeviceDetailModal from '@/Components/Modals/DeviceDetailModal.vue';

const showDeviceDetail = ref(false);
const selectedDevice = ref(null);

const currentDevice = ref({
    id: 1,
    name: 'Iphone 15 Pro Max',
    date: '09-09-20 - 20:30',
    location: 'Düsseldorf, Germany',
    type: 'mobile'
});

const otherDevices = ref([
    {
        id: 2,
        name: 'ASUS H6MXE',
        date: '09-09-20 - 20:30',
        location: 'Helsinki, Finland',
        type: 'desktop'
    },
    {
        id: 3,
        name: 'Huawei Y9 Prime 2019',
        date: '09-09-20 - 20:30',
        location: 'Düsseldorf, Germany',
        type: 'mobile'
    }
]);

const handleDeviceClick = (device) => {
    selectedDevice.value = device;
    showDeviceDetail.value = true;
};

const handleSignOut = (deviceId) => {
    // API call to sign out device
    otherDevices.value = otherDevices.value.filter(d => d.id !== deviceId);
    showDeviceDetail.value = false;
};
</script>

<template>
    <AppLayout>
        <div class="min-h-screen">
            <ProfileLayout title="Devices">
                <div class="space-y-6">
                    <!-- Current Device -->
                    <div class="space-y-2">
                        <h3 class="text-ex-success px-2">This Device</h3>
                        <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="text-ex-gray4">
                                        <Icon :name="currentDevice.type === 'mobile' ? 'mobile' : 'monitor'" size="2xl" />
                                    </div>
                                    <div class="space-y-1">
                                        <div class="dark:text-dark-ex-black3 text-ex-black3">{{ currentDevice.name }}</div>
                                        <div class="text-ex-gray4 text-sm">{{ currentDevice.date }}</div>
                                    </div>
                                </div>
                                <div class="text-ex-gray4">
                                    {{ currentDevice.location }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Other Devices -->
                    <div v-if="otherDevices.length" class="space-y-2">
                        <h3 class="text-ex-gray4 px-2">Other Devices:</h3>
                        <div v-for="device in otherDevices" 
                            :key="device.id"
                            class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                            @click="handleDeviceClick(device)">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="text-ex-gray4">
                                        <Icon :name="device.type === 'mobile' ? 'mobile' : 'monitor'" size="2xl" />
                                    </div>
                                    <div class="space-y-1">
                                        <div class="dark:text-dark-ex-black3 text-ex-black3">{{ device.name }}</div>
                                        <div class="text-ex-gray4 text-sm">{{ device.date }}</div>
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
                v-model:show="showDeviceDetail"
                :device="selectedDevice"
                @sign-out="handleSignOut"
            />
        </div>
    </AppLayout>
</template> 