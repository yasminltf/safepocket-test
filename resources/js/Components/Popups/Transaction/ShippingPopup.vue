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
import CountrySelectionPopup from './CountrySelectionPopup.vue';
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
    },
    transactionType: {
        type: String,
        default: 'product'
    },
    isBuyerJoining: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['close', 'save']);

// Step management
const currentStep = ref(1);
const totalSteps = ref(4);

// Data
const selectedCountry = ref(null);
const selectedProvider = ref(null);
const selectedPackageSize = ref(null);
const selectedParcelMachine = ref(null);
const selectedAddress = ref(null);
const manualShippingCost = ref('');
const payer = ref('buyer');
const timeToPostUnit = ref('d');
const timeToPostValue = ref(2);
const shippingTBD = ref(false);

// API data
const providers = ref([]);
const packageSizes = ref([]);
const isLoading = ref(false);
const localCountries = ref([]);

// Modal states
const showParcelMachinePopup = ref(false);
const showAddressPopup = ref(false);
const showCountryPopup = ref(false);

// Computed properties
const buyerButtonText = computed(() => {
    return props.role === 'buyer' ? t('transaction.shippingPopup.buyer') + ' (Me)' : t('transaction.shippingPopup.buyer');
});

const sellerButtonText = computed(() => {
    return props.role === 'seller' ? t('transaction.shippingPopup.seller') + ' (Me)' : t('transaction.shippingPopup.seller');
});

// Check if TBD option should be shown (both buyer and seller in public product transactions)
const showShippingTBDOption = computed(() => {
    return props.partiesData?.isPublic === true && 
           props.transactionType === 'product' &&
           !props.isBuyerJoining; // Don't show TBD option when buyer is joining to fill in TBD shipping
});

// Countries - use props if available, otherwise use local
const countriesList = computed(() => {
    return props.countries && props.countries.length > 0 ? props.countries : localCountries.value;
});

// Selected country name for display
const selectedCountryName = computed(() => {
    if (!selectedCountry.value) return '';
    const country = countriesList.value.find(c => c.value === selectedCountry.value);
    return country ? country.label : '';
});

// Open country selection popup
const openCountryPopup = () => {
    showCountryPopup.value = true;
};

// Handle country selection from popup
const handleCountrySelect = (data) => {
    selectedCountry.value = data.country;
    showCountryPopup.value = false;
};

// Fetch countries from API
const fetchCountries = async () => {
    try {
        const response = await axios.get('/api/shipping/countries/active');
        if (response.data && response.data.countries && Array.isArray(response.data.countries)) {
            localCountries.value = response.data.countries;
        }
    } catch (error) {
        console.error('Error fetching countries:', error);
    }
};

const canProceedToNext = computed(() => {
    let result = false;
    switch (currentStep.value) {
        case 1:
            // For public product transactions, allow proceeding if TBD is selected (even without country)
            if (showShippingTBDOption.value && shippingTBD.value) {
                result = true;
            } else {
                result = selectedCountry.value;
            }
            break;
        case 2:
            result = selectedProvider.value && (packageSizes.value.length === 0 || selectedPackageSize.value);
            break;
        case 3:
            // If provider requires address, user must select address (unless seller is creating transaction)
            if (selectedProvider.value?.requires_address) {
                result = selectedAddress.value || props.role === 'seller';
            } else {
                // If provider doesn't require address, user must select parcel machine
                result = selectedParcelMachine.value;
            }
            break;
        case 4:
            // If TBD is selected, only require payer and timeToPost
            if (shippingTBD.value) {
                result = timeToPostValue.value && timeToPostUnit.value;
            } else {
                // If shipping fee is not required, allow empty or 0 value
                if (selectedProvider.value && !selectedProvider.value.shipping_fee_required) {
                    result = (manualShippingCost.value === '' || parseFloat(manualShippingCost.value) >= 0) && timeToPostValue.value && timeToPostUnit.value;
                } else {
                    result = manualShippingCost.value && parseFloat(manualShippingCost.value) >= 0 && timeToPostValue.value && timeToPostUnit.value;
                }
            }
            break;
        default:
            result = false;
    }

    return result;
});

const stepTitle = computed(() => {
    switch (currentStep.value) {
        case 1: return t('transaction.shippingPopup.step1Title');
        case 2: return t('transaction.shippingPopup.step2Title');
        case 3: return t('transaction.shippingPopup.step4Title');
        case 4: return t('transaction.shippingPopup.step5Title');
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

const selectPackageSize = (packageSizeId) => {
    selectedPackageSize.value = packageSizeId;
};

const nextStep = () => {
    if (canProceedToNext.value && currentStep.value < totalSteps.value) {
        // If TBD is selected on step 1, jump directly to step 4
        if (currentStep.value === 1 && shippingTBD.value) {
            currentStep.value = 4;
        } else {
            currentStep.value++;
        }
    }
};

const previousStep = () => {
    if (currentStep.value > 1) {
        // If on step 4 and TBD is selected, jump back to step 1
        if (currentStep.value === 4 && shippingTBD.value) {
            currentStep.value = 1;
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

    // Find the full package size object from the selected ID
    // Note: selectedPackageSize.value comes from dropdown as string, so we need to convert for comparison
    const packageSizeObject = selectedPackageSize.value
        ? packageSizes.value.find(size => size.id == selectedPackageSize.value) || null
        : null;

    emit('save', {
        payer: payer.value,
        timeToPost: timeToPost,
        provider: shippingTBD.value ? null : selectedProvider.value,
        packageSize: shippingTBD.value ? null : packageSizeObject,
        parcelMachine: shippingTBD.value ? null : selectedParcelMachine.value,
        address: shippingTBD.value ? null : selectedAddress.value,
        manualCost: shippingTBD.value ? 0 : parseFloat(manualShippingCost.value),
        buyerCountry: shippingTBD.value ? null : selectedCountry.value,
        shippingTBD: shippingTBD.value
    });
    emit('close');
};

const resetForm = () => {
    currentStep.value = 1;
    selectedCountry.value = null;
    selectedProvider.value = null;
    selectedPackageSize.value = null;
    selectedParcelMachine.value = null;
    selectedAddress.value = null;
    manualShippingCost.value = '';
    payer.value = 'buyer';
    timeToPostUnit.value = 'd';
    timeToPostValue.value = 2;
    shippingTBD.value = false;
    providers.value = [];
    packageSizes.value = [];
};

// Watchers
watch(() => props.show, async (newValue) => {
    if (newValue) {
        resetForm();
        
        // Fetch countries if not provided via props
        if (!props.countries || props.countries.length === 0) {
            await fetchCountries();
        }
        
        // Initialize from props if available
        if (props.initialData) {
            payer.value = props.initialData.payer || 'buyer';

            // Initialize time to post
            if (props.initialData.timeToPost) {
                const match = props.initialData.timeToPost.match(/^(\d+)([hdw])$/);
                if (match) {
                    timeToPostValue.value = parseInt(match[1]);
                    timeToPostUnit.value = match[2];
                } else {
                    // If timeToPost format is invalid, use default 2 days
                    timeToPostValue.value = 2;
                    timeToPostUnit.value = 'd';
                }
            } else {
                // If no timeToPost provided, use default 2 days
                timeToPostValue.value = 2;
                timeToPostUnit.value = 'd';
            }

            // Initialize buyer country first (needed for loading providers)
            if (props.initialData.buyerCountry) {
                selectedCountry.value = props.initialData.buyerCountry;
            }

            // Initialize provider
            if (props.initialData.provider) {
                selectedProvider.value = props.initialData.provider;
            }

            // Initialize package size
            if (props.initialData.packageSize) {
                selectedPackageSize.value = props.initialData.packageSize?.id || props.initialData.packageSize;
            }

            // Initialize parcel machine or address
            if (props.initialData.parcelMachine) {
                selectedParcelMachine.value = props.initialData.parcelMachine;
            }
            if (props.initialData.address) {
                selectedAddress.value = props.initialData.address;
            }

            // Initialize manual cost (can be 0, so check for undefined)
            if (props.initialData.manualCost !== undefined && props.initialData.manualCost !== null) {
                manualShippingCost.value = props.initialData.manualCost.toString();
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
        :biggerHeight="true"
    >
        <div class="space-y-2 pb-20">
            <!-- Step Progress -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-medium text-ex-gray4 dark:text-dark-ex-gray5">
                        {{ t('transaction.shippingPopup.step') }} {{ currentStep }} {{ t('transaction.shippingPopup.of') }} {{ totalSteps }}
                    </span>
                </div>
                <div class="flex gap-1">
                    <div v-for="step in totalSteps" :key="step"
                         class="w-1.5 h-1.5 rounded-full"
                         :class="step <= currentStep ? 'bg-ex-success dark:bg-dark-ex-success' : 'bg-ex-gray2 dark:bg-dark-ex-gray2'">
                    </div>
                </div>
            </div>

            <!-- Step 1: Select Country -->
            <div v-if="currentStep === 1" class="space-y-3">
                <div class="text-center py-3">
                    <Icon name="Location-3" size="3xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-3" />
                    <h3 class="text-base font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                        {{ t('transaction.shippingPopup.selectBuyerCountry') }}
                    </h3>
                    <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                        {{ t('transaction.shippingPopup.selectBuyerCountryDescription') }}
                    </p>
                </div>

                <!-- Country Selection Button -->
                <div 
                    @click="openCountryPopup"
                    class="w-full bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border-2 transition-all"
                    :class="{
                        'border-ex-success dark:border-dark-ex-success': selectedCountry,
                        'border-ex-gray2 dark:border-dark-ex-gray2 hover:border-ex-gray3 dark:hover:border-dark-ex-gray3': !selectedCountry
                    }"
                >
                    <div class="flex items-center gap-3">
                        <Icon name="Location-3" size="xl" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                        <div class="flex-1">
                            <div v-if="selectedCountry" class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                {{ selectedCountryName }}
                            </div>
                            <div v-else class="text-ex-gray4 dark:text-dark-ex-gray5">
                                {{ t('transaction.shippingPopup.countryPlaceholder') }}
                            </div>
                        </div>
                        <Icon v-if="selectedCountry" name="Tick-Square" size="xl" class="text-ex-success dark:text-dark-ex-success" />
                        <Icon v-else name="arrow-right-1" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                    </div>
                </div>

                <!-- TBD Shipping Option for Public Product Transactions -->
                <div v-if="showShippingTBDOption" class="mt-4 bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 border border-ex-gray2 dark:border-dark-ex-gray2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input 
                            type="checkbox" 
                            v-model="shippingTBD"
                            class="w-5 h-5 rounded border-ex-gray3 dark:border-dark-ex-gray3 text-ex-success dark:text-dark-ex-success focus:ring-ex-success dark:focus:ring-dark-ex-success"
                        />
                        <div class="flex-1">
                            <div class="text-sm font-medium text-ex-black1 dark:text-dark-ex-black1">
                                {{ t('transaction.shippingPopup.shippingTBD') }}
                            </div>
                            <div class="text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                                {{ t('transaction.shippingPopup.shippingTBDDescription') }}
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Step 2: Select Shipping Company -->
            <div v-if="currentStep === 2" class="space-y-4">
                <div class="text-center">
                    <Icon name="truck-time" size="3xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-3" />
                    <h3 class="text-base font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-1">
                        {{ t('transaction.shippingPopup.selectShippingCompany') }}
                    </h3>
                    <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                        {{ t('transaction.shippingPopup.selectShippingCompanyDescription') }}
                    </p>
                </div>

                <div v-if="isLoading" class="flex justify-center py-6">
                    <div class="w-6 h-6 border-4 border-ex-success dark:border-dark-ex-success border-t-transparent rounded-full animate-spin"></div>
                </div>

                <div v-else-if="providers.length === 0" class="text-center py-6">
                    <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                        {{ t('transaction.shippingPopup.noShippingCompanies') }}
                    </p>
                </div>

                <div v-else class="space-y-2">
                    <div v-for="provider in providers" :key="provider.id"
                         class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl border-2 transition-all"
                         :class="{
                             'border-ex-success dark:border-dark-ex-success': selectedProvider?.id === provider.id,
                             'border-ex-gray2 dark:border-dark-ex-gray2 hover:border-ex-gray3 dark:hover:border-dark-ex-gray3': selectedProvider?.id !== provider.id
                         }"
                    >
                        <!-- Provider Selection -->
                        <div class="p-3 cursor-pointer" @click="selectProvider(provider)">
                            <div class="flex items-center gap-3">
                                <div class="w-5 h-5 flex items-center justify-center"
                                    :class="selectedProvider?.id === provider.id ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray5'"
                                >
                                    <Icon name="Tick-Square" size="lg" />
                                </div>
                                <img v-if="provider.logo_url" :src="provider.logo_url" :alt="provider.name" class="w-8 h-8 object-contain"/>
                                <div v-else class="w-8 h-8 bg-ex-gray2 dark:bg-dark-ex-gray1 rounded flex items-center justify-center">
                                    <Icon name="truck-time" size="sm" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-base font-semibold text-ex-black1 dark:text-dark-ex-black1">{{ provider.name }}</h4>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                        {{ provider.requires_address ? t('transaction.shippingPopup.requiresAddress') : t('transaction.shippingPopup.parcelMachine') }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Package Size Selection (if provider is selected and has package sizes) -->
                        <div v-if="selectedProvider?.id === provider.id && packageSizes.length > 0" class="px-3 pb-3 border-t border-ex-gray2 dark:border-dark-ex-gray2" @click.stop>
                            <div class="pt-3 space-y-2">
                                <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                    {{ t('transaction.shippingPopup.selectPackageSizeDescription') }}
                                </p>
                                <Dropdown
                                    v-model="selectedPackageSize"
                                    :options="packageSizes.map(size => ({ value: size.id, label: size.name }))"
                                    :placeholder="t('transaction.shippingPopup.packageSizePlaceholder')"
                                    :label="t('transaction.shippingPopup.packageSizeLabel')"
                                    icon="box-tick"
                                    :required="packageSizes.length > 0"
                                />
                            </div>
                        </div>
                    </div>
                </div>

            </div>


            <!-- Step 3: Select Address or Parcel Machine -->
            <div v-if="currentStep === 3" class="space-y-3">
                <div v-if="selectedProvider?.requires_address" class="text-center py-3">
                    <Icon name="Location-3" size="3xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-3" />
                    <h3 class="text-base font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                        {{ t('transaction.shippingPopup.addressRequired') }}
                    </h3>
                    <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5 mb-4">
                        {{ t('transaction.shippingPopup.addressRequiredDescription') }}
                    </p>

                    <!-- Show selected address if one is selected -->
                    <div v-if="selectedAddress" class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-3 border border-ex-success dark:border-dark-ex-success mb-3">
                        <div class="flex items-center gap-3">
                            <Icon name="Tick-Square" size="lg" class="text-ex-success dark:text-dark-ex-success" />
                            <div class="flex-1">
                                <h4 class="text-sm font-semibold text-ex-black1 dark:text-dark-ex-black1">{{ selectedAddress.title }}</h4>
                                <p class="text-xs text-ex-gray4 dark:text-dark-ex-gray5">{{ selectedAddress.street_line }}</p>
                            </div>
                            <button @click="openAddressSelection" class="text-ex-success dark:text-dark-ex-success">
                                <Icon name="Edit-Square-3" size="sm" />
                            </button>
                        </div>
                    </div>

                    <!-- Show select address button if no address selected -->
                    <button v-else @click="openAddressSelection"
                            class="w-full bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl p-3 flex items-center gap-3 border-2 border-dashed border-ex-gray3 dark:border-dark-ex-gray2 hover:border-ex-success dark:hover:border-dark-ex-success transition-all">
                        <Icon name="Location-3" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                        <div class="flex-1 text-left">
                            <div class="text-ex-black1 dark:text-dark-ex-black1 font-semibold text-sm">
                                {{ t('transaction.shippingPopup.selectAddress') }}
                            </div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-xs">
                                {{ t('transaction.shippingPopup.selectAddressDescription') }}
                            </div>
                        </div>
                        <Icon name="Plus-Square" size="lg" class="text-ex-success dark:text-dark-ex-success" />
                    </button>

                    <!-- Info banner for seller when address is required but not selected -->
                    <div v-if="!selectedAddress && props.role === 'seller'" class="bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl p-3 border border-ex-gray3 dark:border-dark-ex-gray2 mt-3">
                        <div class="flex items-center gap-2">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon name="info-circle" size="sm" />
                            </div>
                            <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                {{ t('transaction.shippingPopup.addressWillBeCollectedAtConfirmation') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div v-else>
                    <div class="text-center py-3">
                        <Icon name="Location-3" size="3xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-3" />
                        <h3 class="text-base font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                            {{ t('transaction.shippingPopup.selectParcelMachine') }}
                        </h3>
                        <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                            {{ t('transaction.shippingPopup.selectParcelMachineDescription') }}
                        </p>
                    </div>

                    <div v-if="selectedParcelMachine" class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-3 border border-ex-success dark:border-dark-ex-success">
                        <div class="flex items-center gap-3">
                            <Icon name="Tick-Square" size="lg" class="text-ex-success dark:text-dark-ex-success" />
                            <div class="flex-1">
                                <h4 class="text-sm font-semibold text-ex-black1 dark:text-dark-ex-black1">{{ selectedParcelMachine.name }}</h4>
                                <p class="text-xs text-ex-gray4 dark:text-dark-ex-gray5">{{ selectedParcelMachine.address }}</p>
                                <p class="text-xs text-ex-gray5 dark:text-dark-ex-gray5">{{ selectedParcelMachine.city }}</p>
                            </div>
                            <button @click="openParcelMachinePopup" class="text-ex-success dark:text-dark-ex-success">
                                <Icon name="Edit-Square-3" size="sm" />
                            </button>
                        </div>
                    </div>

                    <button v-else @click="openParcelMachinePopup"
                            class="w-full bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl p-3 flex items-center gap-3 border-2 border-dashed border-ex-gray3 dark:border-dark-ex-gray2 hover:border-ex-success dark:hover:border-dark-ex-success transition-all">
                        <Icon name="Location-3" size="lg" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                        <div class="flex-1 text-left">
                            <div class="text-ex-black1 dark:text-dark-ex-black1 font-semibold text-sm">
                                {{ t('transaction.shippingPopup.selectParcelMachine') }}
                            </div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-xs">
                                {{ t('transaction.shippingPopup.selectParcelMachineDescription') }}
                            </div>
                        </div>
                        <Icon name="Plus-Square" size="lg" class="text-ex-success dark:text-dark-ex-success" />
                    </button>
                </div>
            </div>

            <!-- Step 4: Enter Manual Shipping Cost -->
            <div v-if="currentStep === 4" class="space-y-8">
                <div class="text-center">
                    <Icon :name="shippingTBD ? 'clock' : 'money'" size="3xl" class="text-ex-gray4 dark:text-dark-ex-gray5 mb-3" />
                    <h3 class="text-base font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                        {{ shippingTBD ? t('transaction.shippingPopup.finalizeShippingDetails') : t('transaction.shippingPopup.enterShippingCost') }}
                    </h3>
                    <p class="text-base text-ex-gray4 dark:text-dark-ex-gray5">
                        {{ shippingTBD ? t('transaction.shippingPopup.finalizeShippingDetailsDescription') : t('transaction.shippingPopup.enterShippingCostDescription') }}
                    </p>
                </div>

                <!-- Optional shipping cost text -->
                <div v-if="!shippingTBD && !isShippingFeeRequired" class="bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl p-3 border border-ex-gray3 dark:border-dark-ex-gray2">
                    <div class="flex items-center gap-2">
                        <Icon name="info-circle" size="sm" class="text-ex-gray4 dark:text-dark-ex-gray5" />
                        <p class="text-base text-ex-gray4 dark:text-dark-ex-gray5">
                            {{ t('transaction.shippingPopup.shippingCostOptional') }}
                        </p>
                    </div>
                </div>

                <!-- Show shipping cost input only when NOT TBD -->
                <TextInput
                    v-if="!shippingTBD"
                    v-model="manualShippingCost"
                    type="number"
                    step="0.01"
                    icon="euro"
                    :label="t('transaction.shippingPopup.shippingCostLabel')"
                    :placeholder="t('transaction.shippingPopup.shippingCostPlaceholder')"
                    :required="isShippingFeeRequired"
                />

                <!-- Payer Selection -->
                <div class="space-y-2">
                    <h4 class="text-base font-semibold text-ex-black1 dark:text-dark-ex-black1">
                        {{ t('transaction.shippingPopup.whoPaysShipping') }}
                    </h4>
                    <div class="flex gap-3 bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl p-1">
                        <button
                            class="flex-1 py-2 rounded-xl text-center font-medium transition-all text-sm"
                            :class="payer === 'buyer' ? 'bg-ex-black1 dark:bg-dark-ex-success text-white' : 'text-ex-gray4 dark:text-dark-ex-gray5'"
                            @click="payer = 'buyer'"
                        >
                            {{ buyerButtonText }}
                        </button>
                        <button
                            class="flex-1 py-2 rounded-xl text-center font-medium transition-all text-sm"
                            :class="payer === 'seller' ? 'bg-ex-black1 dark:bg-dark-ex-success text-white' : 'text-ex-gray4 dark:text-dark-ex-gray5'"
                            @click="payer = 'seller'"
                        >
                            {{ sellerButtonText }}
                        </button>
                    </div>
                </div>

                <!-- Time to Post Selection -->
                <div class="space-y-4 pb-5">
                    <h4 class="text-base font-semibold text-ex-black1 dark:text-dark-ex-black1">
                        {{ t('transaction.shippingPopup.shippingDeliveryTime') }}
                    </h4>
                    <div class="flex gap-2">
                        <div class="flex-1">
                            <Dropdown
                                v-model="timeToPostUnit"
                                :label="t('transaction.shippingPopup.timeUnit')"
                                icon="clock"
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
            <div class="flex gap-3 bottom-0 left-0 right-0 absolute p-2 bg-white dark:bg-dark-ex-white border-t border-ex-gray2 dark:border-dark-ex-gray2">
                <button
                    v-if="currentStep > 1"
                    @click="previousStep"
                    class="flex-1 bg-ex-gray2 dark:bg-dark-ex-gray1 text-ex-black1 dark:text-dark-ex-black1 font-bold rounded-xl py-3 flex items-center justify-center gap-2 text-sm"
                >
                    <Icon name="arrow-left" size="sm" />
                    {{ t('transaction.shippingPopup.previous') }}
                </button>

                <button
                    v-if="currentStep < totalSteps"
                    @click="nextStep"
                    class="flex-1 bg-ex-success dark:bg-dark-ex-success text-white font-bold rounded-xl py-3 flex items-center justify-center gap-2 text-sm"
                    :disabled="!canProceedToNext"
                    :class="{ 'opacity-50 cursor-not-allowed': !canProceedToNext }"
                >
                    {{ t('transaction.shippingPopup.next') }}
                    <Icon name="arrow-right-1" size="sm" />
                </button>

                <button
                    v-if="currentStep === totalSteps"
                    @click="save"
                    class="flex-1 bg-ex-success dark:bg-dark-ex-success text-white font-bold rounded-xl py-3 flex items-center justify-center gap-2 text-sm"
                    :disabled="!canProceedToNext"
                    :class="{ 'opacity-50 cursor-not-allowed': !canProceedToNext }"
                >
                    {{ t('transaction.shippingPopup.done') }}
                </button>
            </div>
        </div>

        <!-- Parcel Machine Selection Popup -->
        <ParcelMachineSelectionPopup
            v-if="selectedProvider?.id && selectedCountry"
            :show="showParcelMachinePopup"
            :shipping-company-id="selectedProvider.id"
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

        <!-- Country Selection Popup -->
        <CountrySelectionPopup
            :show="showCountryPopup"
            :countries="countriesList"
            :initial-country="selectedCountry"
            @close="showCountryPopup = false"
            @save="handleCountrySelect"
        />
    </BaseModal>
</template>
