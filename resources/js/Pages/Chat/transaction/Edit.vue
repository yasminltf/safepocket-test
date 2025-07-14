<script setup>

/**
 * TODO: defining props
 * TODO: back button route on line 181, might need to be the chat screen
 * TODO: recheck parties section logic as now both buyer and seller are changeable
 * TODO: submitting the edit on line 105
 */

import Icon from "@/Components/Icon.vue";
import {computed, ref, defineProps} from "vue";
import TextInput from "@/Components/TextInput.vue";
import ShippingPopup from "@/Components/Popups/Transaction/ShippingPopup.vue";
import ProfileLayoutWithTabs from "@/Layouts/ProfileLayoutWithTabs.vue";
import CategoryModal from "@/Components/Modals/CategoryModal.vue";
import PriceInput from "@/Components/PriceInput.vue";
import TimeToConfirmPopup from "@/Components/Popups/Transaction/TimeToConfirmPopup.vue";
import DeliveryAddressPopup from "@/Components/Popups/Transaction/DeliveryAddressPopup.vue";
import DescriptionPopup from "@/Components/Popups/Transaction/DescriptionPopup.vue";
import AddBuyerModal from "@/Components/Modals/AddBuyerModal.vue";
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    chatId: Number,
    transaction: {
        type: Object,
        default: {
            product: {
                title: 'MacBook Air 13-inch with M2 chip',
                categoryName: 'laptop',
                categoryId: 5,
                link: 'apple.com/shop/buy-mac/macbook-air/13-inch-m2',
                price: 999.09,
                condition: 'new'
            },
            parties: {
                buyer: {
                    image: 'https://i.pravatar.cc/150?img=7',
                    name: 'Emma Stone',
                    username: 'emmastone',
                    isVerified: true,
                },
                seller: {
                    image: 'https://i.pravatar.cc/150?img=6',
                    name: 'Diana Andreson',
                    username: 'emmastone',
                    isVerified: true,
                },
            },
            address: '',
            shipping: {
                payer: 'buyer',
                timeToPost: '2h',
                provider: null,
                cost: 0
            },
            timeToConfirm: '1h',
            description: '',
            files: []
        },
    },
});

const steps = [
    { id: 'product', name: t('transaction.tabs.product'), icon: 'box-tick' },
    { id: 'parties', name: t('transaction.tabs.parties'), icon: 'profile-2user' },
    { id: 'delivery', name: t('transaction.tabs.delivery'), icon: 'truck-time' }
];

const currentStep = ref('product');
const isCurrentStep = (step) => currentStep.value === step;
const goToStep = (step) => {
    currentStep.value = step;
};

const canProceed = computed(() => {
    switch (currentStep.value) {
        case 'product':
            return props.transaction.product.categoryId &&
                props.transaction.product.title &&
                props.transaction.product.price;
        case 'parties':
            return (props.transaction.parties.buyer && props.transaction.parties.seller) &&
                (props.transaction.parties.seller.name && props.transaction.parties.seller.username) &&
                (props.transaction.parties.buyer.name && props.transaction.parties.buyer.username);
        case 'delivery':
            return props.transaction.address &&
                props.transaction.shipping.provider &&
                props.transaction.timeToConfirm;
        default:
            return false;
    }
});

const isLoading = ref(false);
const errorMessage = ref('');

const handleNext = () => {
    const currentIndex = steps.findIndex(step => step.id === currentStep.value);
    if (currentIndex < steps.length - 1) {
        currentStep.value = steps[currentIndex + 1].id;
    } else {
        console.log('submit the edit');
    }
};

const handlePrevious = () => {
    const currentIndex = steps.findIndex(step => step.id === currentStep.value);
    if (currentIndex > 0) {
        currentStep.value = steps[currentIndex - 1].id;
    }
};

// Add modal states
const showCategoryModal = ref(false);
const showAddBuyerModal = ref(false);
const userModalSelectionRole = ref('seller');
const showShippingModal = ref(false);
const showDeliveryAddressModal = ref(false);
const showTimeToConfirmModal = ref(false);
const showDescriptionModal = ref(false);

// Add popup states
const showDeliveryAddressPopup = ref(false);
const showShippingPopup = ref(false);
const showTimeToConfirmPopup = ref(false);
const showDescriptionPopup = ref(false);
const showCanPopup = ref(true);

const handleBuyerSelect = (data) => {
    if (userModalSelectionRole.value === 'buyer') {
        props.transaction.parties.seller = data.user;
    } else {
        props.transaction.parties.buyer = data.user;
    }
};

// Add modal handlers
const handleCategorySelect = (data) => {
    props.transaction.product.categoryName = data.categoryName;
    props.transaction.product.categoryId = data.categoryId;
};

const handleShippingSelect = (data) => {
    props.transaction.shipping = data;
};

const handleAddressSelect = (data) => {
    props.transaction.address = data.address;
};

const handleTimeToConfirmSelect = (data) => {
    props.transaction.timeToConfirm = data.timeToConfirm;
};

const handleDescriptionSave = (data) => {
    props.transaction.description = data.description;
    props.transaction.files = data.files;
};

const formatPrice = () => {
    if (props.transaction.product.price)
    {
        // Convert to number and fix to 2 decimal places
        const formattedPrice = Number(props.transaction.product.price).toFixed(2);
        // Update the value only if it's different to avoid cursor jumping
        if (formattedPrice !== props.transaction.product.price)
        {
            props.transaction.product.price = formattedPrice;
        }
    }
};

</script>

<template>
    <ProfileLayoutWithTabs
        :title="transaction.product.title"
        :tabs="steps"
        :activeTab="currentStep"
        :backButtonRoute="$page.props.prevUrl || route('dashboard')"
    >
        <div class="min-h-screen bg-ex-white dark:bg-dark-ex-gray1 text-ex-black1 dark:text-dark-ex-black1">
            <!-- Content -->
            <div class="p-4 overflow-y-auto h-[calc(100vh-180px)]">
                <!-- Product Step -->
                <div v-show="isCurrentStep('product')" class="space-y-4 pb-20">
                    <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showCategoryModal = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="Category-3" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.product.category') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ transaction.product.categoryName || t('transaction.create.product.categoryDescription') }}</div>
                                </div>
                            </div>
                            <div :class="transaction.product.categoryId ? 'text-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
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
                            <div :class="transaction.product.title ? 'text-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                        <TextInput
                            v-model="transaction.product.title"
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
                                    :class="transaction.product.condition === 'new' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : 'text-ex-gray5 dark:text-dark-ex-gray5'"
                                    @click="transaction.product.condition = 'new'"
                                >
                                    {{ t('transaction.create.product.new') }}
                                </button>
                                <button
                                    class="py-1 px-4 rounded-xl text-sm"
                                    :class="transaction.product.condition === 'used' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : 'text-ex-gray5 dark:text-dark-ex-gray5'"
                                    @click="transaction.product.condition = 'used'"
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
                            <div :class="transaction.product.link ? 'text-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                        <TextInput
                            v-model="transaction.product.link"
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
                            <div :class="transaction.product.price ? 'text-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                        <PriceInput
                            v-model="transaction.product.price"
                            label="Price"
                            placeholder="Enter product price"
                        />
                    </div>
                </div>

                <!-- Parties Step -->
                <div v-show="isCurrentStep('parties')" class="space-y-4 pb-20">
                    <div class="flex max-[416px]:flex-col max-[416px]:gap-[25px] items-center justify-between bg-ex-gray1 dark:bg-dark-ex-white rounded-xl pt-[45px] p-4 relative">

                        <div class="flex flex-col gap-1.5 items-center parties-card">
                            <span class="font-medium text-[14px] text-[#F7F7FB]">Buyer</span>
                            <span class="flex items-center justify-center">
                                <div class="arrow-container">
                                    <Icon name="arrow-down" class="arrow arrow-1" />
                                    <Icon name="arrow-down" class="arrow arrow-2" />
                                    <Icon name="arrow-down" class="arrow arrow-3" />
                                </div>
                            </span>
                            <div @click="showAddBuyerModal = true; userModalSelectionRole = 'buyer'"
                                class="parties-card-info rounded-[25px] border border-solid border-[#272727] bg-[#1A1A1A] py-5 px-3.5 flex flex-col items-center gap-3.5">
                                <div class="rounded-full border border-solid border-[#FFFFFF1A] w-[77px] h-[77px]">
                                    <img :src="transaction.parties.buyer.image" :alt="transaction.parties.buyer.name" class="w-full h-full rounded-full">
                                </div>
                                <div class="flex flex-col items-center">
                                    <div class="flex justify-center gap-1">
                                        <span class="font-medium text-[15px] text-[#F7F7FB]">{{ transaction.parties.buyer.name }}</span>
                                        <span v-if="transaction.parties.buyer.isVerified" class="flex items-center justify-center">
                                            <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <mask id="mask0_3299_39714" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="18" height="19">
                                                <path d="M15.9599 8.47611L14.9626 7.31744C14.7719 7.09744 14.6179 6.68677 14.6179 6.39344V5.14677C14.6179 4.36944 13.9799 3.73144 13.2026 3.73144H11.9559C11.6699 3.73144 11.2519 3.57744 11.0319 3.38677L9.87323 2.38944C9.36723 1.95677 8.53857 1.95677 8.02523 2.38944L6.8739 3.39411C6.6539 3.57744 6.2359 3.73144 5.9499 3.73144H4.68123C3.9039 3.73144 3.2659 4.36944 3.2659 5.14677V6.40077C3.2659 6.68677 3.1119 7.09744 2.92857 7.31744L1.93857 8.48344C1.51323 8.98944 1.51323 9.81077 1.93857 10.3168L2.92857 11.4828C3.1119 11.7028 3.2659 12.1134 3.2659 12.3994V13.6534C3.2659 14.4308 3.9039 15.0688 4.68123 15.0688H5.9499C6.2359 15.0688 6.6539 15.2228 6.8739 15.4134L8.03257 16.4108C8.53857 16.8434 9.36723 16.8434 9.88057 16.4108L11.0392 15.4134C11.2592 15.2228 11.6699 15.0688 11.9632 15.0688H13.2099C13.9872 15.0688 14.6252 14.4308 14.6252 13.6534V12.4068C14.6252 12.1208 14.7792 11.7028 14.9699 11.4828L15.9672 10.3241C16.3926 9.81811 16.3926 8.98211 15.9599 8.47611ZM11.9999 8.01411L8.4579 11.5561C8.35523 11.6588 8.2159 11.7174 8.06923 11.7174C7.92257 11.7174 7.78323 11.6588 7.68057 11.5561L5.9059 9.78144C5.69323 9.56877 5.69323 9.21677 5.9059 9.00411C6.11857 8.79144 6.47057 8.79144 6.68323 9.00411L8.06923 10.3901L11.2226 7.23677C11.4352 7.02411 11.7872 7.02411 11.9999 7.23677C12.2126 7.44944 12.2126 7.80144 11.9999 8.01411Z" fill="#717375"/>
                                                </mask>
                                                <g mask="url(#mask0_3299_39714)">
                                                <rect width="17.6" height="17.6" transform="translate(0.150024 0.600342)" fill="#22D15E"/>
                                                </g>
                                            </svg>
                                        </span>
                                    </div>
                                    <span class="font-medium text-[12px] text-[#717375]">@{{ transaction.parties.buyer.username }}</span>
                                </div>
                            </div>
                        </div>

                        <span class="flex items-center justify-center max-[416px]:rotate-[90deg] min-[416px]:translate-y-[35px]">
                            <svg width="26" height="25" viewBox="0 0 26 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_3299_39725" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="26" height="25">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M4.20523 17.0912C4.3262 16.9236 4.60405 16.6534 4.60405 16.6534C5.58731 15.6043 8.03288 14.0242 9.27363 13.5167C9.27363 13.5061 10.0114 13.2052 10.3623 13.1934H10.409C10.9467 13.1934 11.4497 13.4943 11.7072 13.9781C11.8134 14.1776 11.9121 14.6627 11.9597 14.8968C11.9755 14.9743 11.9857 15.0243 11.9887 15.0272C12.0941 15.7188 12.1635 16.7797 12.1635 17.9444C12.1635 19.167 12.0941 20.2739 11.9647 20.9548C11.9647 20.9666 11.8366 21.5885 11.7539 21.7962C11.6258 22.0959 11.391 22.3496 11.0988 22.5113C10.8653 22.6269 10.6186 22.6836 10.3623 22.6836C10.0928 22.673 9.5898 22.4995 9.391 22.4193C8.07959 21.9118 5.57533 20.2515 4.61602 19.2366C4.50903 19.1312 4.39695 19.0112 4.31896 18.9277C4.27734 18.8832 4.24544 18.849 4.22919 18.833C4.03038 18.5793 3.92499 18.2677 3.92499 17.9326C3.92499 17.634 4.0184 17.3343 4.20523 17.0912ZM11.1465 6.31973C11.6746 6.31973 12.1022 6.74102 12.1022 7.26144C12.1022 7.78185 11.6746 8.20314 11.1465 8.20314L6.52947 8.46276C5.85638 8.46276 5.31145 7.92464 5.31145 7.26144C5.31145 6.59823 5.85638 6.06129 6.52947 6.06129L11.1465 6.31973ZM14.246 3.40435C14.3754 3.10461 14.6089 2.85089 14.9012 2.68922C15.1347 2.57357 15.3814 2.51693 15.6389 2.51693C15.9072 2.52755 16.4114 2.70102 16.6102 2.78244C17.9205 3.2887 20.4248 4.95025 21.3853 5.96394C21.4897 6.06758 21.5996 6.18529 21.6773 6.26856L21.6773 6.26862L21.6773 6.26865L21.6774 6.26872L21.6779 6.26925C21.7211 6.31553 21.7543 6.35109 21.771 6.36753C21.9698 6.62242 22.0752 6.93278 22.0752 7.26675C22.0752 7.56767 21.9817 7.8674 21.7937 8.10932C21.6739 8.27689 21.3961 8.54713 21.3961 8.54713C20.414 9.5974 17.9672 11.1763 16.7264 11.6838C16.7264 11.6956 15.9898 11.9953 15.6389 12.0071H15.5922C15.0533 12.0071 14.5503 11.7074 14.2928 11.2224C14.1877 11.0233 14.0887 10.5397 14.0407 10.3051L14.0407 10.3051L14.0407 10.3051L14.0407 10.3051L14.0407 10.305C14.0246 10.2267 14.0143 10.1762 14.0113 10.1733C13.9059 9.48175 13.8364 8.42086 13.8364 7.25612C13.8364 6.03356 13.9059 4.92665 14.0353 4.24574C14.0353 4.23512 14.1634 3.61204 14.246 3.40435ZM13.898 17.939C13.898 18.4594 14.3256 18.8807 14.8537 18.8807L19.4706 19.1403C20.1437 19.1403 20.6886 18.6022 20.6886 17.939C20.6886 17.2758 20.1437 16.7388 19.4706 16.7388L14.8537 16.9973C14.3256 16.9973 13.898 17.4185 13.898 17.939Z" fill="#717375"/>
                                </mask>
                                <g mask="url(#mask0_3299_39725)">
                                    <rect width="24.2" height="24.2" transform="matrix(0 -1 1 0 0.899994 24.7002)" fill="#717375"/>
                                </g>
                            </svg>
                        </span>

                        <div class="flex flex-col gap-1.5 items-center parties-card">
                            <span class="font-medium text-[14px] text-[#F7F7FB]">Seller</span>
                            <div class="arrow-container">
                                <Icon name="arrow-down" class="arrow arrow-1" />
                                <Icon name="arrow-down" class="arrow arrow-2" />
                                <Icon name="arrow-down" class="arrow arrow-3" />
                            </div>
                            <div @click="showAddBuyerModal = true; userModalSelectionRole = 'seller'"
                                class="parties-card-info rounded-[25px] border border-solid border-[#272727] bg-[#1A1A1A] py-5 px-3.5 flex flex-col items-center gap-3.5">
                                <div class="rounded-full border border-solid border-[#FFFFFF1A] w-[77px] h-[77px]">
                                    <img :src="transaction.parties.seller.image" :alt="transaction.parties.seller.name" class="w-full h-full rounded-full">
                                </div>
                                <div class="flex flex-col items-center">
                                    <div class="flex justify-center gap-1">
                                        <span class="font-medium text-[15px] text-[#F7F7FB]">{{ transaction.parties.seller.name }}</span>
                                        <span v-if="transaction.parties.seller.isVerified" class="flex items-center justify-center">
                                            <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <mask id="mask0_3299_39714" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="18" height="19">
                                                <path d="M15.9599 8.47611L14.9626 7.31744C14.7719 7.09744 14.6179 6.68677 14.6179 6.39344V5.14677C14.6179 4.36944 13.9799 3.73144 13.2026 3.73144H11.9559C11.6699 3.73144 11.2519 3.57744 11.0319 3.38677L9.87323 2.38944C9.36723 1.95677 8.53857 1.95677 8.02523 2.38944L6.8739 3.39411C6.6539 3.57744 6.2359 3.73144 5.9499 3.73144H4.68123C3.9039 3.73144 3.2659 4.36944 3.2659 5.14677V6.40077C3.2659 6.68677 3.1119 7.09744 2.92857 7.31744L1.93857 8.48344C1.51323 8.98944 1.51323 9.81077 1.93857 10.3168L2.92857 11.4828C3.1119 11.7028 3.2659 12.1134 3.2659 12.3994V13.6534C3.2659 14.4308 3.9039 15.0688 4.68123 15.0688H5.9499C6.2359 15.0688 6.6539 15.2228 6.8739 15.4134L8.03257 16.4108C8.53857 16.8434 9.36723 16.8434 9.88057 16.4108L11.0392 15.4134C11.2592 15.2228 11.6699 15.0688 11.9632 15.0688H13.2099C13.9872 15.0688 14.6252 14.4308 14.6252 13.6534V12.4068C14.6252 12.1208 14.7792 11.7028 14.9699 11.4828L15.9672 10.3241C16.3926 9.81811 16.3926 8.98211 15.9599 8.47611ZM11.9999 8.01411L8.4579 11.5561C8.35523 11.6588 8.2159 11.7174 8.06923 11.7174C7.92257 11.7174 7.78323 11.6588 7.68057 11.5561L5.9059 9.78144C5.69323 9.56877 5.69323 9.21677 5.9059 9.00411C6.11857 8.79144 6.47057 8.79144 6.68323 9.00411L8.06923 10.3901L11.2226 7.23677C11.4352 7.02411 11.7872 7.02411 11.9999 7.23677C12.2126 7.44944 12.2126 7.80144 11.9999 8.01411Z" fill="#717375"/>
                                                </mask>
                                                <g mask="url(#mask0_3299_39714)">
                                                <rect width="17.6" height="17.6" transform="translate(0.150024 0.600342)" fill="#22D15E"/>
                                                </g>
                                            </svg>
                                        </span>
                                    </div>
                                    <span class="font-medium text-[12px] text-[#717375]">@{{ transaction.parties.seller.username }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Step -->
                <div v-show="isCurrentStep('delivery')" class="space-y-4 pb-20">
                    <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showDeliveryAddressPopup = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="routing" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.delivery.deliveryAddress') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                        {{ transaction.address ? (transaction.address.title || transaction.address) : t('transaction.create.delivery.deliveryAddressDescription') }}
                                    </div>
                                </div>
                            </div>
                            <div :class="transaction.address ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>

                    <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showShippingPopup = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="truck-time" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.delivery.shipping') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                        {{ transaction.shipping.timeToPost ? transaction.shipping.timeToPost + ' | ' : '' }}
                                        {{ transaction.shipping.provider ? transaction.shipping.provider.name : t('transaction.create.delivery.shippingDescription') }}
                                    </div>
                                </div>
                            </div>
                            <div :class="transaction.shipping.provider ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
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
                                        {{ transaction.timeToConfirm ? `${transaction.timeToConfirm}` : t('transaction.create.delivery.timeToConfirmDescription') }}
                                    </div>
                                </div>
                            </div>
                            <div :class="transaction.timeToConfirm ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>

                    <div class="bg-ex-gray1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showDescriptionPopup = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="Edit-Square-3" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">{{ t('transaction.create.delivery.descriptionAndFile') }}</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-sm">
                                        {{ transaction.description ? t('transaction.create.delivery.descriptionAdded') : t('transaction.create.delivery.descriptionAndFileDescription') }}
                                    </div>
                                </div>
                            </div>
                            <div :class="transaction.description ? 'text-ex-success dark:text-dark-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="fixed lg:w-[40%] mx-auto bottom-0 left-0 right-0 p-4 rounded-t-3xl flex gap-4 bg-ex-gray1 dark:bg-dark-ex-white">
                <button
                    v-if="currentStep !== steps[0].id"
                    @click="handlePrevious"
                    class="flex-1 font-bold rounded-xl py-4 flex items-center justify-center gap-2 bg-ex-success dark:bg-dark-ex-success text-white"
                    :disabled="isLoading"
                >
                    <Icon name="arrow-left" size="xl" />
                    {{ t('transaction.create.previous') }}
                </button>
                <button
                    @click="handleNext"
                    class="flex-1 font-bold rounded-xl py-4 flex items-center justify-center gap-2"
                    :disabled="!canProceed || isLoading"
                    :class="canProceed && !isLoading ? 'bg-ex-success dark:bg-dark-ex-success text-white' : 'bg-ex-gray1 dark:bg-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-gray4'"
                >
                    <span v-if="isLoading" class="inline-block w-5 h-5 border-2 border-t-transparent border-white rounded-full animate-spin mr-2"></span>
                    {{ currentStep === steps[steps.length - 1].id ? t('transaction.create.create') : t('transaction.create.next') }}
                    <Icon name="arrow-right-1" size="xl" v-if="currentStep !== steps[steps.length - 1].id" />
                </button>
            </div>

            <!-- Error Message -->
            <div v-if="errorMessage" class="fixed bg-ex-danger text-white p-4 rounded-lg shadow-lg bottom-24 left-1/2 transform -translate-x-1/2 max-w-md z-50">
                {{ errorMessage }}
                <button @click="errorMessage = ''" class="absolute top-2 right-2 text-white font-bold">
                    ×
                </button>
            </div>
        </div>
    </ProfileLayoutWithTabs>

    <!-- Modals -->
    <CategoryModal
        v-model:show="showCategoryModal"
        :initial-data="{ category: {id: transaction.product.categoryId, name: transaction.product.categoryName} }"
        @save="handleCategorySelect"
    />

    <AddBuyerModal
        v-model:show="showAddBuyerModal"
        :role="userModalSelectionRole"
        :subtitle="$t('transaction.addBuyerModal.subtitle')"
        @save="handleBuyerSelect"
    />

    <!-- Popups -->
    <DeliveryAddressPopup
        :show="showDeliveryAddressPopup"
        :initial-data="{ address: transaction.address }"
        :role="userModalSelectionRole"
        :parties-id="userModalSelectionRole === 'buyer' ? transaction.parties.seller?.id : transaction.parties.buyer?.id"
        @close="showDeliveryAddressPopup = false"
        @save="handleAddressSelect"
    />

    <ShippingPopup
        :show="showShippingPopup"
        :initial-data="transaction.shipping"
        :role="userModalSelectionRole"
        @close="showShippingPopup = false"
        @save="handleShippingSelect"
    />

    <TimeToConfirmPopup
        :show="showTimeToConfirmPopup"
        :initial-data="{ timeToConfirm: transaction.timeToConfirm }"
        @close="showTimeToConfirmPopup = false"
        @save="handleTimeToConfirmSelect"
    />

    <DescriptionPopup
        :show="showDescriptionPopup"
        :initial-data="{ description: transaction.description, files: transaction.files }"
        @close="showDescriptionPopup = false"
        @save="handleDescriptionSave"
    />

</template>

<style scoped>
.parties-card:hover .parties-card-info
{
    border-color: #22D15E;
}

.arrow-container {
    display: flex;
    flex-direction: column;
}

.arrow {
    color: #F7F7FB;
    animation: fadeWave 1.5s infinite ease-in-out;
}

.arrow-1 {
    opacity: 0.2;
    animation-delay: 0s;
}
.arrow-2 {
    opacity: 0.5;
    animation-delay: 0.5s;
    margin-top: -9px;
}
.arrow-3 {
    opacity: 1;
    animation-delay: 1s;
    margin-top: -9px;
}

@keyframes fadeWave {
    0%, 100% {
        opacity: 0.2;
    }
    50% {
        opacity: 1;
    }
}

@keyframes fadeWave {
    0% { opacity: 0.2; }
    50% { opacity: 1; }
    100% { opacity: 0.2; }
}
</style>
