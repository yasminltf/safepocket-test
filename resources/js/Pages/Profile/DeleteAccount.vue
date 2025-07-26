<script setup>
import { ref, onMounted } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import { useToast } from '@/composables/useToast.js';
import { router } from '@inertiajs/vue3';

const { showError, showSuccess } = useToast();

// State management
const step = ref('initial'); // 'initial', 'verification', 'confirmed'
const emailCode = ref('');
const isSubmitting = ref(false);
const isCheckingTransactions = ref(false);
const hasOpenTransactions = ref(false);
const openTransactionsCount = ref(0);
const walletBalance = ref(0);
const deletionRequestedAt = ref(null);
const daysRemaining = ref(14);

// Check if user has open transactions and wallet balance
const checkAccountStatus = async () => {
    isCheckingTransactions.value = true;
    
    try {
        const response = await fetch(route('profile.delete-account.check-status'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        const data = await response.json();
        
        if (response.ok) {
            hasOpenTransactions.value = data.hasOpenTransactions;
            openTransactionsCount.value = data.openTransactionsCount;
            walletBalance.value = data.walletBalance;
            deletionRequestedAt.value = data.deletionRequestedAt;
            
            if (deletionRequestedAt.value) {
                const requestedDate = new Date(deletionRequestedAt.value);
                const now = new Date();
                const diffTime = Math.abs(now - requestedDate);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                daysRemaining.value = Math.max(0, 14 - diffDays);
                
                if (daysRemaining.value > 0) {
                    step.value = 'confirmed';
                }
            }
        } else {
            showError(data.message || 'Failed to check account status');
        }
    } catch (error) {
        showError('An error occurred while checking account status');
    } finally {
        isCheckingTransactions.value = false;
    }
};

// Send verification code
const sendVerificationCode = async () => {
    isSubmitting.value = true;
    
    try {
        const response = await fetch(route('profile.delete-account.send-code'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        const data = await response.json();
        
        if (response.ok) {
            showSuccess('Verification code sent to your email');
            step.value = 'verification';
        } else {
            showError(data.message || 'Failed to send verification code');
        }
    } catch (error) {
        showError('An error occurred while sending verification code');
    } finally {
        isSubmitting.value = false;
    }
};

// Verify code and submit deletion request
const verifyCodeAndSubmit = async () => {
    if (!emailCode.value.trim()) {
        showError('Please enter the verification code');
        return;
    }
    
    isSubmitting.value = true;
    
    try {
        const response = await fetch(route('profile.delete-account.submit'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                code: emailCode.value
            })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            showSuccess('Account deletion request submitted successfully');
            step.value = 'confirmed';
            deletionRequestedAt.value = new Date().toISOString();
            daysRemaining.value = 14;
        } else {
            showError(data.message || 'Failed to submit deletion request');
        }
    } catch (error) {
        showError('An error occurred while submitting deletion request');
    } finally {
        isSubmitting.value = false;
    }
};

// Cancel deletion request
const cancelDeletionRequest = async () => {
    isSubmitting.value = true;
    
    try {
        const response = await fetch(route('profile.delete-account.cancel'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        const data = await response.json();
        
        if (response.ok) {
            showSuccess('Account deletion request cancelled successfully');
            step.value = 'initial';
            deletionRequestedAt.value = null;
            daysRemaining.value = 14;
        } else {
            showError(data.message || 'Failed to cancel deletion request');
        }
    } catch (error) {
        showError('An error occurred while cancelling deletion request');
    } finally {
        isSubmitting.value = false;
    }
};

// Go back to settings
const goToSettings = () => {
    router.visit(route('profile.settings'));
};

onMounted(() => {
    checkAccountStatus();
});
</script>

<template>
    <AppLayout>
        <div class="min-h-screen">
            <ProfileLayout :title="$t('deleteAccount.title')">
                <!-- Loading State -->
                <div v-if="isCheckingTransactions" class="flex items-center justify-center py-12">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-ex-info"></div>
                    <span class="ml-3 text-ex-gray4 dark:text-dark-ex-gray5">{{ $t('common.loading') }}...</span>
                </div>

                <!-- Initial Step -->
                <div v-else-if="step === 'initial'" class="space-y-6">
                    <!-- Warning Section -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6 border border-ex-error/20">
                        <div class="flex items-start gap-4">
                            <div class="text-ex-error">
                                <Icon name="warning-2" size="2xl" />
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-ex-error mb-2">{{ $t('deleteAccount.warningTitle') }}</h3>
                                <p class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm leading-relaxed">
                                    {{ $t('deleteAccount.warningDescription') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Requirements Check -->
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <h3 class="text-lg font-semibold text-ex-black1 dark:text-dark-ex-black3 mb-4">
                            {{ $t('deleteAccount.requirementsTitle') }}
                        </h3>
                        
                        <div class="space-y-4">
                            <!-- Open Transactions Check -->
                            <div class="flex items-center justify-between p-4 rounded-xl" 
                                 :class="hasOpenTransactions ? 'bg-ex-error/10 border border-ex-error/20' : 'bg-ex-success/10 border border-ex-success/20'">
                                <div class="flex items-center gap-3">
                                    <div :class="hasOpenTransactions ? 'text-ex-error' : 'text-ex-success'">
                                        <Icon :name="hasOpenTransactions ? 'close-circle' : 'tick-circle'" size="xl" />
                                    </div>
                                    <div>
                                        <p class="font-medium text-ex-black1 dark:text-dark-ex-black3">
                                            {{ $t('deleteAccount.noOpenTransactions') }}
                                        </p>
                                        <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                            {{ $t('deleteAccount.openTransactionsDescription') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span v-if="hasOpenTransactions" class="text-ex-error font-semibold">
                                        {{ openTransactionsCount }} {{ $t('deleteAccount.openTransactions') }}
                                    </span>
                                    <span v-else class="text-ex-success font-semibold">
                                        {{ $t('common.completed') }}
                                    </span>
                                </div>
                            </div>

                            <!-- Wallet Balance Check -->
                            <div class="flex items-center justify-between p-4 rounded-xl" 
                                 :class="walletBalance > 0 ? 'bg-ex-error/10 border border-ex-error/20' : 'bg-ex-success/10 border border-ex-success/20'">
                                <div class="flex items-center gap-3">
                                    <div :class="walletBalance > 0 ? 'text-ex-error' : 'text-ex-success'">
                                        <Icon :name="walletBalance > 0 ? 'close-circle' : 'tick-circle'" size="xl" />
                                    </div>
                                    <div>
                                        <p class="font-medium text-ex-black1 dark:text-dark-ex-black3">
                                            {{ $t('deleteAccount.zeroWalletBalance') }}
                                        </p>
                                        <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                            {{ $t('deleteAccount.walletBalanceDescription') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span v-if="walletBalance > 0" class="text-ex-error font-semibold">
                                        €{{ walletBalance.toFixed(2) }}
                                    </span>
                                    <span v-else class="text-ex-success font-semibold">
                                        {{ $t('common.completed') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4">
                        <button
                            @click="goToSettings"
                            class="flex-1 px-6 py-3 border border-ex-gray2 dark:border-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-black4 rounded-xl hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray2 transition-colors">
                            {{ $t('common.cancel') }}
                        </button>
                        <button
                            @click="sendVerificationCode"
                            :disabled="hasOpenTransactions || walletBalance > 0 || isSubmitting"
                            class="flex-1 px-6 py-3 bg-ex-error text-white rounded-xl hover:bg-ex-error-dark disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                            <span v-if="isSubmitting" class="flex items-center justify-center">
                                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                                {{ $t('common.processing') }}
                            </span>
                            <span v-else>{{ $t('deleteAccount.requestDeletion') }}</span>
                        </button>
                    </div>
                </div>

                <!-- Verification Step -->
                <div v-else-if="step === 'verification'" class="space-y-6">
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <div class="text-center mb-6">
                            <div class="text-ex-info mb-4">
                                <Icon name="mail" size="3xl" />
                            </div>
                            <h3 class="text-xl font-semibold text-ex-black1 dark:text-dark-ex-black3 mb-2">
                                {{ $t('deleteAccount.verificationTitle') }}
                            </h3>
                            <p class="text-ex-gray4 dark:text-dark-ex-gray5">
                                {{ $t('deleteAccount.verificationDescription') }}
                            </p>
                        </div>

                        <div class="space-y-4">
                            <TextInput
                                v-model="emailCode"
                                :placeholder="$t('deleteAccount.enterCode')"
                                :label="$t('deleteAccount.verificationCode')"
                                class="text-center text-2xl tracking-widest"
                                maxlength="6"
                            />
                        </div>

                        <div class="flex gap-4 mt-6">
                            <button
                                @click="step = 'initial'"
                                class="flex-1 px-6 py-3 border border-ex-gray2 dark:border-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-black4 rounded-xl hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray2 transition-colors">
                                {{ $t('common.back') }}
                            </button>
                            <button
                                @click="verifyCodeAndSubmit"
                                :disabled="!emailCode.trim() || isSubmitting"
                                class="flex-1 px-6 py-3 bg-ex-error text-white rounded-xl hover:bg-ex-error-dark disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                <span v-if="isSubmitting" class="flex items-center justify-center">
                                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                                    {{ $t('common.processing') }}
                                </span>
                                <span v-else>{{ $t('deleteAccount.confirmDeletion') }}</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Confirmed Step -->
                <div v-else-if="step === 'confirmed'" class="space-y-6">
                    <div class="dark:bg-dark-ex-white bg-ex-white rounded-2xl p-6">
                        <div class="text-center mb-6">
                            <div class="text-ex-warning mb-4">
                                <Icon name="clock" size="3xl" />
                            </div>
                            <h3 class="text-xl font-semibold text-ex-black1 dark:text-dark-ex-black3 mb-2">
                                {{ $t('deleteAccount.deletionScheduled') }}
                            </h3>
                            <p class="text-ex-gray4 dark:text-dark-ex-gray5 mb-4">
                                {{ $t('deleteAccount.deletionScheduledDescription') }}
                            </p>
                            
                            <!-- Countdown -->
                            <div class="bg-ex-warning/10 border border-ex-warning/20 rounded-xl p-4 mb-6">
                                <div class="text-2xl font-bold text-ex-warning mb-2">
                                    {{ daysRemaining }} {{ $t('deleteAccount.daysRemaining') }}
                                </div>
                                <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                    {{ $t('deleteAccount.countdownDescription') }}
                                </p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="bg-ex-info/10 border border-ex-info/20 rounded-xl p-4">
                                <div class="flex items-start gap-3">
                                    <div class="text-ex-info">
                                        <Icon name="info-circle" size="xl" />
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-ex-black1 dark:text-dark-ex-black3 mb-1">
                                            {{ $t('deleteAccount.cancellationInfo') }}
                                        </h4>
                                        <p class="text-sm text-ex-gray4 dark:text-dark-ex-gray5">
                                            {{ $t('deleteAccount.cancellationDescription') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-4 mt-6">
                            <button
                                @click="goToSettings"
                                class="flex-1 px-6 py-3 border border-ex-gray2 dark:border-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-black4 rounded-xl hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray2 transition-colors">
                                {{ $t('common.backToSettings') }}
                            </button>
                            <button
                                @click="cancelDeletionRequest"
                                :disabled="isSubmitting"
                                class="flex-1 px-6 py-3 bg-ex-info text-white rounded-xl hover:bg-ex-info-dark disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                <span v-if="isSubmitting" class="flex items-center justify-center">
                                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                                    {{ $t('common.processing') }}
                                </span>
                                <span v-else>{{ $t('deleteAccount.cancelDeletion') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </ProfileLayout>
        </div>
    </AppLayout>
</template> 