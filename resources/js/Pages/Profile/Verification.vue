<script setup>
import { ref, onMounted, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import WaitingConfirmation from './Components/WaitingConfirmation.vue';
import PersonalInfoRequiredModal from '@/Components/Modals/PersonalInfoRequiredModal.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Lottie from '@/Components/LottieAnimation.vue';
import { router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import axios from 'axios';

const { t } = useI18n();

const props = defineProps({
    verificationMethod: {
        type: String,
        required: false
    },
    status: {
        type: String,
        required: false
    },
    verificationMethods: {
        type: Object,
        required: false,
        default: () => ({})
    },
    userType: {
        type: String,
        required: false,
        default: 'personal'
    },
    availableVerificationMethods: {
        type: Array,
        required: false,
        default: () => []
    }
});

const showWaitingConfirmation = ref(false);
const showIntro = ref(true); // Always show intro animation
const showPersonalInfoModal = ref(false);
const personalInfoCheckLoading = ref(true);
const showMobileRecommendation = ref(false);

// All available verification methods
const allVerificationMethods = [
    {
        id: 'passport',
        name: t('verification.methods.passport'),
        icon: 'personalcard',
        status: null, // null, 'pending', 'verified', 'rejected'
        route: 'profile.passport-verification'
    },
    {
        id: 'national_id',
        name: t('verification.methods.nationalId'),
        icon: 'user-rectangle',
        status: null,
        route: 'profile.national-id-verification'
    },
    {
        id: 'driving_license',
        name: t('verification.methods.drivingLicense'),
        icon: 'car',
        status: null,
        route: 'profile.driver-license-verification'
    }
];

// Filter verification methods based on available methods
const verificationMethods = ref(
    allVerificationMethods.filter(method => 
        props.availableVerificationMethods.length === 0 || 
        props.availableVerificationMethods.includes(method.id)
    )
);

// Check personal information completion
const checkPersonalInfoCompletion = async () => {
    try {
        const response = await axios.get('/api/user/transaction-limits');
        const data = response.data;

        // For companies, check company_info instead of personal_info
        if (props.userType === 'company') {
            if (!data.verification_status.company_info || !data.verification_status.email) {
                showPersonalInfoModal.value = true;
            }
        } else {
            // For personal accounts, check personal_info, email, and phone
            if (!data.verification_status.personal_info || !data.verification_status.email || !data.verification_status.phone) {
                showPersonalInfoModal.value = true;
            }
        }
    } catch (error) {
        console.error('Error checking personal info completion:', error);
    } finally {
        personalInfoCheckLoading.value = false;
    }
};

onMounted(async () => {
    // Check personal information completion first
    await checkPersonalInfoCompletion();

    // Check if mobile recommendation has been dismissed
    const hasDismissedMobileRecommendation = localStorage.getItem('verification-mobile-recommendation-dismissed') === 'true';
    if (!hasDismissedMobileRecommendation && !showPersonalInfoModal.value) {
        showMobileRecommendation.value = true;
    }

    // Update verification statuses from user data if available
    if (props.verificationMethods) {
        if (props.verificationMethods.passport_verified) {
            updateMethodStatus('passport', 'verified');
        } else if (props.verificationMethods.passport_pending) {
            updateMethodStatus('passport', 'pending');
        } else if (props.verificationMethods.passport_rejected) {
            updateMethodStatus('passport', 'rejected');
        }

        if (props.verificationMethods.national_id_verified) {
            updateMethodStatus('national_id', 'verified');
        } else if (props.verificationMethods.national_id_pending) {
            updateMethodStatus('national_id', 'pending');
        } else if (props.verificationMethods.national_id_rejected) {
            updateMethodStatus('national_id', 'rejected');
        }

        if (props.verificationMethods.driving_license_verified) {
            updateMethodStatus('driving_license', 'verified');
        } else if (props.verificationMethods.driving_license_pending) {
            updateMethodStatus('driving_license', 'pending');
        } else if (props.verificationMethods.driving_license_rejected) {
            updateMethodStatus('driving_license', 'rejected');
        }
    }
});

// Update status when props change
if (props.verificationMethod && props.status) {
    updateMethodStatus(props.verificationMethod, props.status);
    if (props.status === 'pending') {
        showWaitingConfirmation.value = true;
    }
}

function updateMethodStatus(methodId, status) {
    const method = verificationMethods.value.find(m => m.id === methodId);
    if (method) {
        method.status = status;
    }
}

const handleMethodClick = (methodId) => {
    const method = verificationMethods.value.find(m => m.id === methodId);
    // Don't proceed if method is pending or verified
    if (method && (method.status === 'pending' || method.status === 'verified')) return;

    router.visit(route(method.route));
};

// Function to reset intro animation (for testing purposes)
const resetIntroAnimation = () => {
    showIntro.value = true;
};

const getStatusClass = (status) => {
    switch (status) {
        case 'verified': return 'text-ex-success';
        case 'pending': return 'text-ex-warning';
        case 'rejected': return 'text-red-500 dark:text-red-400';
        default: return 'text-ex-black3 dark:text-dark-ex-black3';
    }
};

const getStatusText = (status) => {
    if (!status) return '';
    return t(`verification.status.${status}`);
};

// Get user level text for display
const userLevelText = computed(() => {
    if (props.userType === 'company') {
        return t('profile.trustedMerchant');
    }
    return t('profile.starter'); // Default for personal accounts
});

// Handle mobile recommendation dismissal
const dismissMobileRecommendation = () => {
    showMobileRecommendation.value = false;
    localStorage.setItem('verification-mobile-recommendation-dismissed', 'true');
};
</script>

<template>
    <AppLayout :hide-bottom-nav="true">
        <div class="min-h-screen">
            <ProfileLayout :title="t('verification.title')">
                <!-- Loading state while checking personal info -->
                <div v-if="personalInfoCheckLoading" class="flex justify-center items-center h-64">
                    <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-ex-success dark:border-ex-success"></div>
                </div>

                <!-- Main content (only show if personal info is complete) -->
                <div v-else-if="!showPersonalInfoModal" class="space-y-6">
                    <!-- Welcome Section with Animation -->
                    <div v-if="showIntro" class="p-6 space-y-6 dark:bg-dark-ex-white bg-ex-white rounded-2xl">
                        <div class="text-center space-y-4">
                            <h2 class="text-2xl font-bold dark:text-dark-ex-black3 text-ex-black3">{{ t('verification.title') }}</h2>
                            <p class="dark:text-dark-ex-black3 text-ex-black3 font-semibold text-sm">{{ t('verification.description') }}</p>
                        </div>

                        <div class="w-full aspect-[4/3] mb-6 mx-auto dark:bg-dark-ex-white bg-ex-black1 rounded-2xl flex items-center justify-center">
                            <Lottie path="/lottie-files/verification.json" :loop="true" />
                        </div>

                        <button @click="showIntro = false" class="w-full bg-ex-success text-white rounded-xl py-4 font-semibold">
                            {{ t('common.continue') }}
                        </button>
                    </div>

                    <!-- User Level Display -->
                    <div v-if="!showIntro" class="p-4 bg-ex-success/10 dark:bg-dark-ex-success/10 rounded-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black1">
                                    {{ t('profile.level') }}
                                </h3>
                                <p class="text-ex-black1 dark:text-dark-ex-black1 text-sm">
                                    {{ userLevelText }}
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-ex-success/20 flex items-center justify-center">
                                <div class="text-ex-success">
                                    <Icon name="crown" size="xl" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Verification Methods -->
                    <div v-if="!showIntro" class="space-y-4">
                        <div v-for="method in verificationMethods"
                            :key="method.id"
                            @click="handleMethodClick(method.id)"
                            :class="{
                                'cursor-pointer hover:bg-ex-black1/5 dark:hover:bg-dark-ex-black1/5': !method.status || method.status === 'rejected',
                                'opacity-90 cursor-not-allowed': method.status === 'pending',
                                'opacity-90 cursor-default': method.status === 'verified'
                            }"
                            class="w-full bg-white dark:bg-dark-ex-white rounded-xl p-4 flex items-center justify-between transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-ex-black1/10 dark:bg-dark-ex-black1/10 flex items-center justify-center">
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">
                                        <Icon :name="method.icon" size="xl" />
                                    </div>
                                </div>
                                <span class="text-ex-black3 dark:text-dark-ex-black3 text-lg font-medium">{{ method.name }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span v-if="method.status" :class="getStatusClass(method.status)" class="text-sm font-medium">
                                    {{ getStatusText(method.status) }}
                                </span>
                                <div v-if="!method.status || method.status === 'rejected'" class="w-8 h-8 rounded-full bg-ex-black1/10 dark:bg-dark-ex-black1/10 flex items-center justify-center">
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">
                                        <Icon name="arrow-right" size="md" />
                                    </div>
                                </div>
                                <div v-else-if="method.status === 'verified'" class="w-8 h-8 rounded-full bg-ex-success/10 flex items-center justify-center">
                                    <div class="text-ex-success">
                                        <Icon name="check" size="md" />
                                    </div>
                                </div>
                                <div v-else-if="method.status === 'pending'" class="w-8 h-8 rounded-full bg-ex-warning/10 flex items-center justify-center">
                                    <div class="text-ex-warning">
                                        <Icon name="clock" size="md" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </ProfileLayout>

            <!-- Waiting Confirmation Modal -->
            <WaitingConfirmation
                v-if="showWaitingConfirmation"
                v-model:show="showWaitingConfirmation"
            />

            <!-- Personal Info Required Modal -->
            <PersonalInfoRequiredModal
                v-if="showPersonalInfoModal"
                v-model:show="showPersonalInfoModal"
                :user-type="userType"
            />

            <!-- Mobile Recommendation Modal -->
            <BaseModal
                v-if="showMobileRecommendation"
                :show="showMobileRecommendation"
                :title="t('verification.mobileRecommendation.title')"
                @close="dismissMobileRecommendation"
                @update:show="showMobileRecommendation = $event"
            >
                <div class="space-y-6">
                    <!-- Icon -->
                    <div class="flex justify-center">
                        <div class="w-12 h-12 rounded-full bg-ex-info/10 dark:bg-dark-ex-info/10 flex items-center justify-center">
                            <div class="text-ex-info dark:text-dark-ex-info">
                                <Icon name="mobile-2" size="2xl" />
                            </div>
                        </div>
                    </div>

                    <!-- Message -->
                    <p class="text-center text-ex-black1 dark:text-dark-ex-black1 text-base">
                        {{ t('verification.mobileRecommendation.message') }}
                    </p>

                    <!-- Okay Button -->
                    <button
                        @click="dismissMobileRecommendation"
                        class="w-full bg-ex-success text-white rounded-xl py-4 font-semibold hover:bg-[#1ea34d] dark:hover:bg-[#1ea34d] transition-colors"
                    >
                        {{ t('verification.mobileRecommendation.okay') }}
                    </button>
                </div>
            </BaseModal>
        </div>
    </AppLayout>
</template>
