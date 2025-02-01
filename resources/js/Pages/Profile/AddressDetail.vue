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

const handleEdit = () => {
    showEditModal.value = true;
};
</script>

<template>
    <AppLayout hide-bottom-nav="true">
        <div class="min-h-screen">
            <ProfileLayout 
                :title="$t('address.detailTitle')" 
                :show-edit-button="true"
                @edit="handleEdit"
            >
                <div class="space-y-3">
                    <!-- Address Details -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="Profile-3" size="2xl" />
                            </div>
                            <div class="font-semibold">
                                <div class="text-ex-gray4 text-sm">{{ $t('address.delivery.recipientName') }}</div>
                                <div class="dark:text-dark-ex-black3 text-ex-black3">{{ address.recipient }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="Call-3" size="2xl" />
                            </div>
                            <div class="font-semibold">
                                <div class="text-ex-gray4 text-sm">{{ $t('address.delivery.recipientPhone') }}</div>
                                <div class="dark:text-dark-ex-black3 text-ex-black3">{{ address.phone }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="Location-3" size="2xl" />
                            </div>
                            <div class="font-semibold">
                                <div class="text-ex-gray4 text-sm">{{ $t('address.country') }}</div>
                                <div class="dark:text-dark-ex-black3 text-ex-black3">{{ address.country }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="Location-3" size="2xl" />
                            </div>
                            <div class="font-semibold">
                                <div class="text-ex-gray4 text-sm">{{ $t('address.state') }}</div>
                                <div class="dark:text-dark-ex-black3 text-ex-black3">{{ address.state }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="Location-3" size="2xl" />
                            </div>
                            <div class="font-semibold">
                                <div class="text-ex-gray4 text-sm">{{ $t('address.city') }}</div>
                                <div class="dark:text-dark-ex-black3 text-ex-black3">{{ address.city }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="Location-3" size="2xl" />
                            </div>
                            <div class="font-semibold">
                                <div class="text-ex-gray4 text-sm">{{ $t('address.zipCode') }}</div>
                                <div class="dark:text-dark-ex-black3 text-ex-black3">{{ address.zipCode }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <div class="flex items-center gap-4">
                            <div class="text-ex-gray4">
                                <Icon name="Location-3" size="2xl" />
                            </div>
                            <div class="font-semibold">
                                <div class="text-ex-gray4 text-sm">{{ $t('address.streetLine') }}</div>
                                <div class="dark:text-dark-ex-black3 text-ex-black3">{{ address.streetLine }}</div>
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