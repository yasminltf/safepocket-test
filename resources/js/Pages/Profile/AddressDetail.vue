<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import AddressModal from './Components/AddressModal.vue';

const showEditModal = ref(false);
const address = ref({
    id: 1,
    title: 'Office',
    recipient: 'Arash Shahnazi',
    phone: '+372 5811 1950',
    country: 'Estonia',
    state: 'Pärnu',
    city: 'Keila',
    zipCode: '320116512',
    streetLine: 'Usa, Arizona, Phoenix, 410 W Cedar Avenue Flagstaff, AZ 86001',
    status: 'waiting'
});

const handleAddressUpdate = (updatedData) => {
    address.value = {
        ...address.value,
        ...updatedData
    };
    showEditModal.value = false;
};
</script>

<template>
    <AppLayout>
        <div class="min-h-screen">
            <ProfileLayout title="Address Detail" :show-edit-button="true" @edit="showEditModal = true">
                <div class="space-y-4">
                    <!-- Address Details -->
                    <div class="dark:bg-dark-ex-black1 bg-ex-black1 rounded-2xl p-6 space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="profile" size="2xl" />
                            </div>
                            <div>
                                <div class="text-ex-gray4 text-sm">Recipient's Full Name</div>
                                <div class="text-ex-white">{{ address.recipient }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="call" size="2xl" />
                            </div>
                            <div>
                                <div class="text-ex-gray4 text-sm">Recipient's Mobile Number</div>
                                <div class="text-ex-white">{{ address.phone }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="location" size="2xl" />
                            </div>
                            <div>
                                <div class="text-ex-gray4 text-sm">Country</div>
                                <div class="text-ex-white">{{ address.country }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="location" size="2xl" />
                            </div>
                            <div>
                                <div class="text-ex-gray4 text-sm">State</div>
                                <div class="text-ex-white">{{ address.state }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="location" size="2xl" />
                            </div>
                            <div>
                                <div class="text-ex-gray4 text-sm">City</div>
                                <div class="text-ex-white">{{ address.city }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="location" size="2xl" />
                            </div>
                            <div>
                                <div class="text-ex-gray4 text-sm">Zip/Postal Code</div>
                                <div class="text-ex-white">{{ address.zipCode }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="location" size="2xl" />
                            </div>
                            <div>
                                <div class="text-ex-gray4 text-sm">Street Line</div>
                                <div class="text-ex-white">{{ address.streetLine }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </ProfileLayout>

            <!-- Edit Address Modal -->
            <AddressModal
                v-model:show="showEditModal"
                :edit-mode="true"
                :initial-data="address"
                @submit="handleAddressUpdate"
            />
        </div>
    </AppLayout>
</template> 