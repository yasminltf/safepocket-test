<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import Dropdown from '@/Components/Dropdown.vue';
import PriceInput from '@/Components/PriceInput.vue';
import TextInput from '@/Components/TextInput.vue';
import ParcelMachineSelectionPopup from './ParcelMachineSelectionPopup.vue';
import DeliveryAddressPopup from './DeliveryAddressPopup.vue';
import axios from 'axios';
import ToastService from '@/Services/ToastService';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    initialData: Object,
    role: {
        type: String,
        default: 'seller'
    },
    countries: {
        type: Array,
        default: () => []
    },
    partiesData: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(['close', 'save']);

// Step management
const currentStep = ref(1);
const totalSteps = ref(5);

// Data
const selectedCountry = ref(null);
const selectedProvider = ref(null);
const selectedPackageSize = ref(null);
const selectedParcelMachine = ref(null);
const selectedAddress = ref(null);
const manualShippingCost = ref('');
const payer = ref('buyer');
const timeToPostUnit = ref('d');
const timeToPostValue = ref(7);

// API data
const providers = ref([]);
const packageSizes = ref([]);
const isLoading = ref(false);

// Modal states
const showParcelMachinePopup = ref(false);
const showAddressPopup = ref(false);

// Computed properties
const buyerButtonText = computed(() => {
    return props.role === 'buyer' ? t('transaction.shippingPopup.buyer') + ' (Me)' : t('transaction.shippingPopup.buyer');
});

const sellerButtonText = computed(() => {
    return props.role === 'seller' ? t('transaction.shippingPopup.seller') + ' (Me)' : t('transaction.shippingPopup.seller');
});

const canProceedToNext = computed(() => {
    let result = false;
    switch (currentStep.value) {
        case 1:
            result = selectedCountry.value;
            break;
        case 2:
            result = selectedProvider.value;
            break;
        case 3:
            // If no package sizes available, skip this step
            if (packageSizes.value.length === 0) {
                result = true;
            } else {
                // If provider has package sizes, user must select one
                result = selectedPackageSize.value;
            }
            break;
        case 4:
            // If provider requires address, user must select address
            if (selectedProvider.value?.requires_address) {
                result = selectedAddress.value;
            } else {
                // If provider doesn't require address, user must select parcel machine
                result = selectedParcelMachine.value;
            }
            break;
        case 5:
            // If shipping fee is not required, allow empty or 0 value
            if (selectedProvider.value && !selectedProvider.value.shipping_fee_required) {
                result = (manualShippingCost.value === '' || parseFloat(manualShippingCost.value) >= 0) && timeToPostValue.value && timeToPostUnit.value;
            } else {
                result = manualShippingCost.value && parseFloat(manualShippingCost.value) >= 0 && timeToPostValue.value && timeToPostUnit.value;
            }
            break;
        default:
            result = false;
    }

    // Debug logging
    if (currentStep.value === 3) {
        console.log('Step 3 validation:', {
            hasPackageSizes: packageSizes.value.length > 0,
            packageSizesLength: packageSizes.value.length,
            selectedPackageSize: selectedPackageSize.value,
            result: result
        });
    }

    return result;
});

const stepTitle = computed(() => {
    switch (currentStep.value) {
        case 1: return t('transaction.shippingPopup.step1Title');
        case 2: return t('transaction.shippingPopup.step2Title');
        case 3: return t('transaction.shippingPopup.step3Title');
        case 4: return t('transaction.shippingPopup.step4Title');
        case 5: return t('transaction.shippingPopup.step5Title');
        default: return '';
    }
});

const isShippingFeeRequired = computed(() => {
    return selectedProvider.value?.shipping_fee_required !== false;
});

// Methods
const fetchShippingCompanies = async () => {
    if (!selectedCountry.value) return;

    try {
        isLoading.value = true;
        const response = await axios.get('/api/shipping/companies-by-country', {
            params: { country_id: selectedCountry.value }
        });
        providers.value = response.data.shipping_companies || [];
        console.log('Shipping companies received:', providers.value);
        providers.value.forEach(provider => {
            console.log(`Provider ${provider.name}:`, {
                logo_url: provider.logo_url,
                image: provider.image,
                hasLogoUrl: !!provider.logo_url
            });
        });
    } catch (error) {
        console.error('Error fetching shipping companies:', error);
        ToastService.error('Failed to load shipping companies');
        providers.value = [];
    } finally {
        isLoading.value = false;
    }
};

const fetchPackageSizes = async () => {
    if (!selectedProvider.value) return;

    try {
        isLoading.value = true;
        const response = await axios.get('/api/shipping/package-sizes', {
            params: { shipping_company_id: selectedProvider.value.id }
        });
        packageSizes.value = response.data.package_sizes || [];
    } catch (error) {
        console.error('Error fetching package sizes:', error);
        packageSizes.value = [];
    } finally {
        isLoading.value = false;
    }
};

const selectProvider = (provider) => {
    selectedProvider.value = provider;
    selectedPackageSize.value = null;
    selectedParcelMachine.value = null;
    fetchPackageSizes();
};

const selectPackageSize = (packageSize) => {
    selectedPackageSize.value = packageSize;
};

const nextStep = () => {
    if (canProceedToNext.value && currentStep.value < totalSteps.value) {
        // If we're at step 2 and no package sizes available, skip step 3
        if (currentStep.value === 2 && packageSizes.value.length === 0) {
            currentStep.value = 4; // Skip to step 4 (delivery method)
        } else {
            currentStep.value++;
        }
    }
};

const previousStep = () => {
    if (currentStep.value > 1) {
        // If we're at step 4 and no package sizes available, go back to step 2
        if (currentStep.value === 4 && packageSizes.value.length === 0) {
            currentStep.value = 2; // Skip step 3 when going back
        } else {
            currentStep.value--;
        }
    }
};

const openParcelMachinePopup = () => {
    if (selectedProvider.value && selectedCountry.value) {
        showParcelMachinePopup.value = true;
    }
};

const openAddressSelection = () => {
    showAddressPopup.value = true;
};

const handleParcelMachineSelect = (data) => {
    selectedParcelMachine.value = data.parcelMachine;
    showParcelMachinePopup.value = false;
};

const handleAddressSelect = (data) => {
    selectedAddress.value = data.address;
    showAddressPopup.value = false;
};

const save = () => {
    if (!canProceedToNext.value) return;

    const timeToPost = `${timeToPostValue.value}${timeToPostUnit.value}`;

    emit('save', {
        payer: payer.value,
        timeToPost: timeToPost,
        provider: selectedProvider.value,
        packageSize: selectedPackageSize.value,
        parcelMachine: selectedParcelMachine.value,
        address: selectedAddress.value,
        manualCost: parseFloat(manualShippingCost.value),
        buyerCountry: selectedCountry.value
    });
    emit('close');
};

const resetForm = () => {
    currentStep.value = 1;
    selectedCountry.value = null;
    selectedProvider.value = null;
    selectedPackageSize.value = null;
    selectedParcelMachine.value = null;
    manualShippingCost.value = '';
    payer.value = 'buyer';
    timeToPostUnit.value = 'd';
    timeToPostValue.value = 7;
    providers.value = [];
    packageSizes.value = [];
};

// Watchers
watch(() => props.show, (newValue) => {
    if (newValue) {
        resetForm();
        // Initialize from props if available
        if (props.initialData) {
            payer.value = props.initialData.payer || 'buyer';
            if (props.initialData.timeToPost) {
                const match = props.initialData.timeToPost.match(/^(\d+)([hdw])$/);
                if (match) {
                    timeToPostValue.value = parseInt(match[1]);
                    timeToPostUnit.value = match[2];
                } else {
                    // If timeToPost format is invalid, use default 7 days
                    timeToPostValue.value = 7;
                    timeToPostUnit.value = 'd';
                }
            } else {
                // If no timeToPost provided, use default 7 days
                timeToPostValue.value = 7;
                timeToPostUnit.value = 'd';
            }
            if (props.initialData.provider) {
                selectedProvider.value = props.initialData.provider;
            }
            if (props.initialData.packageSize) {
                selectedPackageSize.value = props.initialData.packageSize;
            }
            if (props.initialData.parcelMachine) {
                selectedParcelMachine.value = props.initialData.parcelMachine;
            }
            if (props.initialData.manualCost) {
                manualShippingCost.value = props.initialData.manualCost.toString();
            }
            if (props.initialData.buyerCountry) {
                selectedCountry.value = props.initialData.buyerCountry;
            }
        }
    }
});

watch(selectedCountry, () => {
    if (selectedCountry.value) {
        fetchShippingCompanies();
    }
});

watch(selectedProvider, () => {
    if (selectedProvider.value) {
        fetchPackageSizes();
        // Set default shipping cost to 0 if fee is not required
        if (!selectedProvider.value.shipping_fee_required && !manualShippingCost.value) {
            manualShippingCost.value = '0';
        }
    }
});

onMounted(() => {
    if (props.show) {
        resetForm();
    }
});
</script>

<template>
    <BaseModal
        :show="show"
        :title="t('transaction.shippingPopup.title')"
        :subtitle="stepTitle"
        @update:show="$emit('close')"
    >
        <div class="space-y-6">
            <!-- Step Progress -->
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-medium text-ex-gray4 dark:text-dark-ex-gray5">
                        {{ t('transaction.shippingPopup.step') }} {{ currentStep }} {{ t('transaction.shippingPopup.of') }} {{ totalSteps }}
                    </span>
                </div>
                <div class="flex gap-1">
                    <div v-for="step in totalSteps" :key="step"
                         class="w-2 h-2 rounded-full"
                         :class="step <= currentStep ? 'bg-ex-success dark:bg-dark-ex-success' : 'bg-ex-gray2 dark:bg-dark-ex-gray2'">
                    </div>
                </div>
            </div>

            <!-- Step 1: Select Country -->
            <div v-if="currentStep === 1" class="space-y-4">
                <div class="text-center py-4">
                    <Icon name="Location-3" size="4xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4" />
                    <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                        {{ t('transaction.shippingPopup.selectBuyerCountry') }}
                    </h3>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray5">
                        {{ t('transaction.shippingPopup.selectBuyerCountryDescription') }}
                    </p>
                </div>

                <Dropdown
                    v-model="selectedCountry"
                    :options="countries"
                    :placeholder="t('transaction.shippingPopup.countryPlaceholder')"
                    icon="Location-3"
                    :label="t('transaction.shippingPopup.countryLabel')"
                    required
                />
            </div>

            <!-- Step 2: Select Shipping Company -->
            <div v-if="currentStep === 2" class="space-y-4">
                <div class="text-center py-4">
                    <Icon name="truck-time" size="4xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4" />
                    <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                        {{ t('transaction.shippingPopup.selectShippingCompany') }}
                    </h3>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray5">
                        {{ t('transaction.shippingPopup.selectShippingCompanyDescription') }}
                    </p>
                </div>

                <div v-if="isLoading" class="flex justify-center py-8">
                    <div class="w-8 h-8 border-4 border-ex-success dark:border-dark-ex-success border-t-transparent rounded-full animate-spin"></div>
                </div>

                <div v-else-if="providers.length === 0" class="text-center py-8">
                    <p class="text-ex-gray4 dark:text-dark-ex-gray5">
                        {{ t('transaction.shippingPopup.noShippingCompanies') }}
                    </p>
                </div>

                <div v-else class="space-y-3">
                    <div v-for="provider in providers" :key="provider.id"
                         class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border-2 transition-all"
                         :class="{
                             'border-ex-success dark:border-dark-ex-success': selectedProvider?.id === provider.id,
                             'border-ex-gray2 dark:border-dark-ex-gray2 hover:border-ex-gray3 dark:hover:border-dark-ex-gray3': selectedProvider?.id !== provider.id
                         }"
                         @click="selectProvider(provider)"
                    >
                        <div class="flex items-center gap-4">
                            <div class="w-6 h-6 flex items-center justify-center"
                                :class="selectedProvider?.id === provider.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray5'"
                            >
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                            <img v-if="provider.logo_url" :src="provider.logo_url" :alt="provider.name" class="w-8 h-8 object-contain" @error="console.log('Logo failed to load:', provider.logo_url)" />
                            <div v-else class="w-8 h-8 bg-ex-gray2 dark:bg-dark-ex-gray1 rounded flex items-center justify-center">
                                <Icon name="truck-time" size="xl" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-ex-black1 dark:text-dark-ex-black1">{{ provider.name }}</h4>
                                <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">{{ provider.description }}</p>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                                    {{ provider.requires_address ? t('transaction.shippingPopup.requiresAddress') : t('transaction.shippingPopup.parcelMachine') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3: Select Package Size (if available) -->
            <div v-if="currentStep === 3" class="space-y-4">
                <div v-if="packageSizes.length === 0" class="text-center py-4">
                    <Icon name="box-tick" size="4xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4" />
                    <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                        {{ t('transaction.shippingPopup.noPackageSizes') }}
                    </h3>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray5">
                        {{ t('transaction.shippingPopup.noPackageSizesDescription') }}
                    </p>
                </div>

                <div v-else>
                    <div class="text-center py-4">
                        <Icon name="box-tick" size="4xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4" />
                        <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                            {{ t('transaction.shippingPopup.selectPackageSize') }}
                        </h3>
                        <p class="text-ex-gray4 dark:text-dark-ex-gray5">
                            {{ t('transaction.shippingPopup.selectPackageSizeDescription') }}
                        </p>
                    </div>

                    <div class="space-y-3">
                        <div v-for="packageSize in packageSizes" :key="packageSize.id"
                             class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border-2 transition-all"
                             :class="{
                                 'border-ex-success dark:border-dark-ex-success': selectedPackageSize?.id === packageSize.id,
                                 'border-ex-gray2 dark:border-dark-ex-gray2 hover:border-ex-gray3 dark:hover:border-dark-ex-gray3': selectedPackageSize?.id !== packageSize.id
                             }"
                             @click="selectPackageSize(packageSize)"
                        >
                            <div class="flex items-center gap-4">
                                <div class="w-6 h-6 flex items-center justify-center"
                                    :class="selectedPackageSize?.id === packageSize.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray5'"
                                >
                                    <Icon name="Tick-Square" size="2xl" />
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-ex-black1 dark:text-dark-ex-black1">{{ packageSize.name }}</h4>
                                    <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">{{ packageSize.dimensions }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs text-ex-gray4 dark:text-dark-ex-gray5 mb-1">
                                        {{ t('transaction.shippingPopup.estimatedPrice') }}
                                    </div>
                                    <div class="text-sm font-medium text-ex-black1 dark:text-dark-ex-black1">
                                        {{ t('currency.euro') }}{{ packageSize.price }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 4: Select Address or Parcel Machine -->
            <div v-if="currentStep === 4" class="space-y-4">
                <div v-if="selectedProvider?.requires_address" class="text-center py-4">
                    <Icon name="Location-3" size="4xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4" />
                    <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                        {{ t('transaction.shippingPopup.addressRequired') }}
                    </h3>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray5 mb-6">
                        {{ t('transaction.shippingPopup.addressRequiredDescription') }}
                    </p>

                    <!-- Show selected address if one is selected -->
                    <div v-if="selectedAddress" class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 border border-ex-success dark:border-dark-ex-success mb-4">
                        <div class="flex items-center gap-4">
                            <Icon name="Tick-Square" size="2xl" class="text-ex-success dark:text-dark-ex-success" />
                            <div class="flex-1">
                                <h4 class="font-semibold text-ex-black1 dark:text-dark-ex-black1">{{ selectedAddress.title }}</h4>
                                <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">{{ selectedAddress.street_line }}</p>
                            </div>
                            <button @click="openAddressSelection" class="text-ex-success dark:text-dark-ex-success">
                                <Icon name="Edit-Square-3" size="xl" />
                            </button>
                        </div>
                    </div>

                    <!-- Show select address button if no address selected -->
                    <button v-else @click="openAddressSelection"
                            class="w-full bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl p-4 flex items-center gap-4 border-2 border-dashed border-ex-gray3 dark:border-dark-ex-gray2 hover:border-ex-success dark:hover:border-dark-ex-success transition-all">
                        <Icon name="Location-3" size="2xl" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                        <div class="flex-1 text-left">
                            <div class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                {{ t('transaction.shippingPopup.selectAddress') }}
                            </div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                {{ t('transaction.shippingPopup.selectAddressDescription') }}
                            </div>
                        </div>
                        <Icon name="Plus-Square" size="2xl" class="text-ex-success dark:text-dark-ex-success" />
                    </button>
                </div>

                <div v-else>
                    <div class="text-center py-4">
                        <Icon name="Location-3" size="4xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4" />
                        <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                            {{ t('transaction.shippingPopup.selectParcelMachine') }}
                        </h3>
                        <p class="text-ex-gray4 dark:text-dark-ex-gray5">
                            {{ t('transaction.shippingPopup.selectParcelMachineDescription') }}
                        </p>
                    </div>

                    <div v-if="selectedParcelMachine" class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 border border-ex-success dark:border-dark-ex-success">
                        <div class="flex items-center gap-4">
                            <Icon name="Tick-Square" size="2xl" class="text-ex-success dark:text-dark-ex-success" />
                            <div class="flex-1">
                                <h4 class="font-semibold text-ex-black1 dark:text-dark-ex-black1">{{ selectedParcelMachine.name }}</h4>
                                <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">{{ selectedParcelMachine.address }}</p>
                                <p class="text-xs text-ex-gray5 dark:text-dark-ex-gray5">{{ selectedParcelMachine.city }}</p>
                            </div>
                            <button @click="openParcelMachinePopup" class="text-ex-success dark:text-dark-ex-success">
                                <Icon name="Edit-Square-3" size="xl" />
                            </button>
                        </div>
                    </div>

                    <button v-else @click="openParcelMachinePopup"
                            class="w-full bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl p-4 flex items-center gap-4 border-2 border-dashed border-ex-gray3 dark:border-dark-ex-gray2 hover:border-ex-success dark:hover:border-dark-ex-success transition-all">
                        <Icon name="Location-3" size="2xl" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                        <div class="flex-1 text-left">
                            <div class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                {{ t('transaction.shippingPopup.selectParcelMachine') }}
                            </div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                {{ t('transaction.shippingPopup.selectParcelMachineDescription') }}
                            </div>
                        </div>
                        <Icon name="Plus-Square" size="2xl" class="text-ex-success dark:text-dark-ex-success" />
                    </button>
                </div>
            </div>

            <!-- Step 5: Enter Manual Shipping Cost -->
            <div v-if="currentStep === 5" class="space-y-4">
                <div class="text-center py-4">
                    <Icon name="money" size="4xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4" />
                    <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                        {{ t('transaction.shippingPopup.enterShippingCost') }}
                    </h3>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray5">
                        {{ t('transaction.shippingPopup.enterShippingCostDescription') }}
                    </p>
                </div>

                <!-- Optional shipping cost text -->
                <div v-if="!isShippingFeeRequired" class="bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl p-3 border border-ex-gray3 dark:border-dark-ex-gray2">
                    <div class="flex items-center gap-2">
                        <Icon name="info-circle" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                        <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                            {{ t('transaction.shippingPopup.shippingCostOptional') }}
                        </p>
                    </div>
                </div>

                <PriceInput
                    v-model="manualShippingCost"
                    :label="t('transaction.shippingPopup.shippingCostLabel')"
                    :placeholder="t('transaction.shippingPopup.shippingCostPlaceholder')"
                    :required="isShippingFeeRequired"
                />

                <!-- Payer Selection -->
                <div class="space-y-3">
                    <h4 class="font-semibold text-ex-black1 dark:text-dark-ex-black1">
                        {{ t('transaction.shippingPopup.whoPaysShipping') }}
                    </h4>
                    <div class="flex gap-4 bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl p-1">
                        <button
                            class="flex-1 py-3 rounded-xl text-center font-medium transition-all"
                            :class="payer === 'buyer' ? 'bg-ex-black1 dark:bg-dark-ex-success text-white' : 'text-ex-gray4 dark:text-dark-ex-gray5'"
                            @click="payer = 'buyer'"
                        >
                            {{ buyerButtonText }}
                        </button>
                        <button
                            class="flex-1 py-3 rounded-xl text-center font-medium transition-all"
                            :class="payer === 'seller' ? 'bg-ex-black1 dark:bg-dark-ex-success text-white' : 'text-ex-gray4 dark:text-dark-ex-gray5'"
                            @click="payer = 'seller'"
                        >
                            {{ sellerButtonText }}
                        </button>
                    </div>
                </div>

                <!-- Time to Post Selection -->
                <div class="space-y-3">
                    <h4 class="font-semibold text-ex-black1 dark:text-dark-ex-black1">
                        {{ t('transaction.shippingPopup.shippingDeliveryTime') }}
                    </h4>
                    <div class="flex gap-3">
                        <div class="flex-1">
                            <Dropdown
                                v-model="timeToPostUnit"
                                :label="t('transaction.shippingPopup.timeUnit')"
                                :options="[
                                    { value: 'h', label: t('transaction.shippingPopup.hours') },
                                    { value: 'd', label: t('transaction.shippingPopup.days') },
                                    { value: 'w', label: t('transaction.shippingPopup.weeks') }
                                ]"
                                required
                            />
                        </div>
                        <div class="flex-1">
                            <TextInput
                                v-model="timeToPostValue"
                                type="number"
                                :label="t('transaction.shippingPopup.timeValue')"
                                :placeholder="t('transaction.shippingPopup.timeValuePlaceholder')"
                                min="1"
                                required
                            />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="flex gap-4 pt-6">
                <button
                    v-if="currentStep > 1"
                    @click="previousStep"
                    class="flex-1 bg-ex-gray2 dark:bg-dark-ex-gray1 text-ex-black1 dark:text-dark-ex-black1 font-bold rounded-xl py-4 flex items-center justify-center gap-2"
                >
                    <Icon name="arrow-left" size="xl" />
                    {{ t('transaction.shippingPopup.previous') }}
                </button>

                <button
                    v-if="currentStep < totalSteps"
                    @click="nextStep"
                    class="flex-1 bg-ex-success dark:bg-dark-ex-success text-white font-bold rounded-xl py-4 flex items-center justify-center gap-2"
                    :disabled="!canProceedToNext"
                    :class="{ 'opacity-50 cursor-not-allowed': !canProceedToNext }"
                >
                    {{ t('transaction.shippingPopup.next') }}
                    <Icon name="arrow-right-1" size="xl" />
                </button>

                <button
                    v-if="currentStep === totalSteps"
                    @click="save"
                    class="flex-1 bg-ex-success dark:bg-dark-ex-success text-white font-bold rounded-xl py-4 flex items-center justify-center gap-2"
                    :disabled="!canProceedToNext"
                    :class="{ 'opacity-50 cursor-not-allowed': !canProceedToNext }"
                >
                    {{ t('transaction.shippingPopup.done') }}
                </button>
            </div>
        </div>

        <!-- Parcel Machine Selection Popup -->
        <ParcelMachineSelectionPopup
            :show="showParcelMachinePopup"
            :shipping-company-id="selectedProvider?.id"
            :country-id="selectedCountry"
            @close="showParcelMachinePopup = false"
            @save="handleParcelMachineSelect"
        />

        <!-- Delivery Address Popup -->
        <DeliveryAddressPopup
            :show="showAddressPopup"
            :initial-data="{ address: selectedAddress }"
            :role="props.role"
            :parties-id="props.role === 'buyer' ? props.partiesData.buyer?.id : props.partiesData.seller?.id"
            :buyer-id="props.partiesData.buyer?.id"
            :is-current-user-buyer="props.role === 'buyer'"
            :countries="props.countries"
            :parcel-machine="null"
            @close="showAddressPopup = false"
            @save="handleAddressSelect"
        />
    </BaseModal>
</template>
