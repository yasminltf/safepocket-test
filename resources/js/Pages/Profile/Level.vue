<script setup>
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import PhoneModal from '@/Components/Modals/PhoneModal.vue';
import AddressVerificationModal from '@/Components/Modals/AddressVerificationModal.vue';
import axios from 'axios';

const { t } = useI18n();

const props = defineProps({
    userLevel: {
        type: String,
        default: 'basic'
    },
    verificationStatus: {
        type: Object,
        default: () => ({
            email: false,
            phone: false,
            biometric: false,
            address: false
        })
    },
    countries: {
        type: Array,
        default: () => []
    },
    addresses: {
        type: Array,
        default: () => []
    },
    verificationLevels: {
        type: Array,
        default: () => []
    }
});

const expandedLevel = ref('starter');
const showPhoneModal = ref(false);
const showBiometricModal = ref(false);
const showAddressVerificationModal = ref(false);
const verificationAddress = ref(null);
const isLoadingAddress = ref(false);

// Load verification address data
const loadVerificationAddress = async () => {
    try {
        isLoadingAddress.value = true;
        const response = await axios.get('/api/verification-address');
        verificationAddress.value = response.data.verification_address;
    } catch (error) {
        console.error('Error loading verification address:', error);
    } finally {
        isLoadingAddress.value = false;
    }
};

// Handle address verification submission
const handleAddressVerificationSubmit = async () => {
    await loadVerificationAddress();
    // You might want to show a success message here
};

// Load data on mount
onMounted(() => {
    loadVerificationAddress();
});

// Calculate user's actual level based on verification status
const calculateUserLevel = () => {
    if (props.userLevel === 'trusted_merchant') {
        return 4;
    }

    if (props.userLevel === 'advanced') {
        return 3;
    }

    if (props.userLevel === 'intermediate') {
        return 2;
    }

    if (props.userLevel === 'starter') {
        return 1;
    }
};

const userLevel = ref(calculateUserLevel());

const getIconClass = (levelId) => {
    if (userLevel.value >= levelId) {
        // Current or completed level - green color (achieved)
        return 'dark:text-ex-success text-ex-success';
    } else if (userLevel.value + 1 === levelId) {
        // Next level to reach - white/active color
        return 'dark:text-dark-ex-black3 text-ex-gray5';
    } else {
        // Future level - gray color
        return 'dark:text-dark-ex-gray4 text-ex-gray4';
    }
};

const getTextClass = (levelId) => {
    if (userLevel.value >= levelId) {
        // Current or completed level - green color (achieved)
        return 'dark:text-ex-success text-ex-success font-semibold';
    } else if (userLevel.value + 1 === levelId) {
        // Next level to reach - white/active color
        return 'dark:text-dark-ex-black3 text-ex-gray5';
    } else {
        // Future level - gray color
        return 'dark:text-dark-ex-gray4 text-ex-gray4';
    }
};

// Map verification levels from backend to display format
const getLevelId = (level) => {
    const levelMap = {
        'starter': 1,
        'intermediate': 2,
        'advanced': 3,
        'trusted_merchant': 4
    };
    return levelMap[level] || 1;
};

const levels = props.verificationLevels.map((config, index) => {
    const levelId = getLevelId(config.level);
    
    // Use backend abilities if available, otherwise fall back to hardcoded translations
    const abilities = config.abilities && config.abilities.length > 0 
        ? config.abilities 
        : getDefaultAbilities(config.level);
    
    return {
        id: levelId,
        name: config.name,
        isActive: userLevel.value >= levelId,
        isCompleted: userLevel.value > levelId,
        requirements: getRequirements(config.level),
        abilities: abilities
    };
});

// Fallback function for default abilities (in case backend doesn't have them yet)
function getDefaultAbilities(level) {
    const defaults = {
        'starter': [
            t('level.joiningInBuyingAndSellingTransactions'),
            t('level.createSalesTransaction'),
            t('level.theWalletAmountCannotBeWithdrawn'),
            t('level.maximumOneOpenTransaction'),
            t('level.maximumTransactionAmount500Euros')
        ],
        'intermediate': [
            t('level.joiningInBuyingAndSellingTransactions'),
            t('level.createSalesTransaction'),
            t('level.theWalletAmountCannotBeWithdrawn'),
            t('level.maximumOneOpenTransaction'),
            t('level.maximumTransactionAmount1000Euros')
        ],
        'advanced': [
            t('level.joiningInBuyingAndSellingTransactions'),
            t('level.createSalesTransaction'),
            t('level.canWithdrawFunds'),
            t('level.unlimitedOpenTransactions'),
            t('level.maximumTransactionAmount5000Euros')
        ],
        'trusted_merchant': [
            t('level.joiningInBuyingAndSellingTransactions'),
            t('level.createSalesTransaction'),
            t('level.canWithdrawFunds'),
            t('level.unlimitedOpenTransactions'),
            t('level.maximumTransactionAmount10000Euros'),
            t('level.lowerCommissionRate')
        ]
    };
    return defaults[level] || [];
}

// Get requirements for each level
function getRequirements(level) {
    const requirements = {
        'starter': ['email', 'phone'],
        'intermediate': ['email', 'phone'],
        'advanced': ['email', 'phone', 'biometric', 'address'],
        'trusted_merchant': ['email', 'phone', 'biometric', 'address', '98_percent_success_rate']
    };
    return requirements[level] || ['email', 'phone'];
}

const toggleLevel = (levelId) => {
    expandedLevel.value = expandedLevel.value === levelId ? null : levelId;
};
</script>

<template>
    <AppLayout>
        <ProfileLayout title="Level">
            <div class="dark:bg-dark-ex-white bg-ex-gray2 rounded-xl p-4">
                <div class="relative">
                    <!-- Vertical Timeline Line -->
                    <div class="absolute left-[22px] top-8 bottom-8 w-[2px] dark:bg-dark-ex-gray3 bg-ex-gray3"></div>

                    <!-- Level Items -->
                    <div class="space-y-4">
                        <div v-for="(level, index) in levels" :key="level.id" class="relative">
                            <button @click="toggleLevel(level.id)"
                                class="w-full rounded-xl flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="relative z-10 flex items-center justify-center w-12 h-12">
                                        <div :class="getIconClass(level.id)">
                                            <Icon name="Tick-Square" 
                                                  size="2xl" 
                                                  class="relative z-20 transition-transform duration-300"
                                                  :class="{'rotate-180': userLevel !== level.id}" />
                                        </div>
                                    </div>
                                    <span class="text-lg" :class="getTextClass(level.id)">{{ level.name }}</span>
                                </div>
                                <div  
                                :class="[
                                    getTextClass(level.id),
                                    'transition-transform duration-300',
                                    {'rotate-180': expandedLevel !== level.id}
                                ]">
                                    <Icon name="arrow-up-1" size="xl" />
                                </div>
                            </button>

                            <!-- Expanded Content -->
                            <transition
                                enter-active-class="transition-all duration-300 ease-out"
                                enter-from-class="transform -translate-y-4 opacity-0"
                                enter-to-class="transform translate-y-0 opacity-100"
                                leave-active-class="transition-all duration-200 ease-in"
                                leave-from-class="transform translate-y-0 opacity-100"
                                leave-to-class="transform -translate-y-4 opacity-0"
                            >
                                <div v-if="expandedLevel === level.id"
                                    class="mt-4 space-y-4">
                                    <!-- Verification Status for Each Level -->
                                    <template v-if="level.id === 1">
                                        <!-- Email Verification -->
                                        <div class="ml-16 p-4 dark:bg-dark-ex-white bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="dark:text-dark-ex-black1 text-ex-black1 mt-2"><Icon name="Message-3" size="xl" /></div>
                                                <span class="text-ex-black1 dark:text-dark-ex-black1">{{ t('level.emailConfirmation') }}</span>
                                            </div>
                                            <span class="text-ex-success font-semibold">{{ t('common.done') }}</span>
                                        </div>
                                        
                                        <!-- Phone Verification -->
                                        <div v-if="props.verificationStatus.phone" class="ml-16 p-4 dark:bg-dark-ex-white bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="dark:text-dark-ex-black1 text-ex-black1 mt-2"><Icon name="mobile" size="xl" /></div>
                                                <span class="text-ex-black1 dark:text-dark-ex-black1">{{ t('level.mobileNumberVerification') }}</span>
                                            </div>
                                            <span class="text-ex-success font-semibold">{{ t('common.done') }}</span>
                                        </div>
                                        <button v-else @click="showPhoneModal = true"
                                            class="ml-16 w-[calc(100%-64px)] p-4 dark:bg-dark-ex-black4 bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-center">
                                            <span class="text-dark-ex-gray1 font-semibold">{{ t('level.mobileNumberVerification') }}</span>
                                            <Icon name="arrow-right-1" size="xl" class="text-dark-ex-gray5" />
                                        </button>
                                    </template>

                                    <!-- ID Verification for Intermediate -->
                                    <template v-if="level.id === 2">
                                        <Link :href="route('profile.verification')"
                                            class="ml-16 w-[calc(100%-64px)] p-4 dark:bg-dark-ex-black4 bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-center">
                                            <span class="text-dark-ex-gray1 font-semibold">{{ t('level.idVerification') }}</span>
                                            <div class="dark:text-dark-ex-gray5 text-ex-gray5 mt-1.5 ml-2">
                                                <Icon name="arrow-right-1" size="xl" />
                                            </div>
                                        </Link>
                                    </template>

                                    <!-- Address and Biometric for Advanced -->
                                    <template v-if="level.id === 3">
                                        <!-- Address Verification -->
                                        <div v-if="props.verificationStatus.address" class="ml-16 p-4 dark:bg-dark-ex-white bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="dark:text-dark-ex-gray5 text-ex-gray5 mt-2">
                                                    <Icon name="Location-3" size="xl" />
                                                </div>
                                                <span class="text-ex-black1 dark:text-dark-ex-black1">{{ t('level.addressVerification') }}</span>
                                            </div>
                                            <span class="text-ex-success font-semibold">{{ t('common.done') }}</span>
                                        </div>
                                        <div v-else-if="verificationAddress && verificationAddress.status === 'pending'" class="ml-16 p-4 dark:bg-dark-ex-white bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="dark:text-dark-ex-gray5 text-ex-gray5 mt-2">
                                                    <Icon name="Location-3" size="xl" />
                                                </div>
                                                <span class="text-ex-black1 dark:text-dark-ex-black1">{{ t('level.addressVerification') }}</span>
                                            </div>
                                            <span class="text-ex-warning font-semibold">{{ t('common.pending') }}</span>
                                        </div>
                                        <div v-else-if="verificationAddress && verificationAddress.status === 'rejected'" class="ml-16 space-y-3">
                                            <!-- Rejected Status Display -->
                                            <div class="p-4 dark:bg-dark-ex-white bg-ex-white border border-ex-error rounded-xl flex items-center justify-between">
                                                <div class="flex items-center gap-3">
                                                    <div class="dark:text-dark-ex-gray5 text-ex-gray5 mt-2">
                                                        <Icon name="Location-3" size="xl" />
                                                    </div>
                                                    <div>
                                                        <span class="text-ex-black1 dark:text-dark-ex-black1 block">{{ t('level.addressVerification') }}</span>
                                                        <span class="text-ex-error text-sm" v-if="verificationAddress.admin_comment">{{ verificationAddress.admin_comment }}</span>
                                                    </div>
                                                </div>
                                                <span class="text-ex-error font-semibold">{{ t('verification.status.rejected') }}</span>
                                            </div>
                                            <!-- Submit New Verification Button -->
                                            <button @click="showAddressVerificationModal = true"
                                                :disabled="isLoadingAddress"
                                                class="w-full p-4 dark:bg-dark-ex-black4 bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-center"
                                                :class="{ 'opacity-50': isLoadingAddress }">
                                                <div v-if="isLoadingAddress" class="animate-spin mr-2">
                                                    <Icon name="Loading-3" size="sm" />
                                                </div>
                                                <span class="text-dark-ex-gray1 font-semibold">{{ t('level.submitNewVerification') }}</span>
                                                <Icon name="arrow-right-1" size="xl" class="text-dark-ex-gray5 ml-2" />
                                            </button>
                                        </div>
                                        <button v-else @click="showAddressVerificationModal = true"
                                            :disabled="isLoadingAddress"
                                            class="ml-16 w-[calc(100%-64px)] p-4 dark:bg-dark-ex-black4 bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-center"
                                            :class="{ 'opacity-50': isLoadingAddress }">
                                            <div v-if="isLoadingAddress" class="animate-spin mr-2">
                                                <Icon name="Loading-3" size="sm" />
                                            </div>
                                            <span class="text-dark-ex-gray1 font-semibold">{{ t('level.addressVerification') }}</span>
                                            <Icon name="arrow-right-1" size="xl" class="text-dark-ex-gray5 ml-2" />
                                        </button>
                                        
                                        <!-- Biometric Verification -->
                                        <div v-if="props.verificationStatus.biometric" class="ml-16 p-4 dark:bg-dark-ex-white bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="dark:text-dark-ex-gray5 text-ex-gray5 mt-2"><Icon name="fingerprint" size="xl" /></div>
                                                <span class="text-ex-black1 dark:text-dark-ex-black1">{{ t('level.biometricVerification') }}</span>
                                            </div>
                                            <span class="text-ex-success font-semibold">{{ t('common.done') }}</span>
                                        </div>
                                        <button v-else @click="showBiometricModal = true"
                                            class="ml-16 w-[calc(100%-64px)] p-4 dark:bg-dark-ex-black4 bg-ex-white border border-dark-ex-gray3 rounded-xl flex items-center justify-center">
                                            <span class="text-dark-ex-gray1 font-semibold">{{ t('level.biometricVerification') }}</span>
                                            <Icon name="arrow-right-1" size="xl" class="text-dark-ex-gray5" />
                                        </button>
                                    </template>

                                    <!-- Trusted Merchant Requirements -->
                                    <template v-if="level.id === 4">
                                        <div class="ml-16 p-4 dark:bg-dark-ex-black4 bg-ex-white border border-dark-ex-gray3 rounded-xl">
                                            <div class="text-dark-ex-gray1 font-semibold mb-2">{{ t('level.trustedMerchantRequirements') }}:</div>
                                            <div class="space-y-1 text-sm text-dark-ex-gray5">
                                                <div>• {{ t('level.allVerificationsComplete') }}</div>
                                                <div>• {{ t('level.minimum98PercentSuccessRate') }}</div>
                                                <div>• {{ t('level.adminApprovalRequired') }}</div>
                                            </div>
                                        </div>
                                    </template>

                                    <!-- Abilities Section -->
                                    <div class="ml-16 space-y-1">
                                        <div class="text-dark-ex-gray5 text-base font-semibold mb-1">{{ t('level.youCan') }}</div>
                                        <div v-for="ability in level.abilities" 
                                             :key="ability"
                                             class="flex items-center gap-2 ml-4">
                                            <div class="w-1.5 h-1.5 rounded-full dark:bg-dark-ex-gray5 bg-ex-gray5"></div>
                                            <span class="dark:text-dark-ex-gray5 text-ex-gray5 font-semibold text-sm">{{ ability }}</span>
                                        </div>
                                    </div>
                                </div>
                            </transition>

                            <!-- Horizontal Divider -->
                            <div v-if="index < levels.length - 1" class="flex justify-end">
                                <div class="w-[92%] h-[1px] dark:bg-dark-ex-gray3 bg-ex-gray3 my-4"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </ProfileLayout>

        <!-- Phone Modal -->
        <PhoneModal v-model:show="showPhoneModal" />
        <AddressVerificationModal 
            v-model:show="showAddressVerificationModal" 
            :countries="countries"
            :initial-data="verificationAddress || {}" 
            :addresses="addresses"
            @submit="handleAddressVerificationSubmit" 
        />
    </AppLayout>
</template>

<style scoped>
.level-line {
    position: absolute;
    left: 22px;
    width: 2px;
    background-color: currentColor;
    z-index: 0;
}
</style> 
