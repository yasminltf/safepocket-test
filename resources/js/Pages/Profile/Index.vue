<script setup>
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { ref, computed } from 'vue';
import MenuModal from '@/Components/Modals/MenuModal.vue';
import WaitingConfirmation from './Components/WaitingConfirmation.vue';
import VerificationSuccess from './Components/VerificationSuccess.vue';
import OnboardingTour from '@/Components/OnboardingTour.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const showMenuModal = ref(false);
const showWaitingConfirmation = ref(false);
const showVerificationSuccess = ref(false);

const props = defineProps({
    user: {
        type: Object,
        required: true
    },
    transactionStats: {
        type: Object,
        default: () => ({
            total: 0,
            completed: 0,
            pending: 0,
            canceled: 0
        })
    }
});

const personalInfoStatus = computed(() => {
    if (props.user.user_type === 'company') {
        return props.user.companyInfoStatus;
    }
    return props.user.personalInfoStatus;
});

// Compute user level text based on user_level property
const userLevelText = computed(() => {
    if (props.user.user_type === 'company') {
        return t('profile.company');
    }
    switch(props.user.user_level) {
        case 'starter': return t('profile.starter');
        case 'intermediate': return t('profile.intermediate');
        case 'advanced': return t('profile.advanced');
        case 'trusted_merchant': return t('profile.trustedMerchant');
        default: return t('profile.starter');
    }
});

// Compute verification status text and class
const verificationStatus = computed(() => {
    // Check if any verification method is pending
    const hasPendingVerification = props.user.verificationMethods && (
        props.user.verificationMethods.passport_pending ||
        props.user.verificationMethods.national_id_pending ||
        props.user.verificationMethods.driving_license_pending
    );

    // Check if any verification method is verified
    const hasVerifiedVerification = props.user.verificationMethods && (
        props.user.verificationMethods.passport_verified ||
        props.user.verificationMethods.national_id_verified ||
        props.user.verificationMethods.driving_license_verified
    );

    // Check if any verification method is rejected
    const hasRejectedVerification = props.user.verificationMethods && (
        props.user.verificationMethods.passport_rejected ||
        props.user.verificationMethods.national_id_rejected ||
        props.user.verificationMethods.driving_license_rejected
    );

    if (hasVerifiedVerification) {
        return {
            text: t('verification.status.verified'),
            class: 'text-ex-success dark:text-ex-success'
        };
    } else if (hasPendingVerification) {
        return {
            text: t('common.pending'),
            class: 'text-ex-warning dark:text-dark-ex-warning'
        };
    } else if (hasRejectedVerification) {
        return {
            text: t('verification.status.rejected'),
            class: 'text-red-500 dark:text-red-400'
        };
    } else {
        return {
            text: t('profile.notVerified'),
            class: 'text-ex-gray4'
        };
    }
});

// Compute address status text and class
const addressStatus = computed(() => {
    switch(props.user.address_status) {
        case 'verified':
            return {
                text: t('verification.status.verified'),
                class: 'text-ex-success dark:text-ex-success'
            };
        case 'waiting':
            return {
                text: t('common.pending'),
                class: 'text-ex-warning dark:text-dark-ex-warning'
            };
        default:
            return {
                text: t('profile.notSet'),
                class: 'text-ex-gray4'
            };
    }
});

// Compute bank status text and class
const bankStatus = computed(() => {
    if (props.user.bank_status === 'set') {
        return {
            text: t('profile.set'),
            class: 'text-ex-success dark:text-ex-success'
        };
    } else {
        return {
            text: t('profile.notSet'),
            class: 'text-ex-gray4'
        };
    }
});

// Format user ID (5000 + id)
const formatUserId = (userId) => {
    return userId ? (5000 + parseInt(userId)).toString() : 'N/A';
};



// Handle verification click based on status
const handleVerificationClick = () => {
    // Check if any verification method is verified
    const hasVerifiedVerification = props.user.verificationMethods && (
        props.user.verificationMethods.passport_verified ||
        props.user.verificationMethods.national_id_verified ||
        props.user.verificationMethods.driving_license_verified
    );

    // Check if any verification method is pending
    const hasPendingVerification = props.user.verificationMethods && (
        props.user.verificationMethods.passport_pending ||
        props.user.verificationMethods.national_id_pending ||
        props.user.verificationMethods.driving_license_pending
    );

    // Check if any verification method is rejected
    const hasRejectedVerification = props.user.verificationMethods && (
        props.user.verificationMethods.passport_rejected ||
        props.user.verificationMethods.national_id_rejected ||
        props.user.verificationMethods.driving_license_rejected
    );

    if (hasVerifiedVerification) {
        // Show success modal
        showVerificationSuccess.value = true;
    } else if (hasPendingVerification) {
        // Show waiting confirmation modal
        showWaitingConfirmation.value = true;
    } else if (hasRejectedVerification) {
        // Allow user to try again - navigate to verification page
        router.visit(route('profile.verification'));
    } else {
        // Navigate to verification page
        router.visit(route('profile.verification'));
    }
};

// Tour steps for Profile page
const profileTourSteps = [
    {
        key: 'profileHeader',
        selector: '.profile-header',
        position: 'bottom'
    },
    {
        key: 'transactionStats',
        selector: '.transaction-stats',
        position: 'bottom'
    },
    {
        key: 'personalInfo',
        selector: '.personal-info',
        position: 'top'
    },
    {
        key: 'userLevel',
        selector: '.user-level',
        position: 'top'
    },
    {
        key: 'verification',
        selector: '.verification',
        position: 'top'
    },
    {
        key: 'address',
        selector: '.address',
        position: 'top'
    },
    {
        key: 'bank',
        selector: '.bank',
        position: 'top'
    },
    {
        key: 'support',
        selector: '.support',
        position: 'top'
    }
];
</script>

<template>
    <AppLayout :hide-bottom-nav="showMenuModal">
        <!-- Header with back button and menu -->
        <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 relative overflow-hidden h-[480px]">
            <div class="animated-gradients opacity-20">
                <div class="gradient-circle blue" style="left: -10%; height: 60%; width: 60%;"></div>
                <div class="gradient-circle green" style="height: 60%; width: 60%;"></div>
                <div class="gradient-circle red" style="left: 40%; height: 20%; width: 20%;"></div>
            </div>
            <div class="relative z-10 mt-10">
                <!-- Header -->
                <div class="flex justify-between items-center p-4">
                    <Link href="/dashboard" class="lg:hidden text-ex-black1 dark:text-white bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-full p-3">
                        <Icon name="Arrow---Left-3" size="2xl" />
                    </Link>
                    <div class="text-ex-success dark:text-ex-success">
                        {{ t('profile.userId') }}: {{ formatUserId(user.id) }}
                    </div>
                    <button @click="showMenuModal = true" class="text-ex-black1 dark:text-white bg-ex-gray2 dark:bg-dark-ex-gray1 rounded-full p-3">
                        <Icon name="menu" size="2xl" />
                    </button>
                </div>

                <!-- Profile Info -->
                <div class="profile-header flex flex-col items-center mt-4">
                    <div class="relative">
                        <img
                            :src="user.avatar || 'https://ui-avatars.com/api/?name=' + user.name + '&background=22D15E'"
                            alt="Profile"
                            class="w-20 h-20 rounded-full object-cover p-1 border-2 border-ex-gray2 dark:border-dark-ex-gray2"
                        />
                    </div>
                    <h1 class="text-ex-black3 dark:text-dark-ex-black3 text-2xl font-bold mt-4">{{ user.name }}</h1>
                    <p class="text-ex-gray5 dark:text-dark-ex-gray5">{{ user.email }}</p>
                </div>

                <!-- Stats -->
                <div class="transaction-stats flex flex-row justify-around px-12 mt-4">
                    <div class="flex flex-col items-center w-1/3">
                        <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                            <Icon name="lock-7" size="3xl" class="mb-2" />
                        </div>
                        <span class="text-ex-success text-2xl font-bold">{{ transactionStats.completed }}</span>
                        <span class="text-ex-black1 dark:text-white text-sm text-center">{{ t('profile.completedTransactions') }}</span>
                    </div>
                    <div class="w-0.5 h-7 bg-ex-gray3 dark:bg-dark-ex-gray3 my-auto"></div>
                    <div class="flex flex-col items-center w-1/3">
                        <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                            <Icon name="Swap" size="3xl" class="mb-2" />
                        </div>
                        <span class="text-ex-success text-2xl font-bold">{{ transactionStats.total }}</span>
                        <span class="text-ex-black1 dark:text-white text-sm text-center">{{ t('profile.totalTransactions') }}</span>
                    </div>
                    <div class="w-0.5 h-7 bg-ex-gray3 dark:bg-dark-ex-gray3 my-auto"></div>
                    <div class="flex flex-col items-center w-1/3">
                        <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                            <Icon name="Star-3" size="3xl" class="mb-2" />
                        </div>
                        <span class="text-ex-success text-2xl font-bold">{{ user.average_rating || '-' }}</span>
                        <span class="text-ex-black1 dark:text-white text-sm text-center">{{ t('profile.review') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Items -->
        <div class="px-4 pt-6 pb-24 bg-ex-gray1 dark:bg-dark-ex-white rounded-t-[32px] -mt-8 relative z-20">
            <Link :href="route('profile.personal-information')" class="personal-info flex items-center justify-between p-4 border-b border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="Document-3" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-white text-lg">{{ t('profile.personalinformation') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span v-if="personalInfoStatus" class="text-ex-success dark:text-ex-success">{{ t('profile.personalInformationSet') }}</span>
                    <span v-else class="text-ex-error dark:text-dark-ex-error">{{ t('profile.personalInformationNotSet') }}</span>
                    <div class="text-ex-black3 dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>

            <Link :href="route('profile.level')" class="user-level flex items-center justify-between p-4 border-b border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="ranking" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-white text-lg">{{ t('profile.level') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-ex-warning dark:text-dark-ex-warning">{{ userLevelText }}</span>
                    <div class="text-ex-black3 dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>

            <div @click="handleVerificationClick" class="verification flex items-center justify-between p-4 border-b border-ex-gray2 dark:border-dark-ex-gray2 cursor-pointer">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="Scan-3" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-white text-lg">{{ t('profile.verification') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span :class="verificationStatus.class">{{ verificationStatus.text }}</span>
                    <div class="text-ex-black3 dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </div>

            <Link :href="route('profile.address')" class="address flex items-center justify-between p-4 border-b border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="Location-3" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-white text-lg">{{ t('profile.address') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="text-ex-black3 dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>

            <Link :href="route('profile.bank')" class="bank flex items-center justify-between p-4 border-b border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="bank" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-white text-lg">{{ t('profile.bank') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span :class="bankStatus.class">{{ bankStatus.text }}</span>
                    <div class="text-ex-black3 dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>

            <Link :href="route('support.index')" class="support flex items-center justify-between p-4 border-b border-ex-gray2 dark:border-dark-ex-gray2">
                <div class="flex items-center gap-4">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                        <Icon name="headphones-1" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-white text-lg">{{ t('profile.support') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="text-ex-black3 dark:text-dark-ex-black3 ml-2 mt-2">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                </div>
            </Link>
        </div>

        <!-- Menu Modal -->
        <MenuModal v-model:show="showMenuModal" />

        <!-- Waiting Confirmation Modal -->
        <WaitingConfirmation
            v-model:show="showWaitingConfirmation"
        />

        <!-- Verification Success Modal -->
        <VerificationSuccess
            v-model:show="showVerificationSuccess"
            :user-level="user.user_level"
            :user-type="user.user_type"
        />

        <!-- Profile Tour -->
        <OnboardingTour
            tour-name="profileIndex"
            :steps="profileTourSteps"
            :auto-start="true"
            @tour-completed="() => console.log('Profile tour completed')"
            @tour-skipped="() => console.log('Profile tour skipped')"
            @tour-closed="() => console.log('Profile tour closed')"
        />
    </AppLayout>
</template>
