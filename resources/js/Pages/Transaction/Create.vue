<script setup>
import { ref, computed, watch, defineProps, nextTick } from 'vue';
import Icon from '@/Components/Icon.vue';
import CategoryModal from '@/Components/Modals/CategoryModal.vue';
import AddBuyerModal from '@/Components/Modals/AddBuyerModal.vue';
import TextInput from '@/Components/TextInput.vue';
import ProfileLayoutWithTabs from '@/Layouts/ProfileLayoutWithTabs.vue';
import DeliveryAddressPopup from '@/Components/Popups/Transaction/DeliveryAddressPopup.vue';
import ShippingPopup from '@/Components/Popups/Transaction/ShippingPopup.vue';
import TimeToConfirmPopup from '@/Components/Popups/Transaction/TimeToConfirmPopup.vue';
import TimeToJoinPopup from '@/Components/Popups/Transaction/TimeToJoinPopup.vue';
import PaymentDeadlinePopup from '@/Components/Popups/Transaction/PaymentDeadlinePopup.vue';
import DescriptionPopup from '@/Components/Popups/Transaction/DescriptionPopup.vue';
import ServiceStartDatePopup from '@/Components/Popups/Transaction/ServiceStartDatePopup.vue';
import ServiceDeadlinePopup from '@/Components/Popups/Transaction/ServiceDeadlinePopup.vue';
import ServiceDescriptionPopup from '@/Components/Popups/Transaction/ServiceDescriptionPopup.vue';
import OnboardingTour from '@/Components/OnboardingTour.vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import { useI18n } from 'vue-i18n';
import ToastService from '@/Services/ToastService';

const { t } = useI18n();
const topAnchor = ref(null);
const props = defineProps({
    user: Object,
    countries: Array,
    form_data: Object,
    isReplicating: Boolean,
    originalTransaction: String
});

const parseDescriptionWithFiles = (rawDescription) => {
    if (!rawDescription || typeof rawDescription !== 'string') {
        return { description: rawDescription ?? '', files: [] };
    }

    const filesMatch = rawDescription.match(/Files:\s*(\[.*\])\s*$/s);
    if (!filesMatch) {
        return { description: rawDescription, files: [] };
    }

    let parsedFiles = [];
    try {
        const parsed = JSON.parse(filesMatch[1]);
        parsedFiles = Array.isArray(parsed) ? parsed : [];
    } catch (_) {
        return { description: rawDescription, files: [] };
    }

    const cleanedDescription = rawDescription.replace(/\s*Files:\s*\[.*\]\s*$/s, '').trim();
    return { description: cleanedDescription, files: parsedFiles };
};

// Dynamic steps based on transaction type
const steps = computed(() => {
    const transactionType = productData.value.transactionType || 'product';

    if (transactionType === 'service') {
        return [
            { id: 'service', name: t('transaction.tabs.service'), icon: 'briefcase' },
            { id: 'parties', name: t('transaction.tabs.parties'), icon: 'profile-2user' },
            { id: 'details', name: t('transaction.tabs.details'), icon: 'document-text' }
        ];
    } else {
        return [
            { id: 'product', name: t('transaction.tabs.product'), icon: 'box-tick' },
            { id: 'parties', name: t('transaction.tabs.parties'), icon: 'profile-2user' },
            { id: 'delivery', name: t('transaction.tabs.delivery'), icon: 'truck-time' }
        ];
    }
});

const currentStep = ref(props.form_data?.transactionType === 'service' ? 'service' : 'product');
const productData = ref({
    transactionType: props.form_data?.transactionType ?? 'product',
    categoryName: props.form_data?.categoryName ?? '',
    categoryId: props.form_data?.categoryId ?? '',
    title: props.form_data?.name ?? '',
    productLink: props.form_data?.productLink ?? '',
    price: props.form_data?.price ?? '',
    condition: props.form_data?.condition ?? 'used'
});

const partiesData = ref({
    role: props.form_data?.role ?? 'seller',
    buyer: null,
    seller: null,
    isPublic: props.form_data?.isPublic ?? false
});

const initialDeliveryDetails = parseDescriptionWithFiles(props.form_data?.description ?? '');
const initialServiceDetails = parseDescriptionWithFiles(props.form_data?.serviceDetails ?? '');

const deliveryData = ref({
    address: props.form_data?.deliveryAddress ?? '',
    buyerCountry: props.form_data?.buyerCountry ?? null,
    parcelMachine: props.form_data?.parcelMachine ?? null,
    manualShippingCost: props.form_data?.manualShippingCost ?? '',
    shipping: {
        payer: props.form_data?.shippingPayer ?? 'buyer',
        timeToPost: props.form_data?.timeToPost ?? '2d',
        provider: props.form_data?.shippingProvider ?? null,
        packageSize: props.form_data?.shippingPackageSize ?? null,
        manualCost: props.form_data?.manualShippingCost ?? '',
        cost: 0,
        shippingTBD: props.form_data?.shippingTBD ?? false
    },
    timeToConfirm: props.form_data?.timeToConfirm ?? null,
    timeToJoin: props.form_data?.timeToJoin ?? null,
    paymentDeadline: props.form_data?.paymentDeadline ?? null,
    description: initialDeliveryDetails.description ?? '',
    files: initialDeliveryDetails.files ?? []
});

// Service-specific data
const serviceData = ref({
    startDate: props.form_data?.serviceStartDate ?? null,
    deadline: props.form_data?.serviceDeadline ?? null,
    description: initialServiceDetails.description ?? '',
    files: initialServiceDetails.files ?? []
});

// Add validation state tracking
const validationErrors = ref({
    product: {},
    service: {},
    parties: {},
    delivery: {},
    details: {}
});

const isCurrentStep = (step) => currentStep.value === step;

const goToStep = (step) => {
    currentStep.value = step;
};

const scrollToTop = () => {
    nextTick(() => {
        if (topAnchor.value && typeof topAnchor.value.scrollIntoView === 'function') {
            topAnchor.value.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            try {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } catch (_) {
                window.scrollTo(0, 0);
            }
        }
    });
};

// Validation functions for each step
const validateProductStep = () => {
    const errors = {};

    if (!productData.value.categoryId) {
        errors.category = true;
    }
    if (!productData.value.title) {
        errors.title = true;
    }
    if (!productData.value.price) {
        errors.price = true;
    }
    // Product link validation removed - it's optional
    if (productData.value.productLink && !isValidUrl(productData.value.productLink)) {
        errors.productLink = 'invalid';
    }

    validationErrors.value.product = errors;
    return Object.keys(errors).length === 0;
};

// Service validation
const validateServiceStep = () => {
    const errors = {};

    if (!productData.value.categoryId) {
        errors.category = true;
    }
    if (!productData.value.title) {
        errors.title = true;
    }
    if (!productData.value.price) {
        errors.price = true;
    }

    validationErrors.value.service = errors;
    return Object.keys(errors).length === 0;
};

// URL validation helper function
const isValidUrl = (string) => {
    try {
        const url = new URL(string);
        return url.protocol === 'http:' || url.protocol === 'https:';
    } catch (_) {
        return false;
    }
};

const validatePartiesStep = () => {
    const errors = {};

    if (!partiesData.value.role) {
        errors.role = true;
    }

    if (partiesData.value.role === 'buyer') {
        if (!partiesData.value.isPublic && !partiesData.value.seller) {
            errors.seller = true;
        }
    } else {
        if (!partiesData.value.isPublic && !partiesData.value.buyer) {
            errors.buyer = true;
        }
    }

    validationErrors.value.parties = errors;
    return Object.keys(errors).length === 0;
};

const validateDeliveryStep = () => {
    const errors = {};

    // Allow null provider for public transactions with TBD shipping
    const allowNullProvider = partiesData.value.isPublic && 
                             productData.value.transactionType === 'product' && 
                             deliveryData.value.shipping.shippingTBD;

    // Address requirement is now handled in shipping step, not here
    // Only validate shipping provider and manual cost
    if (!allowNullProvider && !deliveryData.value.shipping.provider) {
        errors.shipping = true;
    }

    // Skip other shipping validations if TBD
    if (!allowNullProvider) {
        // Check if shipping cost is required based on shipping provider
        if (deliveryData.value.shipping.provider?.shipping_fee_required) {
            // If shipping fee is required, validate that manual cost is provided and > 0
            if (!deliveryData.value.manualShippingCost || parseFloat(deliveryData.value.manualShippingCost) <= 0) {
                errors.manualShippingCost = true;
            }
        } else {
            // If shipping fee is not required, allow 0 or empty (will default to 0)
            if (deliveryData.value.manualShippingCost && parseFloat(deliveryData.value.manualShippingCost) < 0) {
                errors.manualShippingCost = true;
            }
        }

        // Check if address is required based on shipping provider
        // Allow seller to proceed without address (will be collected at confirmation)
        if (deliveryData.value.shipping.provider?.requires_address && !deliveryData.value.address && partiesData.value.role !== 'seller') {
            errors.address = true;
        }
    }

    // For public transactions, don't require timeToConfirm (hardcoded to 1 week in backend)
    const timeToConfirmRequired = !partiesData.value.isPublic;
    if (timeToConfirmRequired && !deliveryData.value.timeToConfirm) {
        errors.timeToConfirm = true;
    }

    // For public transactions, require timeToJoin
    if (partiesData.value.isPublic && !deliveryData.value.timeToJoin) {
        errors.timeToJoin = true;
    }

    // Payment deadline is required for both buyer and seller
    if (!deliveryData.value.paymentDeadline) {
        errors.paymentDeadline = true;
    }

    validationErrors.value.delivery = errors;
    return Object.keys(errors).length === 0;
};

// Service details validation (for service transactions)
const validateDetailsStep = () => {
    const errors = {};

    if (!serviceData.value.startDate) {
        errors.startDate = true;
    }

    if (!serviceData.value.deadline) {
        errors.deadline = true;
    }

    // Service description is required for service transactions
    if (!serviceData.value.description) {
        errors.description = true;
    }

    // Payment deadline is still required for service transactions
    if (!deliveryData.value.paymentDeadline) {
        errors.paymentDeadline = true;
    }

    validationErrors.value.details = errors;
    return Object.keys(errors).length === 0;
};

const canProceed = computed(() => {
    switch (currentStep.value) {
        case 'product':
            return productData.value.categoryId &&
                   productData.value.title &&
                   productData.value.price;
        case 'service':
            return productData.value.categoryId &&
                   productData.value.title &&
                   productData.value.price;
        case 'parties':
            return partiesData.value.role &&
                   ((partiesData.value.role === 'buyer' && (partiesData.value.isPublic || partiesData.value.seller)) ||
                    (partiesData.value.role === 'seller' && (partiesData.value.isPublic || partiesData.value.buyer)));
        case 'delivery':
            // Address requirement is now handled in shipping step
            // For public transactions, don't require timeToConfirm (hardcoded to 1 week in backend)
            const timeToConfirmRequired = !partiesData.value.isPublic;
            // For public transactions, require timeToJoin
            const timeToJoinRequired = partiesData.value.isPublic;

            // Allow null provider for public transactions with TBD shipping
            const allowNullProvider = partiesData.value.isPublic && 
                                     productData.value.transactionType === 'product' && 
                                     deliveryData.value.shipping.shippingTBD;

            const baseRequirements = (allowNullProvider || deliveryData.value.shipping.provider) &&
                                   (allowNullProvider || !deliveryData.value.shipping.provider?.shipping_fee_required ||
                                       (deliveryData.value.manualShippingCost && parseFloat(deliveryData.value.manualShippingCost) > 0)) &&
                                   (timeToConfirmRequired ? deliveryData.value.timeToConfirm : true) &&
                                   (timeToJoinRequired ? deliveryData.value.timeToJoin : true);

            // Check if address is required based on shipping provider
            // Allow seller to proceed without address (will be collected at confirmation)
            // Skip address validation if TBD
            const addressRequired = !allowNullProvider && deliveryData.value.shipping.provider?.requires_address;
            const addressValid = !addressRequired || deliveryData.value.address || partiesData.value.role === 'seller';

            // Payment deadline is required for both buyer and seller
            return baseRequirements && addressValid && deliveryData.value.paymentDeadline;
        case 'details':
            // Service details validation
            return serviceData.value.startDate &&
                   serviceData.value.deadline &&
                   serviceData.value.description &&
                   deliveryData.value.paymentDeadline;
        default:
            return false;
    }
});

const isLoading = ref(false);
const errorMessage = ref('');

const handleNext = () => {
    let isValid = false;

    // Validate current step
    switch (currentStep.value) {
        case 'product':
            isValid = validateProductStep();
            break;
        case 'service':
            isValid = validateServiceStep();
            break;
        case 'parties':
            isValid = validatePartiesStep();
            break;
        case 'delivery':
            isValid = validateDeliveryStep();
            break;
        case 'details':
            isValid = validateDetailsStep();
            break;
    }

    if (!isValid) {
        // Show validation error toast with step name
        const currentStepName = steps.value.find(step => step.id === currentStep.value)?.name || '';
        const errorMessage = currentStepName
            ? t('transaction.create.validationErrorWithStep', { step: currentStepName })
            : t('transaction.create.validationError');

        ToastService.error(errorMessage, {
            title: t('transaction.create.validationErrorTitle'),
            duration: 5000
        });
        return;
    }

    const currentIndex = steps.value.findIndex(step => step.id === currentStep.value);
    if (currentIndex < steps.value.length - 1) {
        currentStep.value = steps.value[currentIndex + 1].id;
        // Clear validation errors when moving to next step
        validationErrors.value = { product: {}, service: {}, parties: {}, delivery: {}, details: {} };
        scrollToTop();
    } else {
        // Submit transaction
        createTransaction();
    }
};

const handlePrevious = () => {
    const currentIndex = steps.value.findIndex(step => step.id === currentStep.value);
    if (currentIndex > 0) {
        currentStep.value = steps.value[currentIndex - 1].id;
        scrollToTop();
    }
};

// Also scroll to top when the step changes via any other mechanism
watch(currentStep, () => {
    scrollToTop();
});

const createTransaction = async () => {
    try {
        isLoading.value = true;
        errorMessage.value = '';

        // Prepare the transaction data
        const transactionData = {
            product: productData.value,
            parties: partiesData.value,
            delivery: deliveryData.value,
            service: serviceData.value
        };

        let requestData;
        let headers = {};

        const isUploadableFile = (file) => typeof File !== 'undefined' && file instanceof File;
        const deliveryUploadFiles = (deliveryData.value.files || []).filter(isUploadableFile);
        const serviceUploadFiles = (serviceData.value.files || []).filter(isUploadableFile);

        // Check if there are files to upload (from either delivery or service data)
        const hasDeliveryFiles = deliveryUploadFiles.length > 0;
        const hasServiceFiles = serviceUploadFiles.length > 0;

        if (hasDeliveryFiles || hasServiceFiles) {
            // Use FormData for file uploads
            requestData = new FormData();

            // Append all non-file data as JSON strings
            requestData.append('product', JSON.stringify(productData.value));
            requestData.append('parties', JSON.stringify(partiesData.value));
            requestData.append('delivery', JSON.stringify({
                ...deliveryData.value,
                buyerCountry: deliveryData.value.buyerCountry, // Ensure buyerCountry is explicitly included
                files: [] // Remove files from delivery data as they'll be sent separately
            }));
            requestData.append('service', JSON.stringify({
                ...serviceData.value,
                files: [] // Remove files from service data as they'll be sent separately
            }));

            // Append files from both delivery and service data
            if (hasDeliveryFiles) {
                deliveryUploadFiles.forEach((file) => {
                    requestData.append('files[]', file);
                });
            }
            if (hasServiceFiles) {
                serviceUploadFiles.forEach((file) => {
                    requestData.append('files[]', file);
                });
            }

            // Don't set Content-Type header for FormData, let axios handle it
        } else {
            // No files, use regular JSON
            requestData = {
                ...transactionData,
                delivery: {
                    ...deliveryData.value,
                    buyerCountry: deliveryData.value.buyerCountry,
                    files: []
                },
                service: {
                    ...serviceData.value,
                    files: []
                }
            };
            headers['Content-Type'] = 'application/json';
        }

        // Submit the transaction data to the backend
        const response = await axios.post(route('transaction.store'), requestData, { headers });
        if (response.data.success) {
            // Show success toast
            ToastService.success('Transaction created successfully!', {
                title: 'Success',
                duration: 3000
            });

            // Navigate to success page with the response data
            router.visit(route('transaction.success', {
                id: response.data.id,
                buyerName: response.data.buyerName,
                timeToConfirm: response.data.timeToConfirm
            }));
        } else {
            ToastService.error(response.data.message || 'Failed to create transaction', {
                title: 'Error',
                duration: 5000
            });
        }
    } catch (error) {
        console.error('Transaction creation error:', error);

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
            const errorMessage = error.response?.data?.message || 'An error occurred while creating the transaction';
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

// Add modal states
const showCategoryModal = ref(false);
const showAddBuyerModal = ref(false);
const showShippingModal = ref(false);
const showDeliveryAddressModal = ref(false);
const showTimeToConfirmModal = ref(false);
const showDescriptionModal = ref(false);

// Add popup states
const showDeliveryAddressPopup = ref(false);
const showShippingPopup = ref(false);
const showTimeToConfirmPopup = ref(false);
const showTimeToJoinPopup = ref(false);
const showPaymentDeadlinePopup = ref(false);
const showDescriptionPopup = ref(false);

// Service-specific popup states
const showServiceStartDatePopup = ref(false);
const showServiceDeadlinePopup = ref(false);
const showServiceDescriptionPopup = ref(false);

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
        payer: data.payer,
        timeToPost: data.timeToPost,
        provider: data.provider,
        packageSize: data.packageSize,
        manualCost: data.manualCost,
        cost: data.manualCost,
        shippingTBD: data.shippingTBD || false
    };

    // Handle address or parcel machine selection
    if (data.address) {
        deliveryData.value.address = data.address;
        deliveryData.value.parcelMachine = null;
    } else if (data.parcelMachine) {
        deliveryData.value.parcelMachine = data.parcelMachine;
        deliveryData.value.address = null;
    }

    deliveryData.value.buyerCountry = data.buyerCountry;
    deliveryData.value.manualShippingCost = data.manualCost;
};

const handleAddressSelect = (data) => {
    deliveryData.value.address = data.address;
};

const handleTimeToConfirmSelect = (data) => {
    deliveryData.value.timeToConfirm = data.timeToConfirm;
};

const handleTimeToJoinSelect = (data) => {
    deliveryData.value.timeToJoin = data.timeToJoin;
};

const handlePaymentDeadlineSelect = (data) => {
    deliveryData.value.paymentDeadline = data.paymentDeadline;
};

const handleDescriptionSave = (data) => {
    deliveryData.value.description = data.description;
    deliveryData.value.files = data.files;
};

// Service-specific handlers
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

// Prevent negative values and more than 2 decimal places while typing
const sanitizePrice = (event) => {
    let value = event?.target?.value ?? productData.value.price ?? '';

    // Ensure string
    value = String(value);

    // Remove minus sign and any non-digit/non-dot characters
    value = value.replace(/-/g, '').replace(/[^0-9.]/g, '');

    // No leading dot
    if (value.startsWith('.')) value = value.slice(1);

    // Collapse multiple dots into a single dot
    const parts = value.split('.');
    if (parts.length > 2) {
        value = parts[0] + '.' + parts.slice(1).join('');
    }

    // Limit to two decimal places
    const [integerPart, decimalPart] = value.split('.');
    value = integerPart ?? '';
    if (decimalPart !== undefined) {
        value += '.' + decimalPart.slice(0, 2);
    }

    productData.value.price = value;
};

// Update the current user data
const currentUser = ref(props.user);

// Tour configuration
const productTabTourSteps = computed(() => {
    const steps = [
        {
            key: 'transactionType',
            selector: '.transaction-type-selection',
            position: 'bottom'
        },
        {
            key: 'productTitle',
            selector: '.product-title',
            position: 'bottom'
        },
        {
            key: 'productCategory',
            selector: '.product-category',
            position: 'bottom'
        },
        {
            key: 'productLink',
            selector: '.product-link',
            position: 'bottom'
        },
        {
            key: 'productPrice',
            selector: '.product-price',
            position: 'bottom'
        },
        {
            key: 'productCondition',
            selector: '.product-condition',
            position: 'bottom'
        }
    ];
    return steps;
});

const serviceTabTourSteps = computed(() => {
    const steps = [
        {
            key: 'transactionType',
            selector: '.transaction-type-selection',
            position: 'bottom'
        },
        {
            key: 'serviceTitle',
            selector: '.service-title',
            position: 'bottom'
        },
        {
            key: 'serviceCategory',
            selector: '.service-category',
            position: 'bottom'
        },
        {
            key: 'servicePrice',
            selector: '.service-price',
            position: 'bottom'
        }
    ];
    return steps;
});

const partiesTabTourSteps = computed(() => {
    return [
        {
            key: 'roleSelection',
            selector: '.role-selection',
            position: 'bottom'
        },
        {
            key: 'currentUser',
            selector: '.current-user',
            position: 'right'
        },
        {
            key: 'otherParty',
            selector: '.other-party',
            position: 'right'
        },
        {
            key: 'publicAccess',
            selector: '.public-access',
            position: 'right'
        }
    ];
});

const deliveryTabTourSteps = computed(() => {
    const steps = [
        {
            key: 'shipping',
            selector: '.shipping',
            position: 'bottom'
        }
    ];

    // Add conditional steps based on transaction type
    if (!partiesData.value.isPublic) {
        steps.push({
            key: 'timeToConfirm',
            selector: '.time-to-confirm',
            position: 'bottom'
        });
    } else {
        steps.push({
            key: 'timeToJoin',
            selector: '.time-to-join',
            position: 'bottom'
        });
    }

    steps.push(
        {
            key: 'paymentDeadline',
            selector: '.payment-deadline',
            position: 'bottom'
        },
        {
            key: 'description',
            selector: '.description',
            position: 'bottom'
        }
    );

    return steps;
});

const detailsTabTourSteps = computed(() => {
    return [
        {
            key: 'serviceStartDate',
            selector: '.service-start-date',
            position: 'bottom'
        },
        {
            key: 'serviceDeadline',
            selector: '.service-deadline',
            position: 'bottom'
        },
        {
            key: 'servicePaymentDeadline',
            selector: '.service-payment-deadline',
            position: 'bottom'
        },
        {
            key: 'serviceDescription',
            selector: '.service-description',
            position: 'bottom'
        }
    ];
});

// Get current tour steps based on current step
const currentTourSteps = computed(() => {
    switch (currentStep.value) {
        case 'product':
            return productTabTourSteps.value;
        case 'service':
            return serviceTabTourSteps.value;
        case 'parties':
            return partiesTabTourSteps.value;
        case 'delivery':
            return deliveryTabTourSteps.value;
        case 'details':
            return detailsTabTourSteps.value;
        default:
            return productTabTourSteps.value;
    }
});

// Get current tour name based on current step
const currentTourName = computed(() => {
    switch (currentStep.value) {
        case 'product':
            return 'transactionCreate.productTab';
        case 'service':
            return 'transactionCreate.serviceTab';
        case 'parties':
            return 'transactionCreate.partiesTab';
        case 'delivery':
            return 'transactionCreate.deliveryTab';
        case 'details':
            return 'transactionCreate.detailsTab';
        default:
            return 'transactionCreate.productTab';
    }
});



// Initialize the current user based on their role
if (partiesData.value.role === 'buyer') {
    partiesData.value.buyer = {
        id: currentUser.value.id,
        name: currentUser.value.name,
        username: currentUser.value.username,
        avatar: currentUser.value.avatar,
        verified: currentUser.value.verified
    };
    // Set other party if replicating
    if (props.form_data?.otherParty) {
        partiesData.value.seller = props.form_data.otherParty;
    }
} else {
    partiesData.value.seller = {
        id: currentUser.value.id,
        name: currentUser.value.name,
        username: currentUser.value.username,
        avatar: currentUser.value.avatar,
        verified: currentUser.value.verified
    };
    // Set other party if replicating
    if (props.form_data?.otherParty) {
        partiesData.value.buyer = props.form_data.otherParty;
    }
}

// Watch for transaction type changes to update current step
watch(() => productData.value.transactionType, (newValue) => {
    // Only reset category when manually switching types, not during replication
    if (!props.isReplicating) {
        productData.value.categoryId = '';
        productData.value.categoryName = '';
    }

    if (newValue === 'service' && (currentStep.value === 'product' || currentStep.value === 'delivery')) {
        currentStep.value = 'service';
    } else if (newValue === 'product' && (currentStep.value === 'service' || currentStep.value === 'details')) {
        currentStep.value = 'product';
    }
});

// Watch for changes to clear validation errors
watch(() => productData.value.categoryId, (newValue) => {
    if (newValue && validationErrors.value.product.category) {
        delete validationErrors.value.product.category;
    }
    if (newValue && validationErrors.value.service.category) {
        delete validationErrors.value.service.category;
    }
});

watch(() => productData.value.title, (newValue) => {
    if (newValue && validationErrors.value.product.title) {
        delete validationErrors.value.product.title;
    }
    if (newValue && validationErrors.value.service.title) {
        delete validationErrors.value.service.title;
    }
});

watch(() => productData.value.price, (newValue) => {
    if (newValue && validationErrors.value.product.price) {
        delete validationErrors.value.product.price;
    }
    if (newValue && validationErrors.value.service.price) {
        delete validationErrors.value.service.price;
    }
});

watch(() => productData.value.productLink, (newValue) => {
    if (validationErrors.value.product.productLink) {
        // Clear the error if field is empty (since it's optional) or if it's a valid URL
        if (!newValue || isValidUrl(newValue)) {
            delete validationErrors.value.product.productLink;
        }
    }
});

watch(() => partiesData.value.role, (newValue) => {
    if (newValue && validationErrors.value.parties.role) {
        delete validationErrors.value.parties.role;
    }

    // Create a copy of the current user data to avoid reference issues
    const userData = {
        id: currentUser.value.id,
        name: currentUser.value.name,
        username: currentUser.value.username,
        avatar: currentUser.value.avatar,
        verified: currentUser.value.verified
    };

    // Reset both parties
    partiesData.value.buyer = null;
    partiesData.value.seller = null;

    // Set current user in the appropriate role
    if (newValue === 'buyer') {
        partiesData.value.buyer = userData;
    } else {
        partiesData.value.seller = userData;
    }
});

watch(() => partiesData.value.isPublic, (newValue) => {
    if (newValue) {
        // Clear buyer/seller validation errors when switching to public
        delete validationErrors.value.parties.buyer;
        delete validationErrors.value.parties.seller;
    }
});

watch(() => partiesData.value.buyer, (newValue) => {
    if (newValue && validationErrors.value.parties.buyer) {
        delete validationErrors.value.parties.buyer;
    }
});

watch(() => partiesData.value.seller, (newValue) => {
    if (newValue && validationErrors.value.parties.seller) {
        delete validationErrors.value.parties.seller;
    }
});

watch(() => deliveryData.value.address, (newValue) => {
    if (newValue && validationErrors.value.delivery.address) {
        delete validationErrors.value.delivery.address;
    }
});

watch(() => deliveryData.value.shipping.provider, (newValue) => {
    if (newValue && validationErrors.value.delivery.shipping) {
        delete validationErrors.value.delivery.shipping;
    }
});

watch(() => deliveryData.value.manualShippingCost, (newValue) => {
    if (validationErrors.value.delivery.manualShippingCost) {
        // Clear the error if shipping fee is not required or if it's a valid positive value
        const provider = deliveryData.value.shipping.provider;
        if (!provider?.shipping_fee_required || (newValue && parseFloat(newValue) > 0)) {
            delete validationErrors.value.delivery.manualShippingCost;
        }
    }
});

watch(() => deliveryData.value.timeToConfirm, (newValue) => {
    if (newValue && validationErrors.value.delivery.timeToConfirm) {
        delete validationErrors.value.delivery.timeToConfirm;
    }
});

watch(() => deliveryData.value.timeToJoin, (newValue) => {
    if (newValue && validationErrors.value.delivery.timeToJoin) {
        delete validationErrors.value.delivery.timeToJoin;
    }
});

watch(() => deliveryData.value.paymentDeadline, (newValue) => {
    if (newValue && validationErrors.value.delivery.paymentDeadline) {
        delete validationErrors.value.delivery.paymentDeadline;
    }
});

watch(() => deliveryData.value.description, (newValue) => {
    if (newValue && validationErrors.value.delivery.description) {
        delete validationErrors.value.delivery.description;
    }
});

// Service data watchers
watch(() => serviceData.value.startDate, (newValue) => {
    if (newValue && validationErrors.value.details.startDate) {
        delete validationErrors.value.details.startDate;
    }

    serviceData.value.startDate = newValue.replace(/-/g, '/');
});

watch(() => serviceData.value.deadline, (newValue) => {
    if (newValue && validationErrors.value.details.deadline) {
        delete validationErrors.value.details.deadline;
    }

    serviceData.value.deadline = newValue.replace(/-/g, '/');
});

watch(() => serviceData.value.description, (newValue) => {
    if (newValue && validationErrors.value.details.description) {
        delete validationErrors.value.details.description;
    }
});

</script>

<template>
    <ProfileLayoutWithTabs
        :title="isReplicating ? t('transaction.replicate.title') : t('transaction.create.title')"
        :tabs="steps"
        :activeTab="currentStep"
        :backButtonRoute="$page.props.prevUrl || route('transaction.index')"
    >
        <div class="bg-ex-white dark:bg-dark-ex-gray1 text-ex-black1 dark:text-dark-ex-black1 min-h-screen">
            <div ref="topAnchor"></div>
            <!-- Content -->
            <div class="p-4 pb-32 lg:pb-20">
                <!-- Transaction Type Selection (appears before first step) -->
                <div v-if="!isReplicating && (currentStep === 'product' || currentStep === 'service')" class="transaction-type-selection mb-6">
                    <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4">
                        <h3 class="text-lg font-semibold mb-4 text-ex-black1 dark:text-dark-ex-black1">{{ t('transaction.create.selectType') }}</h3>
                        <div class="flex gap-4">
                            <button
                                class="flex-1 p-4 border-2 rounded-xl transition-all duration-200"
                                :class="productData.transactionType === 'product'
                                    ? 'border-ex-success bg-ex-success/10 text-ex-success'
                                    : 'border-ex-gray2 dark:border-dark-ex-gray2 text-ex-gray4 dark:text-dark-ex-gray4 hover:border-ex-success/50'"
                                @click="productData.transactionType = 'product'"
                            >
                                <div class="flex flex-col items-center gap-2">
                                    <Icon name="box-tick" size="2xl" />
                                    <span class="font-semibold">{{ t('transaction.type.product') }}</span>
                                    <span class="text-sm opacity-75">{{ t('transaction.type.productDescription') }}</span>
                                </div>
                            </button>
                            <button
                                class="flex-1 p-4 border-2 rounded-xl transition-all duration-200"
                                :class="productData.transactionType === 'service'
                                    ? 'border-ex-success bg-ex-success/10 text-ex-success'
                                    : 'border-ex-gray2 dark:border-dark-ex-gray2 text-ex-gray4 dark:text-dark-ex-gray4 hover:border-ex-success/50'"
                                @click="productData.transactionType = 'service'"
                            >
                                <div class="flex flex-col items-center gap-2">
                                    <Icon name="briefcase" size="2xl" />
                                    <span class="font-semibold">{{ t('transaction.type.service') }}</span>
                                    <span class="text-sm opacity-75">{{ t('transaction.type.serviceDescription') }}</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product Step -->
                <div v-show="isCurrentStep('product')" data-tour="product-section" class="space-y-4 lg:pb-20">
                    <div data-tour="product-title" class="product-title bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 border transition-colors duration-200"
                         :class="validationErrors.product.title ? 'border-red-500 dark:border-red-500' : 'border-transparent'">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <Icon name="Edit-Square-3" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.product.title') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ t('transaction.create.product.titleDescription') }}</div>
                                </div>
                            </div>
                            <div :class="productData.title ? 'text-ex-success' : 'text-ex-gray3 dark:text-dark-ex-gray3'">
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

                    <div data-tour="product-category" class="product-category bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 border cursor-pointer transition-colors duration-200"
                         :class="validationErrors.product.category ? 'border-red-500 dark:border-red-500' : 'border-ex-black1 dark:border-dark-ex-gray4'"
                         @click="showCategoryModal = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="Category-3" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.product.category') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ productData.categoryName || t('transaction.create.product.categoryDescription') }}</div>
                                </div>
                            </div>
                            <div :class="productData.categoryId ? 'text-ex-success' : 'text-ex-gray3 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>

                    <div data-tour="product-link" class="product-link bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 border transition-colors duration-200"
                         :class="validationErrors.product.productLink ? 'border-red-500 dark:border-red-500' : 'border-transparent'">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <Icon name="link-1" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.product.link') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ t('transaction.create.product.linkDescription') }}</div>
                                </div>
                            </div>
                            <div :class="productData.productLink ? 'text-ex-success' : 'text-ex-gray3 dark:text-dark-ex-gray3'">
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

                    <div data-tour="product-price" class="product-price bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 border transition-colors duration-200"
                         :class="validationErrors.product.price ? 'border-red-500 dark:border-red-500' : 'border-transparent'">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <Icon name="money" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.product.price') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ t('transaction.create.product.priceDescription') }}</div>
                                </div>
                            </div>
                            <div :class="productData.price ? 'text-ex-success' : 'text-ex-gray3 dark:text-dark-ex-gray3'">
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
                            placeholder="Enter product price"
                        />
                    </div>
                </div>

                <!-- Service Step -->
                <div v-show="isCurrentStep('service')" data-tour="service-section" class="space-y-4 lg:pb-20">
                    <div data-tour="service-title" class="service-title bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 border transition-colors duration-200"
                         :class="validationErrors.service.title ? 'border-red-500 dark:border-red-500' : 'border-transparent'">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <Icon name="Edit-Square-3" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.service.title') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ t('transaction.create.service.titleDescription') }}</div>
                                </div>
                            </div>
                            <div :class="productData.title ? 'text-ex-success' : 'text-ex-gray3 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                        <TextInput
                            v-model="productData.title"
                            type="text"
                            label="Title"
                            placeholder="Enter service title"
                        />
                    </div>

                    <div data-tour="service-category" class="service-category bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 border cursor-pointer transition-colors duration-200"
                         :class="validationErrors.service.category ? 'border-red-500 dark:border-red-500' : 'border-ex-black1 dark:border-dark-ex-gray4'"
                         @click="showCategoryModal = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="Category-3" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.service.category') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ productData.categoryName || t('transaction.create.service.categoryDescription') }}</div>
                                </div>
                            </div>
                            <div :class="productData.categoryId ? 'text-ex-success' : 'text-ex-gray3 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>

                    <div data-tour="service-price" class="service-price bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 border transition-colors duration-200"
                         :class="validationErrors.service.price ? 'border-red-500 dark:border-red-500' : 'border-transparent'">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <Icon name="money" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.service.price') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ t('transaction.create.service.priceDescription') }}</div>
                                </div>
                            </div>
                            <div :class="productData.price ? 'text-ex-success' : 'text-ex-gray3 dark:text-dark-ex-gray3'">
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

                <!-- Parties Step -->
                <div v-show="isCurrentStep('parties')" data-tour="parties-section" class="space-y-4 lg:pb-20">
                    <div class="role-selection space-y-4 bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 border transition-colors duration-200"
                         :class="validationErrors.parties.role ? 'border-red-500 dark:border-red-500' : 'border-transparent'">
                        <h2 class="text-sm font-semibold">{{ t('transaction.create.parties.myRole') }}</h2>
                        <div class="flex gap-4 bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl p-1">
                            <button
                                class="flex-1 py-3 rounded-xl text-center"
                                :class="partiesData.role === 'buyer' ? 'bg-ex-black1 dark:bg-dark-ex-success text-white' : ''"
                                @click="partiesData.role = 'buyer'"
                            >
                                {{ productData.transactionType === 'service' ? t('transaction.create.parties.client') : t('transaction.create.parties.buyer') }}
                            </button>
                            <button
                                class="flex-1 py-3 rounded-xl text-center"
                                :class="partiesData.role === 'seller' ? 'bg-ex-black1 dark:bg-dark-ex-success text-white' : ''"
                                @click="partiesData.role = 'seller'"
                            >
                                {{ productData.transactionType === 'service' ? t('transaction.create.parties.serviceProvider') : t('transaction.create.parties.seller') }}
                            </button>
                        </div>

                        <div class="w-full h-[1px] bg-ex-gray2 dark:bg-dark-ex-gray2"></div>

                        <!-- Current User Section -->
                        <div class="current-user bg-ex-gray1 dark:bg-dark-ex-white rounded-3xl p-4 border border-ex-gray3 dark:border-dark-ex-gray2">
                            <div class="flex items-center gap-4">
                                <img :src="partiesData.role === 'buyer' ? partiesData.buyer?.avatar : partiesData.seller?.avatar"
                                    :alt="partiesData.role === 'buyer' ? partiesData.buyer?.name : partiesData.seller?.name"
                                    class="w-12 h-12 rounded-full border border-ex-gray3 dark:border-dark-ex-gray2 p-0.5" />
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-medium text-ex-black1 dark:text-dark-ex-black1">{{ partiesData.role === 'buyer' ? partiesData.buyer?.name : partiesData.seller?.name }}</span>
                                        <div class="text-ex-success dark:text-dark-ex-success">
                                            <Icon v-if="partiesData.role === 'buyer' ? partiesData.buyer?.verified : partiesData.seller?.verified" name="verify" size="sm" />
                                        </div>
                                    </div>
                                    <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">{{ partiesData.role === 'buyer' ? partiesData.buyer?.username : partiesData.seller?.username }}</div>
                                </div>
                                <div class="ml-auto text-ex-success">
                                    {{ productData.transactionType === 'service'
                                        ? (partiesData.role === 'buyer' ? t('transaction.role.client') : t('transaction.role.serviceProvider'))
                                        : (partiesData.role === 'buyer' ? t('transaction.role.buyer') : t('transaction.role.seller'))
                                    }}
                                </div>
                            </div>
                        </div>

                        <!-- Swap Icon -->
                        <div class="relative -mt-8">
                            <div class="absolute left-1/2 -translate-x-1/2 -translate-y-[65%] z-10">
                                <div class="w-12 h-12 flex text-ex-success dark:text-dark-ex-success items-center justify-center bg-ex-gray2 dark:bg-dark-ex-white border border-ex-gray3 dark:border-dark-ex-gray2 rounded-3xl">
                                    <Icon name="Swap" size="2xl" />
                                </div>
                            </div>

                            <!-- Other Party Section -->
                            <div class="other-party flex items-center gap-4 flex-col rounded-3xl border border-ex-gray3 dark:border-dark-ex-gray2 pt-4 mt-4">
                                <!-- Only show other party section if public access is not selected -->
                                <div class="w-full" v-if="!partiesData.isPublic">
                                    <div v-if="partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer"
                                        class="w-full bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4"
                                    >
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-4">
                                                <img v-if="(partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer).avatar" :src="(partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer).avatar"
                                                    :alt="(partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer).name"
                                                    class="w-12 h-12 rounded-full border border-ex-black1 dark:border-dark-ex-gray2 p-0.5"
                                                />
                                                <icon v-else name="Profile" size="2xl" />
                                                <div>
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-medium text-ex-black1 dark:text-dark-ex-black1">{{ (partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer).name }}</span>
                                                        <div class="text-ex-success dark:text-dark-ex-success">
                                                            <Icon v-if="(partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer).verified" name="verify" size="sm" />
                                                        </div>
                                                    </div>
                                                    <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">
                                                        {{ (partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer).username }}
                                                    </div>
                                                </div>
                                            </div>
                                            <button @click="showAddBuyerModal = true"
                                                class="text-ex-success dark:text-dark-ex-success"
                                            >
                                                <Icon name="Edit-Square-3" size="2xl" />
                                            </button>
                                        </div>
                                    </div>

                                    <button v-else
                                        class="w-full bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-xl p-4 flex items-center gap-4 border-2 border-dashed border-ex-gray3 dark:border-dark-ex-gray2 transition-all duration-200 hover:border-ex-success dark:hover:border-dark-ex-success"
                                        :class="validationErrors.parties.buyer || validationErrors.parties.seller ? 'border-red-500 dark:border-red-500' : ''"
                                        @click="showAddBuyerModal = true"
                                    >
                                        <div class="w-12 h-12 rounded-full bg-ex-success dark:bg-dark-ex-success text-white p-0.5 border border-ex-success dark:border-dark-ex-success flex items-center justify-center">
                                            <Icon name="Profile" size="2xl" />
                                        </div>
                                        <div class="flex-1 text-left">
                                            <div class="text-ex-black1 dark:text-dark-ex-black1 font-semibold">
                                                {{ productData.transactionType === 'service'
                                                    ? (partiesData.role === 'buyer' ? t('transaction.create.parties.addServiceProvider') : t('transaction.create.parties.addClient'))
                                                    : (partiesData.role === 'buyer' ? t('transaction.create.parties.addSeller') : t('transaction.create.parties.addBuyer'))
                                                }}
                                            </div>
                                            <div class="text-ex-gray5 dark:text-dark-ex-gray5 text-sm font-medium">
                                                {{ productData.transactionType === 'service'
                                                    ? t('transaction.create.parties.selectParty', { role: partiesData.role === 'buyer' ? t('transaction.role.serviceProvider').toLowerCase() : t('transaction.role.client').toLowerCase() })
                                                    : t('transaction.create.parties.selectParty', { role: partiesData.role === 'buyer' ? t('transaction.role.seller').toLowerCase() : t('transaction.role.buyer').toLowerCase() })
                                                }}
                                            </div>
                                        </div>
                                        <div class="text-ex-success dark:text-dark-ex-success">
                                            <Icon name="Plus-Square" size="2xl" />
                                        </div>
                                    </button>

                                    <div class="w-[90%] h-[1px] bg-ex-gray2 dark:bg-dark-ex-gray2 mx-auto"></div>
                                </div>

                                <div class="public-access flex gap-4 w-full items-center justify-center bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4">
                                    <button
                                        class="w-12 h-6 rounded-full relative"
                                        :class="partiesData.isPublic ? 'bg-ex-success dark:bg-dark-ex-success' : 'bg-ex-black2 dark:bg-dark-ex-gray1'"
                                        @click="partiesData.isPublic = !partiesData.isPublic"
                                    >
                                        <div
                                            class="absolute w-5 h-5 rounded-full bg-white top-0.5"
                                            :class="partiesData.isPublic ? 'right-0.5' : 'left-0.5'"
                                        ></div>
                                    </button>
                                    <div>
                                        <div class="font-medium">{{ t('transaction.create.parties.publicAccess') }}</div>
                                        <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">{{ t('transaction.create.parties.forPublicJoining') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Step -->
                <div v-show="isCurrentStep('delivery')" data-tour="delivery-section" class="space-y-4 lg:pb-20">
                    <div data-tour="delivery-shipping" class="shipping bg-ex-gray2 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border transition-colors duration-200"
                         :class="validationErrors.delivery.shipping ? 'border-red-500 dark:border-red-500' : 'border-transparent'"
                         @click="showShippingPopup = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="truck-time" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.delivery.shipping') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                        <template v-if="deliveryData.shipping.shippingTBD">
                                            {{ t('transaction.shippingPopup.shippingTBD') }}
                                        </template>
                                        <template v-else>
                                            {{ deliveryData.shipping.timeToPost ? deliveryData.shipping.timeToPost + ' | ' : '' }}
                                            {{ deliveryData.shipping.provider ? deliveryData.shipping.provider.name : t('transaction.create.delivery.shippingDescription') }}
                                        </template>
                                    </div>
                                </div>
                            </div>
                            <div :class="(deliveryData.shipping.provider || deliveryData.shipping.shippingTBD) ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>

                    <!-- Only show time to confirm for non-public transactions -->
                    <div v-if="!partiesData.isPublic"
                         data-tour="delivery-time-confirm"
                         class="time-to-confirm bg-ex-gray2 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border transition-colors duration-200"
                         :class="validationErrors.delivery.timeToConfirm ? 'border-red-500 dark:border-red-500' : 'border-transparent'"
                         @click="showTimeToConfirmPopup = true">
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
                            <div :class="deliveryData.timeToConfirm ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>

                    <!-- Show time to join for public transactions -->
                    <div v-if="partiesData.isPublic"
                         data-tour="delivery-time-to-join"
                         class="time-to-join bg-ex-gray2 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border transition-colors duration-200"
                         :class="validationErrors.delivery.timeToJoin ? 'border-red-500 dark:border-red-500' : 'border-transparent'"
                         @click="showTimeToJoinPopup = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="clock" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.delivery.timeToJoin') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                        {{ deliveryData.timeToJoin ? deliveryData.timeToJoin : t('transaction.create.delivery.timeToJoinDescription') }}
                                    </div>
                                </div>
                            </div>
                            <div :class="deliveryData.timeToJoin ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>

                    <!-- Payment Deadline - Available for both buyer and seller -->
                    <div data-tour="delivery-payment-deadline" class="payment-deadline bg-ex-gray2 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border transition-colors duration-200"
                         :class="validationErrors.delivery.paymentDeadline ? 'border-red-500 dark:border-red-500' : 'border-transparent'"
                         @click="showPaymentDeadlinePopup = true">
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
                            <div :class="deliveryData.paymentDeadline ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>

                    <div data-tour="delivery-description" class="description bg-ex-gray2 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border transition-colors duration-200"
                         :class="validationErrors.delivery.description ? 'border-red-500 dark:border-red-500' : 'border-transparent'"
                         @click="showDescriptionPopup = true">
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
                            <div :class="deliveryData.description ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service Details Step (for service transactions) -->
                <div v-show="isCurrentStep('details')" data-tour="details-section" class="space-y-4 lg:pb-20">
                    <div data-tour="service-start-date" class="service-start-date bg-ex-gray2 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border transition-colors duration-200"
                         :class="validationErrors.details.startDate ? 'border-red-500 dark:border-red-500' : 'border-transparent'"
                         @click="showServiceStartDatePopup = true">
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
                            <div :class="serviceData.startDate ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>

                    <div data-tour="service-deadline" class="service-deadline bg-ex-gray2 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border transition-colors duration-200"
                         :class="validationErrors.details.deadline ? 'border-red-500 dark:border-red-500' : 'border-transparent'"
                         @click="showServiceDeadlinePopup = true">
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
                            <div :class="serviceData.deadline ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>

                    <!-- Payment Deadline - Required for service transactions -->
                    <div data-tour="service-payment-deadline" class="service-payment-deadline bg-ex-gray2 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border transition-colors duration-200"
                         :class="validationErrors.details.paymentDeadline ? 'border-red-500 dark:border-red-500' : 'border-transparent'"
                         @click="showPaymentDeadlinePopup = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="stopwatch-fast" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.delivery.servicePaymentDeadline') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                        {{ deliveryData.paymentDeadline ? deliveryData.paymentDeadline : t('transaction.create.delivery.servicePaymentDeadlineDescription') }}
                                    </div>
                                </div>
                            </div>
                            <div :class="deliveryData.paymentDeadline ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>

                    <div data-tour="service-description" class="service-description bg-ex-gray2 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer border transition-colors duration-200"
                         :class="validationErrors.details.description ? 'border-red-500 dark:border-red-500' : 'border-transparent'"
                         @click="showServiceDescriptionPopup = true">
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
                            <div :class="serviceData.description ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray4 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="fixed lg:w-[40%] mx-auto bottom-0 left-0 right-0 p-4 rounded-t-3xl flex gap-4 bg-ex-gray1 dark:bg-dark-ex-white z-20 shadow-lg">
                <button
                    v-if="currentStep !== steps[0]?.id"
                    @click="handlePrevious"
                    class="flex-1 font-bold rounded-xl py-4 flex items-center justify-center gap-2 text-ex-success"
                    :disabled="isLoading"
                >
                    <Icon name="arrow-left" size="xl" />
                    {{ t('transaction.create.previous') }}
                </button>
                <button
                    @click="handleNext"
                    class="flex-1 font-bold rounded-xl py-4 flex items-center justify-center gap-2 transition-colors duration-200"
                    :class="isLoading ? 'bg-ex-gray2 dark:bg-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-gray4' : 'bg-ex-success dark:bg-dark-ex-success text-white hover:bg-ex-success/90 dark:hover:bg-dark-ex-success/90'"
                >
                    <span v-if="isLoading" class="inline-block w-5 h-5 border-2 border-t-transparent border-white rounded-full animate-spin mr-2"></span>
                    {{ currentStep === steps[steps.length - 1]?.id ? t('transaction.create.create') : t('transaction.create.next') }}
                    <Icon name="arrow-right-1" size="xl" v-if="currentStep !== steps[steps.length - 1]?.id" />
                </button>
            </div>



            <!-- Error Message (keeping for backward compatibility) -->
            <div v-if="errorMessage" class="fixed bg-ex-danger text-white p-4 rounded-lg shadow-lg bottom-24 left-1/2 transform -translate-x-1/2 max-w-md z-50">
                {{ errorMessage }}
                <button @click="errorMessage = ''" class="absolute top-2 right-2 text-white font-bold">
                    ×
                </button>
            </div>
        </div>

        <!-- Onboarding Tour -->
        <OnboardingTour
            :key="currentTourName"
            :tour-name="currentTourName"
            :steps="currentTourSteps"
            :auto-start="true"
            @tour-completed="() => console.log('Transaction create tour completed')"
            @tour-skipped="() => console.log('Transaction create tour skipped')"
            @tour-closed="() => console.log('Transaction create tour closed')"
        />
    </ProfileLayoutWithTabs>

    <!-- Modals -->
    <CategoryModal
        v-model:show="showCategoryModal"
        :initial-data="{ category: productData.category }"
        :transaction-type="productData.transactionType"
        @save="handleCategorySelect"
    />

    <AddBuyerModal
        v-model:show="showAddBuyerModal"
        :role="productData.transactionType === 'service'
            ? (partiesData.role === 'buyer' ? 'Service Provider' : 'Client')
            : (partiesData.role === 'buyer' ? 'Seller' : 'Buyer')"
        :subtitle="$t('transaction.addBuyerModal.subtitle')"
        @save="handleBuyerSelect"
    />

    <!-- Popups -->
    <DeliveryAddressPopup
        :show="showDeliveryAddressPopup"
        :initial-data="{ address: deliveryData.address }"
        :role="partiesData.role"
        :parties-id="partiesData.role === 'buyer' ? partiesData.buyer?.id : partiesData.seller?.id"
        :buyer-id="partiesData.buyer?.id"
        :is-current-user-buyer="partiesData.role === 'buyer'"
        :countries="props.countries"
        :parcel-machine="deliveryData.parcelMachine"
        @close="showDeliveryAddressPopup = false"
        @save="handleAddressSelect"
    />

    <ShippingPopup
        :show="showShippingPopup"
        :initial-data="{ ...deliveryData.shipping, buyerCountry: deliveryData.buyerCountry }"
        :role="partiesData.role"
        :countries="props.countries"
        :parties-data="partiesData"
        :transaction-type="productData.transactionType"
        @close="showShippingPopup = false"
        @save="handleShippingSelect"
    />

    <TimeToConfirmPopup
        :show="showTimeToConfirmPopup"
        :initial-data="{ timeToConfirm: deliveryData.timeToConfirm }"
        @close="showTimeToConfirmPopup = false"
        @save="handleTimeToConfirmSelect"
    />

    <TimeToJoinPopup
        :show="showTimeToJoinPopup"
        :initial-data="{ timeToJoin: deliveryData.timeToJoin }"
        @close="showTimeToJoinPopup = false"
        @save="handleTimeToJoinSelect"
    />

    <PaymentDeadlinePopup
        :show="showPaymentDeadlinePopup"
        :initial-data="{ paymentDeadline: deliveryData.paymentDeadline }"
        :is-service="productData.transactionType === 'service'"
        @close="showPaymentDeadlinePopup = false"
        @save="handlePaymentDeadlineSelect"
    />

    <DescriptionPopup
        :show="showDescriptionPopup"
        :initial-data="{ description: deliveryData.description, files: deliveryData.files }"
        @close="showDescriptionPopup = false"
        @save="handleDescriptionSave"
    />

    <!-- Service-specific popups -->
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
