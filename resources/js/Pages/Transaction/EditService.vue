<script setup>
import { ref, computed, watch, defineProps } from 'vue';
import Icon from '@/Components/Icon.vue';
import CategoryModal from '@/Components/Modals/CategoryModal.vue';
import AddBuyerModal from '@/Components/Modals/AddBuyerModal.vue';
import TextInput from '@/Components/TextInput.vue';
import ProfileLayoutWithTabs from '@/Layouts/ProfileLayoutWithTabs.vue';
import PaymentDeadlinePopup from '@/Components/Popups/Transaction/PaymentDeadlinePopup.vue';
import ServiceStartDatePopup from '@/Components/Popups/Transaction/ServiceStartDatePopup.vue';
import ServiceDeadlinePopup from '@/Components/Popups/Transaction/ServiceDeadlinePopup.vue';
import ServiceDescriptionPopup from '@/Components/Popups/Transaction/ServiceDescriptionPopup.vue';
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
        default: 'service'
    }
});

const tabs = [
    { id: 'service', name: t('transaction.tabs.service'), icon: 'briefcase' },
    { id: 'parties', name: t('transaction.tabs.parties'), icon: 'profile-2user' },
    { id: 'details', name: t('transaction.tabs.details'), icon: 'document-text' },
];

const activeTab = ref(props.activeTab);

// Initialize with existing transaction data
const productData = ref({
    transactionType: 'service',
    categoryName: props.transaction.product?.category || '',
    categoryId: props.transaction.product?.category_id || '',
    title: props.transaction.product?.name || props.transaction.product?.title || '',
    productLink: props.transaction.product?.fullUrl || props.transaction.product?.link || '',
    price: props.transaction.price || props.transaction.product?.price || '',
    condition: props.transaction.product?.condition || 'used'
});

const partiesData = ref({
    role: props.transaction.buyer?.isMe ? 'buyer' : 'seller',
    buyer: props.transaction.buyer || null,
    seller: props.transaction.seller || null,
    isPublic: props.transaction.type === 'public'
});

// Parse description and files from transaction product description (existing attachments convention)
const parseDescriptionAndFiles = (productDescription) => {
    if (!productDescription) return { description: '', files: [] };
    try {
        const filesMatch = productDescription.match(/Files: (\[.*\])/);
        if (filesMatch) {
            const files = JSON.parse(filesMatch[1]);
            const description = productDescription.replace(/\s*Files: (\[.*\])/, '').trim();
            return { description, files };
        }
        return { description: productDescription, files: [] };
    } catch (_) {
        return { description: productDescription, files: [] };
    }
};

const { description: parsedDescription, files: parsedFiles } = parseDescriptionAndFiles(props.transaction.product?.description);

// Service-specific data
const serviceData = ref({
    startDate: props.transaction.service_start_date || null,
    deadline: props.transaction.service_deadline || null,
    description: props.transaction.service_details || parsedDescription || '',
    files: parsedFiles || [],
});

// Delivery/payment data (services only require payment deadline here)
const deliveryData = ref({
    paymentDeadline: props.transaction.payment_deadline || null,
});

// Routing on tab changes
const handleTabChange = (tabId) => {
    activeTab.value = tabId;
    router.get(route('transaction.edit', props.transaction.reference_code), { tab: tabId }, { preserveState: true, replace: true });
};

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

        // Prepare the transaction data (service)
        const transactionData = {
            product: {
                transactionType: 'service',
                categoryId: productData.value.categoryId,
                title: productData.value.title,
                productLink: productData.value.productLink,
                price: productData.value.price,
                condition: productData.value.condition,
            },
            parties: {
                role: partiesData.value.role,
                buyer: partiesData.value.buyer ? { id: partiesData.value.buyer.id } : null,
                seller: partiesData.value.seller ? { id: partiesData.value.seller.id } : null,
                isPublic: partiesData.value.isPublic,
            },
            delivery: {
                paymentDeadline: deliveryData.value.paymentDeadline,
            },
            service: {
                startDate: serviceData.value.startDate,
                deadline: serviceData.value.deadline,
                description: serviceData.value.description,
            },
        };

        let requestData;
        let headers = {};

        // Only include new files (File objects) in upload
        const newFiles = (serviceData.value.files || []).filter(file => file instanceof File);

        if (newFiles.length > 0) {
            requestData = new FormData();
            requestData.append('product', JSON.stringify(transactionData.product));
            requestData.append('parties', JSON.stringify(transactionData.parties));
            requestData.append('delivery', JSON.stringify(transactionData.delivery));
            requestData.append('service', JSON.stringify(transactionData.service));
            requestData.append('_method', 'PUT');
            newFiles.forEach((file) => requestData.append('files[]', file));
        } else {
            requestData = transactionData;
            headers['Content-Type'] = 'application/json';
        }

        const response = await axios.put(route('transaction.update.service', props.transaction.reference_code), requestData, { headers });
        if (response.data.success) {
            showSuccessModal.value = true;
        } else {
            ToastService.error(response.data.message || 'Failed to update transaction', {
                title: 'Error',
                duration: 5000,
            });
        }
    } catch (error) {
        // Handle validation errors uniformly (reuse product edit mapping keys)
        if (error.response?.status === 422) {
            const validationErrors = error.response.data.errors;
            if (validationErrors) {
                Object.keys(validationErrors).forEach(field => {
                    validationErrors[field].forEach(message => {
                        let cleanMessage = message;
                        const fieldMappings = {
                            'product.product link': t('transaction.create.product.link'),
                            'product.title': t('transaction.create.product.title'),
                            'product.price': t('transaction.create.product.price'),
                            'product.category id': t('transaction.create.product.category'),
                            'parties.role': t('transaction.create.parties.myRole'),
                            'parties.buyer': t('transaction.create.parties.buyer'),
                            'parties.seller': t('transaction.create.parties.seller'),
                            'delivery.payment deadline': t('transaction.create.delivery.paymentDeadline'),
                            'service.start date': t('transaction.create.service.startDate'),
                            'service.deadline': t('transaction.create.service.deadline'),
                            'service.description': t('transaction.create.service.description'),
                        };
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
                        ToastService.error(cleanMessage, { title: 'Validation Error', duration: 5000 });
                    });
                });
            } else {
                ToastService.error(error.response.data.message || 'Validation failed', { title: 'Error', duration: 5000 });
            }
        } else {
            const errMsg = error.response?.data?.message || 'An error occurred while updating the transaction';
            ToastService.error(errMsg, { title: 'Error', duration: 5000 });
        }
        errorMessage.value = '';
    } finally {
        isLoading.value = false;
    }
};

const handleSuccessModalClose = () => {
    showSuccessModal.value = false;
    router.visit(route('transaction.show', props.transaction.reference_code));
};

// UI state
const showCategoryModal = ref(false);
const showAddBuyerModal = ref(false);

const showPaymentDeadlinePopup = ref(false);
const showServiceStartDatePopup = ref(false);
const showServiceDeadlinePopup = ref(false);
const showServiceDescriptionPopup = ref(false);

// Handlers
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

const handlePaymentDeadlineSelect = (data) => {
    deliveryData.value.paymentDeadline = data.paymentDeadline;
};

const handleServiceStartDateSelect = (data) => {
    serviceData.value.startDate = data.startDate;
};

const handleServiceDeadlineSelect = (data) => {
    serviceData.value.deadline = data.deadline;
};

const handleServiceDescriptionSave = (data) => {
    serviceData.value.description = data.description;
    serviceData.value.files = data.files;
};

// Formatting helpers (reuse from Edit.vue)
const formatPrice = () => {
    if (productData.value.price) {
        const formattedPrice = Number(productData.value.price).toFixed(2);
        if (formattedPrice !== productData.value.price) {
            productData.value.price = formattedPrice;
        }
    }
};

const sanitizePrice = (event) => {
    let value = event?.target?.value ?? productData.value.price ?? '';
    value = String(value);
    value = value.replace(/-/g, '').replace(/[^0-9.]/g, '');
    if (value.startsWith('.')) value = value.slice(1);
    const parts = value.split('.');
    if (parts.length > 2) {
        value = parts[0] + '.' + parts.slice(1).join('');
    }
    const [integerPart, decimalPart] = value.split('.');
    value = integerPart ?? '';
    if (decimalPart !== undefined) {
        value += '.' + decimalPart.slice(0, 2);
    }
    productData.value.price = value;
};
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
            <!-- Service Tab Content -->
            <div v-if="activeTab === 'service'" class="space-y-4">
                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showCategoryModal = true">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <Icon name="Category-3" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.service.category') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ productData.categoryName || t('transaction.create.service.categoryDescription') }}</div>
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
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.service.title') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ t('transaction.create.service.titleDescription') }}</div>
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
                        placeholder="Enter service title"
                    />

                    <!-- Divider -->
                    <div class="h-[1px] bg-ex-gray2 dark:bg-dark-ex-gray2 my-4"></div>

                    <!-- Service Price -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-4">
                            <Icon name="money" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.service.price') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ t('transaction.create.service.priceDescription') }}</div>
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
                        :min="0"
                        @input="sanitizePrice"
                        @blur="formatPrice"
                        icon="euro"
                        label="Price"
                        placeholder="Enter service price"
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
                    <div class="h-px bg-ex-gray3 dark:bg-dark-ex-gray3 my-3"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full border border-ex-gray3 dark:border-dark-ex-gray3 p-1 overflow-hidden">
                                    <img :src="partiesData.buyer?.avatar" :alt="partiesData.buyer?.name" class="w-full h-full rounded-full object-cover" />
                                </div>
                                <div>
                                    <div class="text-ex-black1 dark:text-dark-ex-black4 font-medium text-base">
                                        {{ partiesData.buyer?.name }}
                                    </div>
                                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                                        {{ partiesData.buyer?.phone || partiesData.buyer?.username }}
                                    </div>
                                </div>
                            </div>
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
                    <div class="h-px bg-ex-gray3 dark:bg-dark-ex-gray3 my-3"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full border border-ex-gray3 dark:border-dark-ex-gray3 p-1 overflow-hidden">
                                    <img :src="partiesData.seller?.avatar" :alt="partiesData.seller?.name" class="w-full h-full rounded-full object-cover" />
                                </div>
                                <div>
                                    <div class="text-ex-black1 dark:text-dark-ex-black4 font-medium text-base">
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
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details Tab Content -->
            <div v-if="activeTab === 'details'" class="space-y-4">
                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showServiceStartDatePopup = true">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <Icon name="clock" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.service.startDate') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                    {{ serviceData.startDate || t('transaction.create.service.startDateDescription') }}
                                </div>
                            </div>
                        </div>
                        <div :class="serviceData.startDate ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>

                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showServiceDeadlinePopup = true">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <Icon name="stopwatch-fast" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.service.deadline') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                    {{ serviceData.deadline || t('transaction.create.service.deadlineDescription') }}
                                </div>
                            </div>
                        </div>
                        <div :class="serviceData.deadline ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>

                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showPaymentDeadlinePopup = true">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <Icon name="stopwatch-fast" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.delivery.paymentDeadline') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                    {{ deliveryData.paymentDeadline ? deliveryData.paymentDeadline : t('transaction.create.delivery.servicePaymentDeadlineDescription') }}
                                </div>
                            </div>
                        </div>
                        <div :class="deliveryData.paymentDeadline && deliveryData.paymentDeadline !== '' ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                            <Icon name="Tick-Square" size="2xl" />
                        </div>
                    </div>
                </div>

                <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showServiceDescriptionPopup = true">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <Icon name="Document-3" size="2xl" class="text-gray-400" />
                            <div>
                                <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.service.description') }}</div>
                                <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                    {{ serviceData.description ? serviceData.description.substring(0, 50) + '...' : t('transaction.create.service.descriptionDescription') }}
                                </div>
                            </div>
                        </div>
                        <div :class="serviceData.description && serviceData.description.trim() !== '' ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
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
        :transaction-type="'service'"
        @save="handleCategorySelect"
    />

    <AddBuyerModal
        v-model:show="showAddBuyerModal"
        :role="partiesData.role === 'buyer' ? 'Service Provider' : 'Client'"
        :subtitle="$t('transaction.addBuyerModal.subtitle')"
        @save="handleBuyerSelect"
    />

    <!-- Popups -->
    <PaymentDeadlinePopup
        :show="showPaymentDeadlinePopup"
        :initial-data="{ paymentDeadline: deliveryData.paymentDeadline }"
        :is-service="true"
        @close="showPaymentDeadlinePopup = false"
        @save="handlePaymentDeadlineSelect"
    />

    <ServiceStartDatePopup
        :show="showServiceStartDatePopup"
        :initial-data="{ startDate: serviceData.startDate }"
        @close="showServiceStartDatePopup = false"
        @save="handleServiceStartDateSelect"
    />

    <ServiceDeadlinePopup
        :show="showServiceDeadlinePopup"
        :initial-data="{ deadline: serviceData.deadline }"
        :start-date="serviceData.startDate"
        @close="showServiceDeadlinePopup = false"
        @save="handleServiceDeadlineSelect"
    />

    <ServiceDescriptionPopup
        :show="showServiceDescriptionPopup"
        :initial-data="{ description: serviceData.description, files: serviceData.files }"
        @close="showServiceDescriptionPopup = false"
        @save="handleServiceDescriptionSave"
    />
</template>


