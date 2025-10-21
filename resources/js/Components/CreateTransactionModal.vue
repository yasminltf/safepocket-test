<script setup>
import { defineProps, defineEmits, ref, onMounted, watch, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Icon from "@/Components/Icon.vue";
import axios from 'axios';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['close']);

const transactionLimitInfo = ref(null);
const loading = ref(false);

const fetchTransactionLimitInfo = async () => {
    if (!props.show) return;

    loading.value = true;
    try {
        const response = await axios.get('/api/user/transaction-limits');
        transactionLimitInfo.value = response.data;
    } catch (error) {
        console.error('Error fetching transaction limit info:', error);
    } finally {
        loading.value = false;
    }
};

// Check if user has basic permissions but hit transaction limits
const hasBasicPermissions = computed(() => {
    return transactionLimitInfo.value &&
           transactionLimitInfo.value.verification_status &&
           transactionLimitInfo.value.verification_status.email &&
           transactionLimitInfo.value.verification_status.phone &&
           transactionLimitInfo.value.verification_status.personal_info;
});

// Check if user hit transaction limits
const hitTransactionLimit = computed(() => {
    return transactionLimitInfo.value &&
           transactionLimitInfo.value.missing_requirements &&
           transactionLimitInfo.value.missing_requirements.includes('transaction_limit_reached');
});

// Check if user is missing basic requirements
const missingBasicRequirements = computed(() => {
    return transactionLimitInfo.value &&
           (!transactionLimitInfo.value.verification_status.email ||
            !transactionLimitInfo.value.verification_status.phone ||
            !transactionLimitInfo.value.verification_status.personal_info);
});

// Check if user needs verification (biometric verification)
const needsVerification = computed(() => {
    return transactionLimitInfo.value &&
           !transactionLimitInfo.value.verification_status.biometric &&
           !transactionLimitInfo.value.verification_status.biometric_pending;
});

// Check if user has verification pending
const verificationPending = computed(() => {
    return transactionLimitInfo.value &&
           transactionLimitInfo.value.verification_status.biometric_pending;
});

// Check if user needs email verification
const needsEmailVerification = computed(() => {
    return transactionLimitInfo.value &&
           !transactionLimitInfo.value.verification_status.email;
});

// Check if user needs phone verification
const needsPhoneVerification = computed(() => {
    return transactionLimitInfo.value &&
           !transactionLimitInfo.value.verification_status.phone;
});

onMounted(() => {
    if (props.show) {
        fetchTransactionLimitInfo();
    }
});

// Watch for show prop changes to fetch data when modal opens
watch(() => props.show, (newValue) => {
    if (newValue) {
        fetchTransactionLimitInfo();
    }
});
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center px-4">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/50 dark:bg-black/50 backdrop-blur" @click="$emit('close')"></div>

        <!-- Modal -->
        <div class="relative w-full max-w-md bg-ex-white dark:bg-ex-black3 rounded-[32px] p-6 shadow-xl">
            <!-- Close Button -->
            <button
                @click="$emit('close')"
                class="absolute right-6 top-6 w-8 h-8 flex items-center justify-center"
            >
                <Icon name="Close-Square-3" size="2xl" class="w-5 h-5 text-ex-gray5 dark:text-ex-gray0" />
            </button>

            <!-- Content -->
            <div class="text-center">
                <h2 class="text-2xl font-bold text-ex-black1 dark:text-white mb-16">Create New Transaction</h2>

                <!-- Loading State -->
                <div v-if="loading" class="flex justify-center items-center h-32">
                    <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-ex-success dark:border-ex-success"></div>
                </div>

                <!-- Transaction Limit Info -->
                <div v-else-if="transactionLimitInfo" class="space-y-6">
                    <!-- Lock Icon -->
                    <div class="w-32 h-32 mx-auto mb-8">
                        <img src="/images/lock.png" alt="Lock Icon" class="w-full h-full">
                    </div>

                    <!-- Transaction Limit Reached -->
                    <div v-if="hitTransactionLimit" class="space-y-4">
                        <h3 class="text-ex-error dark:text-ex-error text-2xl font-bold">{{ t('transaction.limitReached') }}</h3>
                        <div class="text-ex-black1 dark:text-white text-lg space-y-2">
                            <p>{{ t('transaction.limitReachedMessage') }}</p>
                            <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-4 text-center">
                                <div class="text-ex-success dark:text-dark-ex-success text-2xl font-bold">
                                    {{ transactionLimitInfo.current_open_transactions }} / {{ transactionLimitInfo.max_open_transactions }}
                                </div>
                                <div class="text-ex-gray5 dark:text-ex-gray5 text-sm">{{ t('transaction.currentOpenTransactions') }}</div>
                            </div>
                            <p class="text-ex-gray5 dark:text-ex-gray5">{{ t('transaction.pleaseCompleteFirst') }}</p>
                        </div>
                    </div>

                    <!-- Needs Email Verification -->
                    <div v-else-if="needsEmailVerification" class="space-y-4">
                        <h3 class="text-ex-error dark:text-ex-error text-2xl font-bold">{{ t('transaction.emailVerificationRequired') }}</h3>
                        <p class="text-ex-black1 dark:text-white text-lg">
                            {{ t('transaction.emailVerificationRequiredMessage') }}
                        </p>
                    </div>

                    <!-- Needs Phone Verification -->
                    <div v-else-if="needsPhoneVerification" class="space-y-4">
                        <h3 class="text-ex-error dark:text-ex-error text-2xl font-bold">{{ t('transaction.phoneVerificationRequired') }}</h3>
                        <p class="text-ex-black1 dark:text-white text-lg">
                            {{ t('transaction.phoneVerificationRequiredMessage') }}
                        </p>
                    </div>

                    <!-- Missing Basic Requirements (Personal Info) -->
                    <div v-else-if="missingBasicRequirements" class="space-y-4">
                        <h3 class="text-ex-error dark:text-ex-error text-2xl font-bold">{{ t('transaction.personalInfoRequired') }}</h3>
                        <p class="text-ex-black1 dark:text-white text-lg">
                            {{ t('transaction.personalInfoRequiredMessage') }}
                        </p>
                    </div>

                    <!-- Verification Pending -->
                    <div v-else-if="verificationPending" class="space-y-4">
                        <h3 class="text-ex-warning dark:text-ex-warning text-2xl font-bold">{{ t('transaction.verificationPending') }}</h3>
                        <p class="text-ex-black1 dark:text-white text-lg">
                            {{ t('transaction.verificationPendingMessage') }}
                        </p>
                        <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-4 text-center">
                            <div class="text-ex-warning dark:text-dark-ex-warning text-lg font-bold mb-2">
                                {{ t('transaction.verificationPendingStatus') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-ex-gray5 text-sm">
                                {{ t('transaction.verificationPendingDescription') }}
                            </div>
                        </div>
                    </div>

                    <!-- Needs Verification (Biometric) -->
                    <div v-else-if="needsVerification" class="space-y-4">
                        <h3 class="text-ex-error dark:text-ex-error text-2xl font-bold">{{ t('transaction.verificationRequired') }}</h3>
                        <p class="text-ex-black1 dark:text-white text-lg">
                            {{ t('transaction.verificationRequiredMessage') }}
                        </p>
                        <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-4 text-center">
                            <div class="text-ex-warning dark:text-dark-ex-warning text-lg font-bold mb-2">
                                {{ t('transaction.verificationStatus') }}
                            </div>
                            <div class="text-ex-gray5 dark:text-ex-gray5 text-sm">
                                {{ t('transaction.verificationRequiredDescription') }}
                            </div>
                        </div>
                    </div>

                    <!-- Fallback for unknown state -->
                    <div v-else class="space-y-4">
                        <h3 class="text-ex-error dark:text-ex-error text-2xl font-bold">{{ t('transaction.cannotCreateTransaction') }}</h3>
                        <p class="text-ex-black1 dark:text-white text-lg">
                            {{ t('transaction.profileRequirementsMessage') }}
                        </p>
                    </div>

                    <!-- Action Button -->
                    <div class="space-y-4">
                        <Link
                            v-if="hitTransactionLimit"
                            href="/transaction"
                            class="block w-full py-4 px-6 bg-ex-success hover:bg-[#1ea34d] dark:bg-ex-success dark:hover:bg-[#1ea34d] text-white text-xl font-bold rounded-2xl transition-colors duration-200"
                        >
                            {{ t('transaction.viewMyTransactions') }}
                        </Link>
                        <Link
                            v-else-if="needsEmailVerification"
                            href="/profile/personal-information"
                            class="block w-full py-4 px-6 bg-ex-success hover:bg-[#1ea34d] dark:bg-ex-success dark:hover:bg-[#1ea34d] text-white text-xl font-bold rounded-2xl transition-colors duration-200"
                        >
                            {{ t('transaction.verifyEmail') }}
                        </Link>
                        <Link
                            v-else-if="needsPhoneVerification"
                            href="/profile/personal-information"
                            class="block w-full py-4 px-6 bg-ex-success hover:bg-[#1ea34d] dark:bg-ex-success dark:hover:bg-[#1ea34d] text-white text-xl font-bold rounded-2xl transition-colors duration-200"
                        >
                            {{ t('transaction.verifyPhone') }}
                        </Link>
                        <Link
                            v-else-if="missingBasicRequirements"
                            href="/profile/personal-information"
                            class="block w-full py-4 px-6 bg-ex-success hover:bg-[#1ea34d] dark:bg-ex-success dark:hover:bg-[#1ea34d] text-white text-xl font-bold rounded-2xl transition-colors duration-200"
                        >
                            {{ t('transaction.completePersonalInfo') }}
                        </Link>
                        <div
                            v-else-if="verificationPending"
                            class="block w-full py-4 px-6 bg-ex-gray3 dark:bg-dark-ex-gray3 text-ex-gray5 dark:text-ex-gray5 text-xl font-bold rounded-2xl cursor-not-allowed"
                        >
                            {{ t('transaction.verificationPendingButton') }}
                        </div>
                        <Link
                            v-else-if="needsVerification"
                            href="/profile/verification"
                            class="block w-full py-4 px-6 bg-ex-success hover:bg-[#1ea34d] dark:bg-ex-success dark:hover:bg-[#1ea34d] text-white text-xl font-bold rounded-2xl transition-colors duration-200"
                        >
                            {{ t('transaction.startVerification') }}
                        </Link>
                        <Link
                            v-else
                            href="/profile"
                            class="block w-full py-4 px-6 bg-ex-success hover:bg-[#1ea34d] dark:bg-ex-success dark:hover:bg-[#1ea34d] text-white text-xl font-bold rounded-2xl transition-colors duration-200"
                        >
                            {{ t('transaction.completeProfile') }}
                        </Link>
                    </div>
                </div>

                <!-- Fallback Content -->
                <div v-else class="space-y-6">
                    <div class="w-32 h-32 mx-auto mb-8">
                        <img src="/images/lock.png" alt="Lock Icon" class="w-full h-full">
                    </div>
                    <h3 class="text-ex-error dark:text-ex-error text-2xl font-bold">{{ t('transaction.cannotCreateTransaction') }}</h3>
                    <p class="text-ex-black1 dark:text-white text-lg mb-12">
                        {{ t('transaction.profileRequirementsMessage') }}
                    </p>
                    <Link
                        href="/profile"
                        class="block w-full py-4 px-6 bg-ex-success hover:bg-[#1ea34d] dark:bg-ex-success dark:hover:bg-[#1ea34d] text-white text-xl font-bold rounded-2xl transition-colors duration-200"
                    >
                        {{ t('transaction.completeProfile') }}
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
