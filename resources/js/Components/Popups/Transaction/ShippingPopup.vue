<script setup>
import { ref, onMounted, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import axios from 'axios';
import ToastService from '@/Services/ToastService';

const props = defineProps({
    show: Boolean,
    initialData: Object,
    role: {
        type: String,
        default: 'seller' // Default to seller if not provided
    }
});

const emit = defineEmits(['close', 'save']);

const payer = ref('buyer');
const timeToPostUnit = ref('h');
const timeToPostValue = ref(2);
const selectedProvider = ref(null);
const selectedPackageSize = ref(null);
const providers = ref([]);
const packageSizes = ref([]);
const isLoading = ref(false);
const error = ref(null);

const { t } = useI18n();

// Computed properties for dynamic text based on user role
const buyerButtonText = computed(() => {
    return props.role === 'buyer' ? t('transaction.shippingPopup.buyer') + ' (Me)' : t('transaction.shippingPopup.buyer');
});

const sellerButtonText = computed(() => {
    return props.role === 'seller' ? t('transaction.shippingPopup.seller') + ' (Me)' : t('transaction.shippingPopup.seller');
});

const shippingCostText = computed(() => {
    if (payer.value === 'buyer' && props.role === 'buyer') {
        return t('transaction.shippingPopup.shippingCostOnMe');
    } else if (payer.value === 'seller' && props.role === 'seller') {
        return t('transaction.shippingPopup.shippingCostOnMe');
    } else {
        return payer.value === 'buyer' ? t('transaction.shippingPopup.shippingCostOnBuyer') : t('transaction.shippingPopup.shippingCostOnSeller');
    }
});

const fetchShippingProviders = async () => {
    try {
        isLoading.value = true;
        error.value = null;
        const response = await axios.get(route('transaction.api.shipping-providers'));
        providers.value = response.data.shippingProviders.map(provider => ({
            id: provider.id,
            name: provider.name,
            logo: provider.logo_url,
            cost: `${provider.price} EUR(S)`,
            packageSizes: provider.package_sizes || []
        }));
    } catch (err) {
        console.error('Error fetching shipping providers:', err);
        error.value = 'Failed to load shipping providers';
    } finally {
        isLoading.value = false;
    }
};

const fetchPackageSizes = async (providerId) => {
    try {
        const response = await axios.get(route('transaction.api.package-sizes', { providerId }));
        packageSizes.value = response.data.packageSizes;
    } catch (err) {
        console.error('Error fetching package sizes:', err);
        packageSizes.value = [];
    }
};

onMounted(() => {
    fetchShippingProviders();
    // Initialize values from props if available
    if (props.initialData) {
        payer.value = props.initialData.payer || 'buyer';
        if (props.initialData.timeToPost) {
            // Parse existing time format (e.g., "2h" -> unit: "h", value: 2)
            const match = props.initialData.timeToPost.match(/^(\d+)([hd])$/);
            if (match) {
                timeToPostValue.value = parseInt(match[1]);
                timeToPostUnit.value = match[2];
            }
        }
        if (props.initialData.provider) {
            // We'll set the selected provider when the data is loaded
            const providerId = props.initialData.provider.id;
            setTimeout(() => {
                if (providers.value.length > 0) {
                    selectedProvider.value = providers.value.find(p => p.id === providerId) || null;
                    if (selectedProvider.value) {
                        fetchPackageSizes(selectedProvider.value.id);
                    }
                }
            }, 100);
        }
        if (props.initialData.packageSize) {
            selectedPackageSize.value = props.initialData.packageSize;
        }
    }
});

const validateTimeInput = () => {
    if (timeToPostUnit.value === 'h' && timeToPostValue.value > 24) {
        return false;
    }
    return true;
};

const validateShippingProvider = () => {
    if (!selectedProvider.value) {
        return false;
    }
    return true;
};

const validatePackageSize = () => {
    if (packageSizes.value.length > 0 && !selectedPackageSize.value) {
        return false;
    }
    return true;
};

const selectProvider = (provider) => {
    selectedProvider.value = provider;
    selectedPackageSize.value = null; // Reset package size selection
    if (provider.packageSizes && provider.packageSizes.length > 0) {
        packageSizes.value = provider.packageSizes;
    } else {
        fetchPackageSizes(provider.id);
    }
};

const save = () => {
    if (!validateTimeInput()) {
        return;
    }
    
    if (!validateShippingProvider()) {
        return;
    }
    
    if (!validatePackageSize()) {
        return;
    }
    
    if (selectedProvider.value) {
        const timeToPost = `${timeToPostValue.value}${timeToPostUnit.value}`;
        const cost = selectedPackageSize.value ? selectedPackageSize.value.price : parseFloat(selectedProvider.value.cost);
        
        emit('save', {
            payer: payer.value,
            timeToPost: timeToPost,
            provider: selectedProvider.value,
            packageSize: selectedPackageSize.value,
            cost: cost
        });
        emit('close');
    }
};
</script>

<template>
    <BaseModal
        :show="show"
        :title="t('transaction.shippingPopup.title')"
        :subtitle="t('transaction.shippingPopup.subtitle')"
        @update:show="$emit('close')"
    >
        <div class="space-y-8">
            <div>
                <h3 class="text-xl font-bold mb-4">{{ t('transaction.shippingPopup.shippingCost') }}</h3>
                <div class="flex gap-4 bg-ex-gray1 dark:bg-dark-ex-gray2 rounded-xl p-1">
                    <button
                        class="flex-1 py-3 rounded-xl text-center"
                        :class="payer === 'buyer' ? 'bg-ex-black1 dark:bg-dark-ex-success text-white' : ''"
                        @click="payer = 'buyer'"
                    >
                        {{ buyerButtonText }}
                    </button>
                    <button
                        class="flex-1 py-3 rounded-xl text-center"
                        :class="payer === 'seller' ? 'bg-ex-black1 dark:bg-dark-ex-success text-white' : ''"
                        @click="payer = 'seller'"
                    >
                        {{ sellerButtonText }}
                    </button>
                </div>
                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5 mt-2 font-bold">{{ shippingCostText }}</div>
            </div>

            <div class="w-full h-[1px] bg-ex-gray2 dark:bg-dark-ex-gray2"></div>

            <div>
                <h3 class="text-xl font-bold mb-4">{{ t('transaction.deliveryTimeToPost') }}</h3>
                <div class="flex gap-3 items-center">
                    <div class="flex-1">
                        <select 
                            v-model="timeToPostUnit"
                            class="w-full px-4 py-4 rounded-xl border bg-ex-gray2 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-black3 appearance-none"
                        >
                            <option value="h">{{ t('transaction.timeUnits.hours') }}</option>
                            <option value="d">{{ t('transaction.timeUnits.days') }}</option>
                        </select>
                    </div>
                    <div class="flex-1">
                        <input 
                            v-model.number="timeToPostValue"
                            type="number"
                            min="1"
                            :max="timeToPostUnit === 'h' ? 24 : 365"
                            class="w-full px-4 py-4 rounded-xl border bg-ex-gray2 dark:bg-dark-ex-gray1 border-ex-gray2 dark:border-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-black3"
                            :class="timeToPostUnit === 'h' && timeToPostValue > 24 ? 'border-red-500 dark:border-red-500' : ''"
                            placeholder="0"
                        />
                    </div>
                </div>
                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5 mt-2">
                    {{ shippingCostText }}
                </div>
                <div v-if="timeToPostUnit === 'h' && timeToPostValue > 24" class="text-sm text-red-500 mt-2">
                    {{ t('transaction.shippingPopup.maxHoursError') }}
                </div>
            </div>

            <div class="w-full h-[1px] bg-ex-gray2 dark:bg-dark-ex-gray2"></div>

            <div>
                <h3 class="text-xl font-bold mb-4" :class="{ 'text-red-500 dark:text-red-500': !selectedProvider && providers.length > 0 }">
                    {{ t('transaction.shippingPopup.shippingDelivery') }}
                </h3>

                <!-- Loading state -->
                <div v-if="isLoading" class="flex justify-center items-center py-10">
                    <div class="w-8 h-8 border-4 border-ex-success dark:border-dark-ex-success border-t-transparent dark:border-t-transparent rounded-full animate-spin"></div>
                </div>

                <!-- Error state -->
                <div v-else-if="error" class="bg-ex-danger bg-opacity-10 text-ex-danger p-4 rounded-xl text-center">
                    {{ t('transaction.shippingPopup.errorLoadingProviders') }}
                    <button @click="fetchShippingProviders" class="mt-2 bg-ex-success dark:bg-dark-ex-success text-white px-4 py-2 rounded-xl">
                        {{ t('transaction.shippingPopup.tryAgain') }}
                    </button>
                </div>

                <!-- Shipping providers list -->
                <div v-else class="space-y-3">
                    <div v-for="provider in providers" :key="provider.id"
                        class="bg-ex-gray1 dark:bg-dark-ex-white rounded-3xl p-4 flex items-center justify-between cursor-pointer border border-ex-gray2 dark:border-dark-ex-gray2"
                        :class="{ 
                            'border-ex-success dark:border-dark-ex-success': selectedProvider?.id === provider.id,
                            'border-red-500 dark:border-red-500': !selectedProvider && providers.length > 0
                        }"
                        @click="selectProvider(provider)"
                    >
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-ex-black2 dark:bg-dark-ex-gray2 p-0.5 border border-ex-black1 dark:border-dark-ex-gray2 flex items-center justify-center overflow-hidden">
                                <img
                                    :src="provider.logo"
                                    :alt="provider.name"
                                    class="w-full h-full object-contain rounded-full"
                                    @error="console.error('Failed to load image:', provider.logo)"
                                    @load="console.log('Image loaded successfully:', provider.logo)"
                                />
                            </div>
                            <div>
                                <div class="font-medium text-ex-black1 dark:text-dark-ex-black1">{{ provider.name }}</div>
                                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">{{ provider.cost }}</div>
                            </div>
                        </div>
                        <div class="w-6 h-6 flex items-center justify-center"
                            :class="selectedProvider?.id === provider.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray3 dark:text-dark-ex-gray3'"
                        >
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>
                
                <!-- Validation message for shipping provider -->
                <div v-if="!selectedProvider && providers.length > 0" class="text-sm text-red-500 mt-2 text-center">
                    {{ t('transaction.shippingPopup.selectProvider') }}
                </div>
            </div>

            <!-- Package Size Selection -->
            <div v-if="selectedProvider && packageSizes.length > 0" class="w-full h-[1px] bg-ex-gray2 dark:bg-dark-ex-gray2"></div>

            <div v-if="selectedProvider && packageSizes.length > 0">
                <h3 class="text-xl font-bold mb-4" :class="{ 'text-red-500 dark:text-red-500': !selectedPackageSize }">
                    {{ t('shipping.selectPackageSize') }}
                </h3>

                <div class="space-y-3">
                    <div v-for="packageSize in packageSizes" :key="packageSize.id"
                        class="bg-ex-gray1 dark:bg-dark-ex-white rounded-3xl p-4 flex items-center justify-between cursor-pointer border border-ex-gray2 dark:border-dark-ex-gray2"
                        :class="{ 
                            'border-ex-success dark:border-dark-ex-success': selectedPackageSize?.id === packageSize.id,
                            'border-red-500 dark:border-red-500': !selectedPackageSize && packageSizes.length > 0
                        }"
                        @click="selectedPackageSize = packageSize"
                    >
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-ex-black2 dark:bg-dark-ex-gray2 p-0.5 border border-ex-black1 dark:border-dark-ex-gray2 flex items-center justify-center">
                                <div class="text-ex-black1 dark:text-dark-ex-black1 font-bold text-sm">
                                    {{ packageSize.name }}
                                </div>
                            </div>
                            <div>
                                <div class="font-medium text-ex-black1 dark:text-dark-ex-black1">{{ packageSize.name }}</div>
                                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">{{ packageSize.dimensions }}</div>
                                <div class="text-sm font-bold text-ex-success dark:text-dark-ex-success">{{ packageSize.price }}€</div>
                            </div>
                        </div>
                        <div class="w-6 h-6 flex items-center justify-center"
                            :class="selectedPackageSize?.id === packageSize.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray3 dark:text-dark-ex-gray3'"
                        >
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>
                
                <!-- Validation message for package size -->
                <div v-if="!selectedPackageSize && packageSizes.length > 0" class="text-sm text-red-500 mt-2 text-center">
                    {{ t('shipping.selectPackageSizeFirst') }}
                </div>
            </div>
        </div>

        <button
            @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-black font-bold rounded-2xl py-4 mt-8 flex items-center justify-center text-lg"
            :disabled="isLoading"
        >
            {{ t('transaction.shippingPopup.done') }}
        </button>
    </BaseModal>
</template>
