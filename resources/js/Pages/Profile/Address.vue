<script setup>
import { ref, defineProps } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import AddressModal from './Components/AddressModal.vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
    addresses: Array,
    countries: Array
});

const showAddressModal = ref(false);
const addresses = ref(props.addresses);
const isLoading = ref(false);

const openAddressModal = () => {
    showAddressModal.value = true;
};

const fetchAddresses = async () => {
    try {
        isLoading.value = true;
        const response = await axios.get('/api/addresses');
        addresses.value = response.data.addresses;
    } catch (error) {
        console.error('Error fetching addresses:', error);
    } finally {
        isLoading.value = false;
    }
};

const handleAddressSubmit = async (addressData) => {
    try {
        isLoading.value = true;
        await axios.post('/profile/address', addressData);
        showAddressModal.value = false;
        // Fetch updated addresses from database
        await fetchAddresses();
    } catch (error) {
        console.error('Error creating address:', error);
        // You might want to show an error message to the user here
    } finally {
        isLoading.value = false;
    }
};

const goToAddressDetail = (addressId) => {
    router.visit(`/profile/address/${addressId}`);
};
</script>

<template>
    <AppLayout hide-bottom-nav="true">
        <div class="min-h-screen">
            <ProfileLayout :title="$t('common.address')">
                <!-- Loading State -->
                <div v-if="isLoading" class="flex justify-center items-center py-10">
                    <div class="flex items-center gap-3">
                        <div class="text-ex-success">
                            <Icon name="Loading-3" size="xl" class="animate-spin" />
                        </div>
                        <span class="text-ex-gray5 dark:text-dark-ex-gray5">{{ $t('common.loading') }}</span>
                    </div>
                </div>

                <div v-else class="space-y-4">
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
                                    <div class="text-ex-gray4">{{ address.street_line }}, {{ address.city }}, {{ address.state }}, {{ address.zip }}, {{ address.country }}</div>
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
            <AddressModal 
                :title="$t('address.delivery.title')" 
                v-model:show="showAddressModal" 
                @submit="handleAddressSubmit" 
                :countries="countries"
                :is-loading="isLoading"
            />
        </div>
    </AppLayout>
</template>