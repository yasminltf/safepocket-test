<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import AddressModal from './Components/AddressModal.vue';
import { router } from '@inertiajs/vue3';

const showAddressModal = ref(false);
const addresses = ref([
    {
        id: 1,
        title: 'Office',
        recipient: 'Arash Shahnazi',
        phone: '+372 5811 1950',
        country: 'Estonia',
        state: 'Pärnu',
        city: 'Keila',
        zipCode: '320116512',
        streetLine: 'Usa, Arizona, Phoenix, 410 W Cedar Avenue Flagstaff, AZ 86001',
        status: 'waiting' // 'waiting', 'verified'
    }
]);

const openAddressModal = () => {
    showAddressModal.value = true;
};

const handleAddressSubmit = (addressData) => {
    // Add new address to the list
    addresses.value.push({
        id: Date.now(), // temporary ID
        ...addressData,
        status: 'waiting'
    });
    showAddressModal.value = false;
};

const goToAddressDetail = (addressId) => {
    router.visit(route('profile.address.detail', { id: addressId }));
};
</script>

<template>
    <AppLayout hide-bottom-nav="true">
        <div class="min-h-screen">
            <ProfileLayout :title="$t('common.address')">
                <div class="space-y-4">
                    <!-- Add New Address Button -->
                    <div @click="openAddressModal"
                        class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 flex items-center justify-between cursor-pointer">
                        <div class="flex items-center gap-4">
                            <div class="dark:text-dark-ex-gray5 text-ex-gray5">
                                <Icon name="Location-3" size="2xl" />
                            </div>
                            <span class="text-ex-success text-lg">{{ $t('address.addNew') }}</span>
                        </div>
                        <div class="text-ex-success">
                            <Icon name="add-square" size="xl" />
                        </div>
                    </div>

                    <!-- Address List -->
                    <div v-for="address in addresses" :key="address.id"
                        class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 cursor-pointer"
                        @click="goToAddressDetail(address.id)">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="dark:text-dark-ex-gray5 text-ex-gray5">
                                    <Icon name="Location-3" size="2xl" />
                                </div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="dark:text-dark-ex-gray5 text-ex-gray5 text-lg">{{ address.title }}</span>
                                    </div>
                                    <div class="text-ex-success">{{ address.recipient }} | {{ address.phone }}</div>
                                    <div class="text-ex-gray4">{{ address.streetLine }}</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span v-if="address.status === 'waiting'" class="text-ex-warning">{{ $t('common.pending') }}</span>
                                <span v-else class="text-ex-success">{{ $t('common.verified') }}</span>
                                <div class="text-ex-gray4 cursor-pointer mt-2" @click.stop>
                                    <Icon name="more-square" size="xl" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </ProfileLayout>

            <!-- Address Modal -->
            <AddressModal :title="$t('address.delivery.title')" v-model:show="showAddressModal" @submit="handleAddressSubmit" />
        </div>
    </AppLayout>
</template>