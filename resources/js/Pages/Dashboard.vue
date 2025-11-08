<script setup>
import { ref, inject, onMounted, onUnmounted, watch } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import Icon from '@/Components/Icon.vue';
import CreateTransactionModal from '@/Components/CreateTransactionModal.vue';
import NewTransactionButton from '@/Components/NewTransactionButton.vue';
import TransactionBlock from '@/Components/Transaction/TransactionBlock.vue';
import OnboardingTour from '@/Components/OnboardingTour.vue';
import axios from 'axios'; // Added axios import

const props = defineProps({
    balance: Number,
    transactions: Array,
    transactionStats: Object,
    canCreateTransaction: Boolean,
    languages: {
        type: Array,
        default: () => []
    }
});

const isCollapsed = inject('isCollapsed');

const balance = ref(props.balance);
const transactions = ref(props.transactions);
const transactionStats = ref(props.transactionStats);
const expandedTransactions = ref(new Set());
const expandedSteps = ref(new Set());

const toggleTransaction = (id) => {
    if (expandedTransactions.value.has(id)) {
        expandedTransactions.value.delete(id);
        // Close all steps when transaction is collapsed
        transactions.find(t => t.id === id)?.steps.forEach(step => {
            expandedSteps.value.delete(`${id}-${step.id}`);
        });
    } else {
        expandedTransactions.value.add(id);
    }
};

const toggleStep = (transactionId, stepId) => {
    const stepKey = `${transactionId}-${stepId}`;
    if (expandedSteps.value.has(stepKey)) {
        expandedSteps.value.delete(stepKey);
    } else {
        expandedSteps.value.add(stepKey);
    }
};

const isStepExpanded = (transactionId, stepId) => {
    return expandedSteps.value.has(`${transactionId}-${stepId}`);
};

const showCreateTransactionModal = ref(false);

const openCreateTransactionModal = () => {
    showCreateTransactionModal.value = true;
    checkForModals();
};

const closeCreateTransactionModal = () => {
    showCreateTransactionModal.value = false;
    checkForModals();
};

const canCreateTransaction = ref(props.canCreateTransaction);

// Language dropdown functionality
const showLanguageDropdown = ref(false);
const languages = ref({});
const currentLanguage = ref(localStorage.getItem('language') || usePage().props.locale || 'en');
const isModalOpen = ref(false);

// Watch showCreateTransactionModal to update modal state
watch(showCreateTransactionModal, () => {
    checkForModals();
});

// Map language props to object format
props.languages.forEach((language) => {
    languages.value[language.key] = {
        name: language.name,
        active: language.active
    };
});

// Flag mapping for language codes
const flagMap = {
    'en': 'us-flag.svg',
    'et': 'et-flag.svg',
    'ru': 'ru-flag.svg',
    'lv': 'lv-flag.svg',
    'lt': 'lt-flag.svg',
};

const handleLanguageChange = (lang) => {
    currentLanguage.value = lang;
    localStorage.setItem('language', lang);
    
    router.post(route('profile.update-language'), { language: lang }, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            showLanguageDropdown.value = false;
        },
        onError: () => {
            currentLanguage.value = usePage().props.locale;
            localStorage.setItem('language', usePage().props.locale);
        }
    });
};

// Close dropdown when clicking outside
const handleClickOutside = (event) => {
    if (!event.target.closest('.language-dropdown-container')) {
        showLanguageDropdown.value = false;
    }
};

// Tour configuration
const dashboardTourSteps = [
    {
        key: 'welcome',
        selector: null, // No specific element, centered
        position: 'center'
    },
    {
        key: 'balance',
        selector: '[data-tour="wallet-balance"]',
        position: 'bottom'
    },
    {
        key: 'createTransaction',
        selector: '[data-tour="create-transaction"]',
        position: 'top'
    },
    {
        key: 'transactions',
        selector: '[data-tour="transaction-history"]',
        position: 'top'
    }
];

// Check if user can actually create a transaction (including limits)
const canActuallyCreateTransaction = ref(false);

// Watch for modals being opened/closed
const checkForModals = () => {
    // Check local modal state first
    if (showCreateTransactionModal.value) {
        isModalOpen.value = true;
        return;
    }
    
    // Check for modal backdrops - BaseModal creates a fixed inset-0 element with backdrop-blur
    // Look for divs that are fixed, cover the screen, and have backdrop blur
    const fixedElements = document.querySelectorAll('div[class*="fixed"]');
    isModalOpen.value = Array.from(fixedElements).some(el => {
        const style = window.getComputedStyle(el);
        const classes = el.className || '';
        
        // Check if it's a modal backdrop (fixed, covers screen, has backdrop)
        const isFixed = style.position === 'fixed';
        const hasBackdrop = style.backdropFilter !== 'none' || 
                           style.webkitBackdropFilter !== 'none' ||
                           classes.includes('backdrop-blur');
        const isVisible = style.display !== 'none' && 
                         style.visibility !== 'hidden' && 
                         parseFloat(style.opacity || '1') > 0;
        
        // Check if it covers the screen (inset-0 or similar)
        const rect = el.getBoundingClientRect();
        const coversScreen = rect.width >= window.innerWidth * 0.9 && 
                            rect.height >= window.innerHeight * 0.9;
        
        return isFixed && hasBackdrop && coversScreen && isVisible;
    });
};

// MutationObserver to watch for modal changes
let modalObserver = null;

// Check transaction limits when component mounts
onMounted(async () => {
    // Add click outside listener
    document.addEventListener('click', handleClickOutside);
    
    // Set up modal observer
    modalObserver = new MutationObserver(() => {
        checkForModals();
    });
    
    // Observe the body for modal additions/removals
    modalObserver.observe(document.body, {
        childList: true,
        subtree: true,
        attributes: true,
        attributeFilter: ['class', 'style']
    });
    
    // Initial check
    checkForModals();
    
    try {
        const response = await axios.get('/api/user/transaction-limits');
        const requirements = response.data;
        
        // User can create if they have basic permissions AND haven't hit transaction limits
        canActuallyCreateTransaction.value = requirements.can_create;
    } catch (error) {
        console.error('Error checking transaction limits:', error);
        // Fallback to basic permission check
        canActuallyCreateTransaction.value = canCreateTransaction.value;
    }
});

// Handle transaction updates
const handleTransactionUpdated = (updatedTransaction = null) => {
    if (updatedTransaction) {
        // Update the specific transaction in the list
        const index = transactions.value.findIndex(t => t.id === updatedTransaction.id);
        if (index !== -1) {
            transactions.value[index] = updatedTransaction;
            console.log('Transaction updated in dashboard:', updatedTransaction.id);
        }
    } else {
        // Fallback to page reload if no specific transaction data provided
        window.location.reload();
    }
};

// Cleanup event listener on unmount
onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
    if (modalObserver) {
        modalObserver.disconnect();
    }
});
</script>

<template>
    <AppLayout>
        <!-- Language Dropdown - Top Left -->
        <div class="fixed top-4 left-4 language-dropdown-container" 
             :class="[
                 isCollapsed ? 'lg:left-[116px]' : 'lg:left-[296px]',
                 isModalOpen ? 'z-[30]' : 'z-[51]'
             ]">
            <div class="relative">
                <button
                    @click="showLanguageDropdown = !showLanguageDropdown"
                    class="flex items-center justify-center w-12 h-12 rounded-xl dark:bg-dark-ex-white bg-ex-white border border-ex-gray5 hover:border-ex-gray4 transition-colors"
                >
                    <img
                        v-if="flagMap[currentLanguage]"
                        :src="`/images/flags/${flagMap[currentLanguage]}`"
                        :alt="`${languages[currentLanguage]?.name || currentLanguage} flag`"
                        class="w-6 h-4 object-cover rounded-sm"
                    />
                    <Icon v-else name="translate" size="xl" class="text-ex-gray4" />
                </button>
                
                <!-- Dropdown Menu -->
                <div
                    v-if="showLanguageDropdown"
                    class="absolute left-0 mt-2 dark:bg-dark-ex-white bg-ex-white rounded-xl border border-ex-gray5 shadow-lg overflow-hidden w-auto z-50 p-1"
                >
                    <div
                        v-for="(lang, langKey) in languages"
                        :key="langKey"
                        v-show="lang.active"
                        @click="handleLanguageChange(langKey)"
                        class="flex items-center justify-center gap-2 px-2 py-2 mb-1 last:mb-0 cursor-pointer dark:bg-ex-black2 bg-ex-gray1 rounded-lg hover:bg-ex-gray2 dark:hover:bg-ex-black3 transition-colors"
                        :class="{ 'bg-ex-gray2 dark:bg-ex-black3': currentLanguage === langKey }"
                    >
                        <img
                            v-if="flagMap[langKey]"
                            :src="`/images/flags/${flagMap[langKey]}`"
                            :alt="`${lang.name} flag`"
                            class="w-6 h-4 object-cover rounded-sm"
                        />
                        <div v-else class="w-6 h-4 flex items-center justify-center">
                            <Icon name="translate" size="sm" class="text-ex-gray4" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <PageHeader
            :title="$t('dashboard.title')"
            :is-menu-collapsed="isCollapsed"
            :unread-count="$page.props.unreadNotificationsCount || 0"
            @toggle-menu="toggleMenu"
        />

        <CreateTransactionModal
            :show="showCreateTransactionModal"
            @close="closeCreateTransactionModal"
        />

        <!-- Onboarding Tour -->
        <!-- <OnboardingTour
            tour-name="dashboard"
            :steps="dashboardTourSteps"
        /> -->

        <div class="p-4 sm:p-6 pt-24 sm:pt-28 space-y-4 sm:space-y-6">
            <!-- Transaction Progress Section -->
            <div class="dark:bg-ex-black3 bg-ex-gray1 rounded-2xl p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4 sm:mb-6">
                    <div class="flex items-center gap-2 sm:gap-4">
                        <div class="w-8 h-8 sm:w-12 sm:h-12 flex items-center justify-center">
                            <i>
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.5712 25.2227C14.2951 24.6466 14.4121 23.5851 13.8354 22.8639C13.2566 22.1407 12.1939 22.0238 11.472 22.5999L8.80825 24.7292C8.08428 25.3053 7.9674 26.369 8.54404 27.0901C9.12076 27.8113 10.1855 27.9302 10.9074 27.352" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13.0086 29.9748C12.2847 30.5529 12.1678 31.6146 12.7445 32.3357C13.3212 33.0589 14.3858 33.1757 15.1078 32.5996L17.7716 30.4703C18.4955 29.8942 18.6124 28.8306 18.0357 28.1094C17.457 27.3883 16.3944 27.2694 15.6724 27.8476" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M15.1078 32.5998C14.3859 33.176 14.267 34.2397 14.8456 34.9608C15.4224 35.6819 16.485 35.8008 17.2089 35.2226L18.6991 34.0301C19.4211 33.454 19.5401 32.3923 18.9633 31.6712C18.3846 30.948 17.3219 30.8312 16.6 31.4073" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M26.1884 25.8314L28.092 27.3523C28.8139 27.9304 28.9329 28.9921 28.3562 29.7132C27.7774 30.4343 26.7146 30.5532 25.9928 29.9751L23.9279 28.3273" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M23.928 28.327L25.9928 29.9748C26.7147 30.5529 26.8337 31.6146 26.255 32.3358C25.6782 33.0589 24.6136 33.1757 23.8916 32.5996L21.8287 30.9498" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M21.8287 30.9502L22.8592 31.774C23.5811 32.3522 23.7001 33.4139 23.1233 34.135C22.5446 34.8582 21.4819 34.975 20.76 34.3989L19.2597 33.2003" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M35.6277 19.2039L36.8638 21.3876C37.1501 21.8952 36.9706 22.5499 36.4605 22.832L34.5549 23.8875C34.0447 24.1696 33.3954 23.9923 33.1091 23.4867L27.6161 13.771C27.3278 13.2633 27.5073 12.6106 28.0174 12.3287L29.925 11.2731C30.4352 10.9911 31.0825 11.1664 31.3689 11.674L32.4839 13.6441" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M30.0581 24.6206C30.5077 23.6497 31.4878 22.9305 32.613 22.6082" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M28.0921 27.352C28.8139 27.9302 29.8787 27.8113 30.4554 27.0901C31.0341 26.3691 30.9152 25.3053 30.1932 24.7292L27.8844 22.884C26.7632 21.9896 25.4968 20.9985 24.295 20.1363C22.1212 18.5791 21.0505 17.5437 18.3262 18.0916C16.2673 18.5066 14.6017 17.8781 14.1682 16.0953C13.8899 14.9491 14.8658 14.4153 16.7997 14.2441L19.885 13.968C20.4939 13.9137 20.8568 13.8573 21.8429 14.2018L23.7042 14.8524C24.9624 15.2916 24.7931 15.4084 26.1017 15.0297L28.0135 14.4757" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10.9819 12.3287L9.07637 11.2731C8.56624 10.9911 7.91689 11.1664 7.63056 11.674L2.13762 21.3876C1.84923 21.8953 2.02878 22.55 2.53884 22.832L4.44449 23.8875C4.95462 24.1696 5.60397 23.9923 5.8903 23.4867L11.3833 13.771C11.6716 13.2634 11.4921 12.6107 10.9819 12.3287Z" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14.1741 15.3882L10.9901 14.4656" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8.94335 24.6206C8.49162 23.6497 7.51162 22.9305 6.38643 22.6082" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M19.4997 8.62402V5.0001" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14.7529 10.1245L12.8574 7.117" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M24.2486 10.1245L26.142 7.117" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10.9074 27.3523L14.7448 24.2863C15.4667 23.7102 16.5314 23.829 17.1082 24.5502C17.6849 25.2714 17.5679 26.333 16.844 26.9112L13.0086 29.9751C12.2847 30.5532 11.222 30.4343 10.6453 29.7132C10.0665 28.9921 10.1856 27.9304 10.9074 27.3523Z" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M34.0528 16.4258V16.4238" stroke="#F7F7FB" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </i>
                        </div>
                        <div v-if="transactionStats.total > 0" class="flex items-baseline gap-2 sm:gap-3">
                            <span class="text-2xl sm:text-4xl font-bold text-ex-black1 dark:text-dark-ex-black4">{{ transactionStats.total }}</span>
                            <span class="text-base sm:text-xl text-ex-black1 dark:text-dark-ex-black4">{{ $t('dashboard.transactions.title') }}</span>
                        </div>
                        <div v-else class="flex items-baseline gap-2 sm:gap-3">
                            <span class="text-base sm:text-xl font-bold text-ex-black1 dark:text-dark-ex-black4">{{ $t('dashboard.transactions.noTransactions') }}</span>
                        </div>
                    </div>
                    <Link v-if="transactionStats.total > 0" :href="route('transaction.index')" class="text-sm sm:text-base dark:text-ex-gray0 text-ex-black1 hover:text-ex-white transition-colors">{{ $t('dashboard.transactions.seeDetails') }}</Link>
                </div>

                <div class="flex h-2 gap-2 rounded-full overflow-hidden mb-4 sm:mb-6">
                    <div v-if="transactionStats.total > 0" class="bg-ex-success rounded-full" :style="{ width: (transactionStats.successful / transactionStats.total * 100) + '%' }"></div>
                    <div v-if="transactionStats.total > 0" class="bg-ex-warning rounded-full" :style="{ width: (transactionStats.pending / transactionStats.total * 100) + '%' }"></div>
                    <div v-if="transactionStats.total > 0" class="bg-ex-error rounded-full" :style="{ width: (transactionStats.canceled / transactionStats.total * 100) + '%' }"></div>
                    <div v-else class="bg-ex-black0 w-full"></div>
                </div>

                <div class="flex justify-around gap-4 sm:gap-8 mb-4 sm:mb-6">
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <div class="w-3 h-1.5 sm:w-3.5 sm:h-2 rounded-full bg-ex-success"></div>
                        <span class="text-sm sm:text-base text-ex-black1 dark:text-dark-ex-black4">{{ transactionStats.successful }} {{ $t('dashboard.transactions.successful') }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <div class="w-3 h-1.5 sm:w-3.5 sm:h-2 rounded-full bg-ex-warning"></div>
                        <span class="text-sm sm:text-base text-ex-black1 dark:text-dark-ex-black4">{{ transactionStats.pending }} {{ $t('dashboard.transactions.pending') }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <div class="w-3 h-1.5 sm:w-3.5 sm:h-2 rounded-full bg-ex-error"></div>
                        <span class="text-sm sm:text-base text-ex-black1 dark:text-dark-ex-black4">{{ transactionStats.canceled }} {{ $t('dashboard.transactions.canceled') }}</span>
                    </div>
                </div>

                <div data-tour="create-transaction">
                    <NewTransactionButton
                        v-if="!canCreateTransaction"
                        @click="openCreateTransactionModal"
                        icon="Plus-3"
                        width="w-full sm:w-[300px] mx-auto"
                    >
                        {{ $t('dashboard.transactions.createNew') }}
                    </NewTransactionButton>
                    <NewTransactionButton
                        v-else-if="!canActuallyCreateTransaction"
                        @click="openCreateTransactionModal"
                        icon="Plus-3"
                        width="w-full sm:w-[300px] mx-auto"
                    >
                        {{ $t('dashboard.transactions.createNew') }}
                    </NewTransactionButton>
                    <Link v-else :href="route('transaction.create')">
                        <NewTransactionButton
                            icon="Plus-3"
                            width="w-full sm:w-[300px] mx-auto"
                        >
                            {{ $t('dashboard.transactions.createNew') }}
                        </NewTransactionButton>
                    </Link>
                </div>
            </div>

            <!-- Balance Card -->
            <div data-tour="wallet-balance" class="dark:bg-ex-black3 bg-ex-gray1 rounded-2xl p-4 sm:p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center dark:text-ex-gray0 text-ex-gray4">
                            <Icon name="Wallet-3" size="4xl" />
                        </div>
                        <div class="flex flex-col">
                            <span class="text-base sm:text-lg text-ex-black1 dark:text-dark-ex-black4">{{ $t('dashboard.wallet.title') }}</span>
                            <span class="text-sm sm:text-base text-ex-black1 dark:text-dark-ex-black4">{{ $t('dashboard.wallet.balance') }}</span>
                        </div>
                    </div>
                    <div class="text-2xl sm:text-3xl font-bold text-ex-black1 dark:text-dark-ex-black4">{{ $t('currency.euro') }} {{ balance.toFixed(2) }}</div>
                </div>
            </div>

            <!-- Transaction History -->
            <div data-tour="transaction-history" class="dark:bg-ex-black3 bg-ex-gray1 rounded-2xl p-4 sm:p-6">
                <div class="flex items-center justify-between mb-2 sm:mb-3">
                    <div class="flex items-center gap-1">
                        <div class="w-8 h-8 sm:w-12 sm:h-12 flex items-center justify-center">
                            <i>
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <mask id="mask0_1000_60487" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="22" height="22">
                                        <path d="M12.1709 7.20085C12.1709 6.82115 11.8631 6.51335 11.4834 6.51335C11.1037 6.51335 10.7959 6.82115 10.7959 7.20085V9.52688C10.7959 11.057 11.5991 12.4749 12.9116 13.2615L14.5578 14.2483C14.8835 14.4435 15.3058 14.3377 15.501 14.0121C15.6962 13.6864 15.5904 13.2641 15.2647 13.0689L13.6185 12.0822C12.7205 11.5439 12.1709 10.5738 12.1709 9.52688V7.20085Z" fill="#717375"/>
                                        <path d="M5.75872 16.0918C5.37902 16.0918 5.07122 16.3996 5.07122 16.7793C5.07122 17.159 5.37902 17.4668 5.75872 17.4668C6.13841 17.4668 6.45065 17.159 6.45065 16.7793C6.45065 16.3996 6.13841 16.0918 5.75872 16.0918Z" fill="#717375"/>
                                        <path d="M7.39422 17.6172C7.01452 17.6172 6.70672 17.925 6.70672 18.3047C6.70672 18.6844 7.01452 18.9922 7.39422 18.9922C7.77056 18.9922 8.08615 18.6829 8.08615 18.3047C8.08615 17.9265 7.77056 17.6172 7.39422 17.6172Z" fill="#717375"/>
                                        <path d="M9.50953 18.5339C9.12984 18.5339 8.82203 18.8417 8.82203 19.2214C8.82203 19.601 9.12984 19.9089 9.50953 19.9089C9.88923 19.9089 10.2015 19.601 10.2015 19.2214C10.2015 18.8417 9.88923 18.5339 9.50953 18.5339Z" fill="#717375"/>
                                        <path d="M4.17617 10.9991C4.17617 6.72209 7.64338 3.25488 11.9204 3.25488C16.1974 3.25488 19.6646 6.72209 19.6646 10.9991C19.6646 15.2761 16.1974 18.7433 11.9204 18.7433C11.5407 18.7433 11.2329 19.0511 11.2329 19.4308C11.2329 19.8105 11.5407 20.1183 11.9204 20.1183C16.9568 20.1183 21.0396 16.0355 21.0396 10.9991C21.0396 5.9627 16.9568 1.87988 11.9204 1.87988C6.88399 1.87988 2.80117 5.9627 2.80117 10.9991C2.80117 11.4327 2.83392 11.8656 2.89367 12.2931C2.9217 12.4936 2.95568 12.693 2.99501 12.8906C3.06758 13.2552 3.15838 13.6139 3.26369 13.9636C3.20845 13.928 3.15291 13.8911 3.09738 13.8532C2.75155 13.6172 2.41898 13.36 2.10602 13.0818C1.82317 12.8286 1.38827 12.8522 1.135 13.1351C0.881694 13.4179 0.905643 13.8525 1.18849 14.1059C1.54594 14.4251 1.92655 14.7189 2.32232 14.989C2.63086 15.1995 2.99103 15.419 3.34747 15.5702C3.66886 15.7065 4.14056 15.8559 4.59407 15.7198L4.61198 15.7142C5.0583 15.567 5.35509 15.1688 5.53414 14.88C5.73598 14.5545 5.90508 14.1701 6.03826 13.8216C6.17327 13.4684 6.28065 13.1273 6.35394 12.8763C6.39524 12.735 6.43447 12.593 6.47029 12.4501C6.56055 12.0813 6.33474 11.7092 5.96593 11.6189C5.79137 11.5762 5.61604 11.6044 5.4702 11.6851C5.29301 11.7831 5.17798 11.9518 5.12911 12.1456C5.11766 12.1906 5.07714 12.3415 5.0341 12.4908C4.96734 12.7193 4.8715 13.023 4.75387 13.3308C4.70869 13.449 4.66157 13.5644 4.6131 13.6741C4.50335 13.3229 4.41076 12.9638 4.33946 12.6014C4.23558 12.0733 4.1769 11.538 4.17618 11.009L4.17617 10.9991Z" fill="#717375"/>
                                    </mask>
                                    <g mask="url(#mask0_1000_60487)">
                                        <rect width="22" height="22" fill="#949494"/>
                                    </g>
                                </svg>
                            </i>
                        </div>
                        <span class="text-lg sm:text-xl text-ex-black1 dark:text-dark-ex-black4">{{ $t('dashboard.history.title') }}</span>
                    </div>
                    <Link v-if="transactionStats.total > 0" :href="route('transaction.index')" class="text-sm sm:text-base text-ex-gray5 hover:text-ex-white transition-colors">{{ $t('dashboard.history.seeDetails') }}</Link>
                </div>

                <hr class="border-ex-black1">

                <div class="space-y-3 sm:space-y-4 mt-3 sm:mt-4">
                    <div v-if="transactionStats.total > 0" class="space-y-3 sm:space-y-4">
                        <TransactionBlock 
                            v-for="transaction in transactions" 
                            :key="transaction.id"
                            :transaction="transaction"
                            @transaction-updated="handleTransactionUpdated"
                        />
                    </div>
                    <div v-else class="p-4 flex flex-col gap-3 sm:gap-4 items-center justify-center text-ex-gray5 rounded-xl">
                        <p class="text-sm sm:text-base">{{ $t('dashboard.transactions.noTransactions') }}</p>
                        <i>
                            <svg width="150" height="150" viewBox="0 0 150 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M75 150C116.421 150 150 116.421 150 75C150 33.5786 116.421 0 75 0C33.5786 0 0 33.5786 0 75C0 116.421 33.5786 150 75 150Z" fill="#6184FF" fill-opacity="0.1"/>
                                <path d="M120 150H30V53C34.242 52.9952 38.3089 51.308 41.3084 48.3085C44.308 45.3089 45.9952 41.242 46 37H104C103.996 39.1014 104.408 41.1828 105.213 43.1238C106.018 45.0648 107.2 46.8268 108.691 48.308C110.172 49.7991 111.934 50.9816 113.875 51.787C115.817 52.5924 117.898 53.0047 120 53V150Z" fill="#1A1A1A"/>
                                <path d="M75 102C88.2548 102 99 91.2548 99 78C99 64.7452 88.2548 54 75 54C61.7452 54 51 64.7452 51 78C51 91.2548 61.7452 102 75 102Z" fill="#6184FF"/>
                                <path d="M83.4853 89.3139L75 80.8286L66.5147 89.3139L63.6863 86.4854L72.1716 78.0002L63.6863 69.5149L66.5147 66.6865L75 75.1717L83.4853 66.6865L86.3137 69.5149L77.8284 78.0002L86.3137 86.4854L83.4853 89.3139Z" fill="#1A1A1A"/>
                                <path d="M88 108H62C60.3431 108 59 109.343 59 111C59 112.657 60.3431 114 62 114H88C89.6569 114 91 112.657 91 111C91 109.343 89.6569 108 88 108Z" fill="#6184FF"/>
                                <path d="M97 120H53C51.3431 120 50 121.343 50 123C50 124.657 51.3431 126 53 126H97C98.6569 126 100 124.657 100 123C100 121.343 98.6569 120 97 120Z" fill="#6184FF"/>
                            </svg>
                        </i>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
