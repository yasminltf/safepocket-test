<script setup>
import { ref, computed, watch, defineProps } from 'vue';
import Icon from '@/Components/Icon.vue';
import CategoryModal from '@/Components/Modals/CategoryModal.vue';
import AddBuyerModal from '@/Components/Modals/AddBuyerModal.vue';
import TextInput from '@/Components/TextInput.vue';
import ProfileLayoutWithTabs from '@/Layouts/ProfileLayoutWithTabs.vue';
import ShippingPopup from '@/Components/Popups/Transaction/ShippingPopup.vue';
import TimeToConfirmPopup from '@/Components/Popups/Transaction/TimeToConfirmPopup.vue';
import PaymentDeadlinePopup from '@/Components/Popups/Transaction/PaymentDeadlinePopup.vue';
import DescriptionPopup from '@/Components/Popups/Transaction/DescriptionPopup.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import { useI18n } from 'vue-i18n';
import ToastService from '@/Services/ToastService';

const { t } = useI18n();

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    },
    user: Object,
    countries: Array,
    activeTab: {
        type: String,
        default: 'product'
    }
});

const tabs = [
    { id: 'product', name: t('transaction.tabs.product'), icon: 'box-tick' },
    { id: 'parties', name: t('transaction.tabs.parties'), icon: 'profile-2user' },
    { id: 'delivery', name: t('transaction.tabs.delivery'), icon: 'truck-time' }
];

const activeTab = ref(props.activeTab);

// Initialize with existing transaction data
const productData = ref({
    categoryName: props.transaction.product?.category || '',
    categoryId: props.transaction.product?.category_id || '',
    title: props.transaction.product?.name || '',
    productLink: props.transaction.product?.fullUrl || '',
    price: props.transaction.price || '',
    condition: props.transaction.product?.condition || 'used'
});

const partiesData = ref({
    role: props.transaction.buyer?.isMe ? 'buyer' : 'seller',
    buyer: props.transaction.buyer || null,
    seller: props.transaction.seller || null,
    isPublic: props.transaction.type === 'public'
});

// Parse description and files from transaction product description
const parseDescriptionAndFiles = (productDescription) => {
    if (!productDescription) return { description: '', files: [] };
    
    try {
        // Check if there are files in the description
        const filesMatch = productDescription.match(/Files: (\[.*\])/);
        if (filesMatch) {
            const files = JSON.parse(filesMatch[1]);
            const description = productDescription.replace(/\s*Files: (\[.*\])/, '').trim();
            return { description, files };
        } else {
            return { description: productDescription, files: [] };
        }
    } catch (error) {
        console.error('Error parsing description and files:', error);
        return { description: productDescription, files: [] };
    }
};

const { description: parsedDescription, files: parsedFiles } = parseDescriptionAndFiles(props.transaction.product?.description);

// Prepare address object from delivery_details if it exists
const prepareAddressData = () => {
    const details = props.transaction.delivery_details;
    if (!details) return null;
    
    return {
        title: details.address_title,
        recipient_name: details.recipient_name,
        recipient_phone: details.recipient_phone,
        street_line: details.street_line,
        city: details.city,
        state: details.state,
        zip_code: details.zip_code,
        country: details.country
    };
};

const deliveryData = ref({
    shipping: {
        payer: props.transaction.delivery_details?.shipping_cost_on || props.transaction.shipping_cost_on || 'buyer',
        timeToPost: props.transaction.delivery_details?.shipping_time_hours ? `${props.transaction.delivery_details.shipping_time_hours}h` : '2h',
        provider: props.transaction.delivery_details?.shipping_company || props.transaction.shipping_company || null,
        packageSize: props.transaction.shipping_package_size || null,
        parcelMachine: props.transaction.parcel_machine || null,
        address: prepareAddressData(),
        manualCost: props.transaction.manual_shipping_cost || 0,
        buyerCountry: props.transaction.buyer_country?.id || null
    },
    timeToConfirm: props.transaction.confirmation_deadline || null,
    paymentDeadline: props.transaction.payment_deadline || null,
    description: parsedDescription,
    files: parsedFiles
});

// Handle tab changes
const handleTabChange = (tabId) => {
    activeTab.value = tabId;
    router.get(route('transaction.edit', props.transaction.reference_code), { tab: tabId }, { preserveState: true, replace: true });
};

// Check if chat is allowed for this transaction status
const canChat = computed(() => {
    // Chat is disabled for expired, closed, canceled, and refunded transactions
    const disabledStatuses = ['expired', 'closed', 'canceled', 'refunded'];
    return !disabledStatuses.includes(props.transaction.status);
});

// Watch for tab changes and update the URL
watch(activeTab, (newTab) => {
    router.get(route('transaction.edit', props.transaction.reference_code), { tab: newTab }, { preserveState: true, replace: true });
});

const isLoading = ref(false);
const errorMessage = ref('');
const showSuccessModal = ref(false);

const updateTransaction = async () => {
    try {
        isLoading.value = true;
        errorMessage.value = '';

            // Prepare the transaction data
        const transactionData = {
            product: {
                categoryId: productData.value.categoryId,
                title: productData.value.title,
                productLink: productData.value.productLink,
                price: productData.value.price,
                condition: productData.value.condition
            },
            parties: {
                role: partiesData.value.role,
                buyer: partiesData.value.buyer ? { id: partiesData.value.buyer.id } : null,
                seller: partiesData.value.seller ? { id: partiesData.value.seller.id } : null,
                isPublic: partiesData.value.isPublic
            },
            delivery: {
                shipping: {
                    payer: deliveryData.value.shipping.payer,
                    timeToPost: deliveryData.value.shipping.timeToPost,
                    provider: deliveryData.value.shipping.provider ? { id: deliveryData.value.shipping.provider.id } : null,
                    packageSize: deliveryData.value.shipping.packageSize,
                    parcelMachine: deliveryData.value.shipping.parcelMachine,
                    address: deliveryData.value.shipping.address,
                    manualCost: deliveryData.value.shipping.manualCost,
                    buyerCountry: deliveryData.value.shipping.buyerCountry
                },
                timeToConfirm: deliveryData.value.timeToConfirm,
                paymentDeadline: deliveryData.value.paymentDeadline,
                description: deliveryData.value.description
            }
        };

        let requestData;
        let headers = {};

        // Check if there are new files to upload (files that are File objects, not existing file metadata)
        const newFiles = deliveryData.value.files.filter(file => file instanceof File);
        
        if (newFiles.length > 0) {
            // Use FormData for file uploads
            requestData = new FormData();
            
            // Append all non-file data as JSON strings
            requestData.append('product', JSON.stringify(transactionData.product));
            requestData.append('parties', JSON.stringify(transactionData.parties));
            requestData.append('delivery', JSON.stringify({
                ...transactionData.delivery,
                files: [] // Remove files from delivery data as they'll be sent separately
            }));
            requestData.append('_method', 'PUT');
            
            // Append only new files
            newFiles.forEach((file, index) => {
                requestData.append('files[]', file);
            });

            // Don't set Content-Type header for FormData, let axios handle it
        } else {
            // No new files, use regular JSON
            requestData = transactionData;
            headers['Content-Type'] = 'application/json';
        }

        // Submit the transaction data to the backend
        const response = await axios.put(route('transaction.update', props.transaction.reference_code), requestData, { headers });
        if (response.data.success) {
            // Show success modal
            showSuccessModal.value = true;
        } else {
            ToastService.error(response.data.message || 'Failed to update transaction', {
                title: 'Error',
                duration: 5000
            });
        }
    } catch (error) {
        console.error('Transaction update error:', error);
        
        // Handle validation errors
        if (error.response?.status === 422) {
            const validationErrors = error.response.data.errors;
            if (validationErrors) {
                // Show each validation error as a toast
                Object.keys(validationErrors).forEach(field => {
                    validationErrors[field].forEach(message => {
                        // Clean up field names for better user experience
                        let cleanMessage = message;
                        
                        // Replace common field path patterns with user-friendly names
                        const fieldMappings = {
                            'product.product link': t('transaction.create.product.link'),
                            'product.title': t('transaction.create.product.title'),
                            'product.price': t('transaction.create.product.price'),
                            'product.category id': t('transaction.create.product.category'),
                            'parties.role': t('transaction.create.parties.myRole'),
                            'parties.buyer': t('transaction.create.parties.buyer'),
                            'parties.seller': t('transaction.create.parties.seller'),
                            'delivery.address': t('transaction.create.delivery.deliveryAddress'),
                            'delivery.shipping': t('transaction.create.delivery.shipping'),
                            'delivery.time to confirm': t('transaction.create.delivery.timeToConfirm'),
                            'delivery.payment deadline': t('transaction.create.delivery.paymentDeadline'),
                            'delivery.description': t('transaction.create.delivery.description')
                        };
                        
                        // Apply field name mappings
                        Object.keys(fieldMappings).forEach(fieldPath => {
                            const fieldName = fieldMappings[fieldPath];
                            cleanMessage = cleanMessage.replace(
                                new RegExp(`The ${fieldPath.replace(/\./g, '\\.')} field`, 'gi'),
                                `The ${fieldName} field`
                            );
                            cleanMessage = cleanMessage.replace(
                                new RegExp(`${fieldPath.replace(/\./g, '\\.')} field`, 'gi'),
                                `${fieldName} field`
                            );
                        });
                        
                        ToastService.error(cleanMessage, {
                            title: 'Validation Error',
                            duration: 5000
                        });
                    });
                });
            } else {
                ToastService.error(error.response.data.message || 'Validation failed', {
                    title: 'Error',
                    duration: 5000
                });
            }
        } else {
            // Handle other errors
            const errorMessage = error.response?.data?.message || 'An error occurred while updating the transaction';
            ToastService.error(errorMessage, {
                title: 'Error',
                duration: 5000
            });
        }
        
        // Clear the old error message since we're using toasts now
        errorMessage.value = '';
    } finally {
        isLoading.value = false;
    }
};

const handleSuccessModalClose = () => {
    showSuccessModal.value = false;
    // Navigate back to transaction details
    router.visit(route('transaction.show', props.transaction.reference_code));
};

// Add modal states
const showCategoryModal = ref(false);
const showAddBuyerModal = ref(false);

// Add popup states
const showShippingPopup = ref(false);
const showTimeToConfirmPopup = ref(false);
const showPaymentDeadlinePopup = ref(false);
const showDescriptionPopup = ref(false);

// Add modal handlers
const handleCategorySelect = (data) => {
    productData.value.categoryName = data.categoryName;
    productData.value.categoryId = data.categoryId;
};

const handleBuyerSelect = (data) => {
    if (partiesData.value.role === 'buyer') {
        partiesData.value.seller = data.user;
    } else {
        partiesData.value.buyer = data.user;
    }
};

const handleShippingSelect = (data) => {
    deliveryData.value.shipping = {
        payer: data.payer || deliveryData.value.shipping.payer,
        timeToPost: data.timeToPost || deliveryData.value.shipping.timeToPost,
        provider: data.provider || deliveryData.value.shipping.provider,
        packageSize: data.packageSize || deliveryData.value.shipping.packageSize,
        parcelMachine: data.parcelMachine || null,
        address: data.address || null,
        manualCost: data.manualCost !== undefined ? data.manualCost : deliveryData.value.shipping.manualCost,
        buyerCountry: data.buyerCountry || deliveryData.value.shipping.buyerCountry
    };
    
    // Handle address or parcel machine selection (same logic as Create.vue)
    if (data.address) {
        deliveryData.value.shipping.address = data.address;
        deliveryData.value.shipping.parcelMachine = null;
    } else if (data.parcelMachine) {
        deliveryData.value.shipping.parcelMachine = data.parcelMachine;
        deliveryData.value.shipping.address = null;
    }
};

const handleTimeToConfirmSelect = (data) => {
    deliveryData.value.timeToConfirm = data.timeToConfirm;
};

const handlePaymentDeadlineSelect = (data) => {
    deliveryData.value.paymentDeadline = data.paymentDeadline;
};

const handleDescriptionSave = (data) => {
    deliveryData.value.description = data.description;
    deliveryData.value.files = data.files;
};

const formatPrice = () => {
    if (productData.value.price) {
        // Convert to number and fix to 2 decimal places
        const formattedPrice = Number(productData.value.price).toFixed(2);
        // Update the value only if it's different to avoid cursor jumping
        if (formattedPrice !== productData.value.price) {
            productData.value.price = formattedPrice;
        }
    }
};

// Buyer/Seller dropdown states
const showBuyerDropdown = ref(false);
const showSellerDropdown = ref(false);
</script>

<template>
    <ProfileLayoutWithTabs
        :title="t('transaction.edit.title')"
        :tabs="tabs"
        :active-tab="activeTab"
        :back-button-route="route('transaction.show', transaction.reference_code)"
        :clickable-tabs="true"
        @tab-change="handleTabChange"
    >
        <div class="space-y-4 p-4 bg-ex-gray1 dark:bg-dark-ex-gray1">
            <!-- Product Tab Content -->
            <div v-if="activeTab === 'product'" class="space-y-4">
                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showCategoryModal = true">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <Icon name="Category-3" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.product.category') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ productData.categoryName || t('transaction.create.product.categoryDescription') }}</div>
                            </div>
                        </div>
                        <div :class="productData.categoryName ? 'text-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>

                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-4">
                            <Icon name="Edit-Square-3" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.product.title') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ t('transaction.create.product.titleDescription') }}</div>
                            </div>
                        </div>
                        <div :class="productData.title ? 'text-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                    <TextInput
                        v-model="productData.title"
                        type="text"
                        label="Title"
                        placeholder="Enter product title"
                    />

                    <!-- Divider -->
                    <div class="h-[1px] bg-ex-gray2 dark:bg-dark-ex-gray2 my-4"></div>

                    <!-- Product Condition -->
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2">
                            <Icon name="box-tick" size="lg" class="text-ex-gray5 dark:text-dark-ex-gray5" />
                            <span class="text-ex-gray5 dark:text-dark-ex-gray5">{{ t('transaction.create.product.condition') }}</span>
                        </div>
                        <div class="flex gap-1 ml-auto bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-1">
                            <button
                                class="py-1 px-4 rounded-xl text-sm"
                                :class="productData.condition === 'new' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : 'text-ex-gray5 dark:text-dark-ex-gray5'"
                                @click="productData.condition = 'new'"
                            >
                                {{ t('transaction.create.product.new') }}
                            </button>
                            <button
                                class="py-1 px-4 rounded-xl text-sm"
                                :class="productData.condition === 'used' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : 'text-ex-gray5 dark:text-dark-ex-gray5'"
                                @click="productData.condition = 'used'"
                            >
                                {{ t('transaction.create.product.used') }}
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-4">
                            <Icon name="link-1" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.product.link') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ t('transaction.create.product.linkDescription') }}</div>
                            </div>
                        </div>
                        <div :class="productData.productLink ? 'text-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                    <TextInput
                        v-model="productData.productLink"
                        type="url"
                        label="Product Link"
                        placeholder="Enter product URL"
                    />
                </div>

                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-4">
                            <Icon name="money" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.product.price') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ t('transaction.create.product.priceDescription') }}</div>
                            </div>
                        </div>
                        <div :class="productData.price ? 'text-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                    <TextInput
                        v-model="productData.price"
                        type="number"
                        step="0.01"
                        icon="euro"
                        label="Price"
                        placeholder="Enter product price"
                    />
                </div>
            </div>

            <!-- Parties Tab Content -->
            <div v-if="activeTab === 'parties'" class="space-y-4">
                <!-- Buyer Section -->
                <div class="bg-ex-gray1 dark:bg-dark-ex-white p-4 rounded-xl">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="Edit-Square-3" size="lg" />
                        </div>
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                            {{ t('transaction.buyer') }}
                        </span>
                    </div>
                    <!-- divider -->
                    <div class="h-px bg-ex-gray3 dark:bg-dark-ex-gray3 my-3"></div>
                    
                    <div class="relative">
                        <div 
                            class="flex items-center justify-between cursor-pointer"
                            @click="showBuyerDropdown = !showBuyerDropdown"
                        >
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full border border-ex-gray3 dark:border-dark-ex-gray3 p-1 overflow-hidden">
                                    <img :src="partiesData.buyer?.avatar" :alt="partiesData.buyer?.name" class="w-full h-full rounded-full object-cover" />
                                </div>
                                <div>
                                    <div class="text-ex-white dark:text-dark-ex-black4 font-medium text-base">
                                        {{ partiesData.buyer?.name }}
                                    </div>
                                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                        {{ partiesData.buyer?.phone || partiesData.buyer?.username }}
                                    </div>
                                </div>
                            </div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon 
                                    :name="showBuyerDropdown ? 'chevron-up' : 'chevron-down'" 
                                    size="lg" 
                                />
                            </div>
                        </div>
                        
                        <!-- Buyer Actions Dropdown -->
                        <div v-if="showBuyerDropdown" class="mt-3 p-3 bg-ex-gray3 dark:bg-dark-ex-gray2 rounded-xl">
                            <button 
                                @click="showAddBuyerModal = true; showBuyerDropdown = false"
                                class="w-full text-left py-2 px-3 rounded-lg hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3 text-ex-white dark:text-dark-ex-black4"
                            >
                                {{ t('transaction.edit.changeBuyer') }}
                            </button>
                        </div>
                    </div>
                </div>
                    
                <!-- Seller Section -->
                <div class="bg-ex-gray1 dark:bg-dark-ex-white p-4 rounded-xl">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="flex items-center justify-center text-ex-gray4 dark:text-dark-ex-gray5">
                            <Icon name="Edit-Square-3" size="lg" />
                        </div>
                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-md">
                            {{ t('transaction.seller') }}
                        </span>
                    </div>
                    <!-- divider -->
                    <div class="h-px bg-ex-gray3 dark:bg-dark-ex-gray3 my-3"></div>
                    
                    <div class="relative">
                        <div 
                            class="flex items-center justify-between cursor-pointer"
                            @click="showSellerDropdown = !showSellerDropdown"
                        >
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full border border-ex-gray3 dark:border-dark-ex-gray3 p-1 overflow-hidden">
                                    <img :src="partiesData.seller?.avatar" :alt="partiesData.seller?.name" class="w-full h-full rounded-full object-cover" />
                                </div>
                                <div>
                                    <div class="text-ex-white dark:text-dark-ex-black4 font-medium text-base">
                                        {{ partiesData.seller?.name }}
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-ex-success dark:text-dark-ex-success text-sm">
                                            ID: {{ transaction.reference_code || transaction.id }}
                                        </span>
                                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">|</span>
                                        <span class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                            {{ partiesData.seller?.phone || partiesData.seller?.username }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon 
                                    :name="showSellerDropdown ? 'chevron-up' : 'chevron-down'" 
                                    size="lg" 
                                />
                            </div>
                        </div>
                        
                        <!-- Seller Actions Dropdown -->
                        <div v-if="showSellerDropdown" class="mt-3 p-3 bg-ex-gray3 dark:bg-dark-ex-gray2 rounded-xl">
                            <button 
                                @click="showAddBuyerModal = true; showSellerDropdown = false"
                                class="w-full text-left py-2 px-3 rounded-lg hover:bg-ex-gray2 dark:hover:bg-dark-ex-gray3 text-ex-white dark:text-dark-ex-black4"
                            >
                                {{ t('transaction.edit.changeSeller') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivery Tab Content -->
            <div v-if="activeTab === 'delivery'" class="space-y-4">
                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showShippingPopup = true">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <Icon name="truck-time" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.delivery.shipping') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                    {{ deliveryData.shipping.provider ? deliveryData.shipping.provider.name : t('transaction.create.delivery.shippingDescription') }}
                                    <span v-if="deliveryData.shipping.address || deliveryData.shipping.parcelMachine">
                                        | {{ deliveryData.shipping.address ? deliveryData.shipping.address.street_line || deliveryData.shipping.address.address_title : deliveryData.shipping.parcelMachine.name }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div :class="deliveryData.shipping.provider ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>

                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showTimeToConfirmPopup = true">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <Icon name="stopwatch-fast" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.delivery.timeToConfirm') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                    {{ deliveryData.timeToConfirm ? deliveryData.timeToConfirm : t('transaction.create.delivery.timeToConfirmDescription') }}
                                </div>
                            </div>
                        </div>
                        <div :class="deliveryData.timeToConfirm ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>

                <!-- Payment Deadline -->
                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showPaymentDeadlinePopup = true">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <Icon name="stopwatch-fast" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.delivery.paymentDeadline') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                    {{ deliveryData.paymentDeadline ? deliveryData.paymentDeadline : t('transaction.create.delivery.paymentDeadlineDescription') }}
                                </div>
                            </div>
                        </div>
                        <div :class="deliveryData.paymentDeadline && deliveryData.paymentDeadline !== '' ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>

                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showDescriptionPopup = true">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <Icon name="Document-3" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.delivery.description') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                    {{ deliveryData.description ? deliveryData.description.substring(0, 50) + '...' : t('transaction.create.delivery.descriptionDescription') }}
                                </div>
                            </div>
                        </div>
                        <div :class="deliveryData.description && deliveryData.description.trim() !== '' ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="mt-6">
                <button 
                    @click="updateTransaction"
                    :disabled="isLoading"
                    class="w-full bg-ex-success dark:bg-dark-ex-success text-white font-semibold py-4 px-6 rounded-xl hover:bg-ex-success/90 transition-all duration-200 disabled:opacity-50"
                >
                    <div v-if="isLoading" class="flex items-center justify-center gap-2">
                        <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                        {{ t('transaction.edit.saving') }}
                    </div>
                    <div v-else>
                        {{ t('transaction.edit.save') }}
                    </div>
                </button>
            </div>

            <!-- Error messages are now handled by ToastService -->
        </div>

        <!-- Success Modal -->
        <BaseModal :show="showSuccessModal" @close="handleSuccessModalClose" :title="t('transaction.edit.success.title')">
            <div class="space-y-4">
                <div class="text-center">
                    <div class="mx-auto w-16 h-16 bg-ex-success/20 rounded-full flex items-center justify-center mb-4">
                        <Icon name="tick-circle" size="3xl" class="text-ex-success" />
                    </div>
                    <h3 class="text-xl font-semibold text-ex-black1 dark:text-dark-ex-black1 mb-2">
                        {{ t('transaction.edit.success.title') }}
                    </h3>
                    <p class="text-ex-gray4 dark:text-dark-ex-gray4 mb-6">
                        {{ t('transaction.edit.success.message') }}
                    </p>
                </div>
                
                <div class="flex gap-3">
                    <button 
                        @click="handleSuccessModalClose"
                        class="flex-1 bg-ex-success dark:bg-dark-ex-success text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-success/90 transition-all duration-200"
                    >
                        {{ t('transaction.edit.success.transactionDetail') }}
                    </button>
                    <button 
                        v-if="canChat"
                        @click="router.visit(route('chat.transaction', transaction.reference_code))"
                        class="flex-1 bg-transparent border-2 border-ex-success text-ex-success font-semibold py-3 px-4 rounded-xl hover:bg-ex-success hover:text-white transition-all duration-200"
                    >
                        {{ t('transaction.edit.success.chat') }}
                    </button>
                    
                    <button 
                        v-else
                        disabled
                        class="flex-1 bg-transparent border-2 border-ex-gray3 text-ex-gray4 font-semibold py-3 px-4 rounded-xl cursor-not-allowed opacity-50"
                        :title="t('transaction.tooltips.chatDisabled')"
                    >
                        {{ t('transaction.edit.success.chat') }}
                    </button>
                </div>
            </div>
        </BaseModal>
    </ProfileLayoutWithTabs>

    <!-- Modals -->
    <CategoryModal
        v-model:show="showCategoryModal"
        :initial-data="{ 
            category: productData.categoryId ? {
                id: productData.categoryId,
                name: productData.categoryName
            } : null
        }"
        @save="handleCategorySelect"
    />

    <AddBuyerModal
        v-model:show="showAddBuyerModal"
        :role="partiesData.role === 'buyer' ? 'Seller' : 'Buyer'"
        :subtitle="$t('transaction.addBuyerModal.subtitle')"
        @save="handleBuyerSelect"
    />

    <!-- Popups -->
    <ShippingPopup
        :show="showShippingPopup"
        :initial-data="deliveryData.shipping"
        :role="partiesData.role"
        :countries="props.countries"
        :parties-data="partiesData"
        @close="showShippingPopup = false"
        @save="handleShippingSelect"
    />

    <TimeToConfirmPopup
        :show="showTimeToConfirmPopup"
        :initial-data="{ timeToConfirm: deliveryData.timeToConfirm }"
        @close="showTimeToConfirmPopup = false"
        @save="handleTimeToConfirmSelect"
    />

    <PaymentDeadlinePopup
        :show="showPaymentDeadlinePopup"
        :initial-data="{ paymentDeadline: deliveryData.paymentDeadline }"
        @close="showPaymentDeadlinePopup = false"
        @save="handlePaymentDeadlineSelect"
    />

    <DescriptionPopup
        :show="showDescriptionPopup"
        :initial-data="{ description: deliveryData.description, files: deliveryData.files }"
        @close="showDescriptionPopup = false"
        @save="handleDescriptionSave"
    />
</template> 