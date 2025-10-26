<script setup>
import { ref, onMounted, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import NewBankAccountModal from '@/Components/Modals/NewBankAccountModal.vue';
import { useToast } from '@/composables/useToast.js';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();


const showNewBankModal = ref(false);
const bankAccounts = ref([]);
const loading = ref(true);
const { showToast, showError, showSuccess } = useToast();

// Get user data from page props
const page = usePage();
const user = computed(() => page.props.auth.user);

// Get user's full name
const getUserFullName = () => {
    if (user.value.first_name && user.value.last_name) {
        const middleName = user.value.middle_name ? ` ${user.value.middle_name}` : '';
        return `${user.value.first_name}${middleName} ${user.value.last_name}`;
    }
    return user.value.name || '';
};

// Fetch bank accounts from API
const fetchBankAccounts = async () => {
    try {
        loading.value = true;
        const response = await fetch('/api/bank-accounts', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        if (response.ok) {
            bankAccounts.value = await response.json();
        } else {
            showError(t('bank.loadError'));
        }
    } catch (error) {
        console.error('Error fetching bank accounts:', error);
        showError(t('bank.loadError'));
    } finally {
        loading.value = false;
    }
};

// Handle saving new bank account
const handleSaveBankAccount = async (formData) => {
    try {
        const response = await fetch('/api/bank-accounts', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                account_name: formData.accountName,
                bank_name: formData.bankName,
                iban: formData.iban,
                swift_code: formData.swiftCode,
                country_code: formData.country,
                additional_info: formData.additionalInfo
            })
        });

        const result = await response.json();

        if (response.ok) {
            showSuccess(result.message || t('bank.addSuccess'));
            await fetchBankAccounts(); // Refresh the list
            showNewBankModal.value = false;
        } else {
            showError(result.message || t('bank.addError'));
        }
    } catch (error) {
        console.error('Error saving bank account:', error);
        showError(t('bank.addError'));
    }
};

// Handle deleting bank account
const handleDeleteBankAccount = async (accountId) => {
    if (!confirm(t('bank.deleteConfirm'))) {
        return;
    }

    try {
        const response = await fetch(`/api/bank-accounts/${accountId}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        const result = await response.json();

        if (response.ok) {
            showSuccess(result.message || t('bank.deleteSuccess'));
            await fetchBankAccounts(); // Refresh the list
        } else {
            showError(result.message || t('bank.deleteError'));
        }
    } catch (error) {
        console.error('Error deleting bank account:', error);
        showError(t('bank.deleteError'));
    }
};

// Load bank accounts on component mount
onMounted(() => {
    fetchBankAccounts();
});
</script>

<template>
    <AppLayout>
        <ProfileLayout :title="$t('bank.title')">
            <!-- Withdrawal Note -->
            <div class="w-full dark:bg-dark-ex-warning bg-ex-warning rounded-xl p-4 mb-4">
                <div class="flex items-start gap-3">
                    <div class="dark:text-dark-ex-gray5 text-ex-gray5 my-auto">
                        <Icon name="info-circle" size="xl" />
                    </div>
                    <div class="flex-1">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-sm leading-relaxed">
                            {{ t('bank.withdrawalNote') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Add New Bank Account Button -->
            <button @click="showNewBankModal = true"
                class="w-full dark:bg-dark-ex-white bg-ex-gray3 rounded-xl py-4 px-3 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="dark:text-dark-ex-black1 text-ex-black1 my-auto">
                        <Icon name="bank-2" size="2xl" />
                    </div>
                    <span class="text-ex-black1 dark:text-dark-ex-black1 text-base font-semibold">{{ $t('bank.addNew') }}</span>
                </div>
                <div class="dark:text-dark-ex-black1 text-ex-black1 my-auto">
                    <Icon name="Plus-3" size="xl" />
                </div>
            </button>

            <!-- Loading State -->
            <div v-if="loading" class="mt-4 text-center">
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('bank.loading') }}</div>
            </div>

            <!-- Bank Accounts List -->
            <div v-else-if="bankAccounts.length > 0" class="mt-4 space-y-4">
                <div v-for="account in bankAccounts"
                     :key="account.id"
                     class="w-full dark:bg-dark-ex-white bg-ex-gray2 rounded-xl p-3 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-8 h-8 rounded-full bg-[#97C93D] text-sm flex items-center justify-center uppercase text-white font-semibold">
                            {{ account.bank_name ? account.bank_name.substring(0, 3).toLowerCase() : 'N/A' }}
                        </div>
                        <div class="flex flex-col">
                            <span class="text-ex-gray5 dark:text-dark-ex-gray5 text-lg">
                                {{ user.user_type === 'company' ? t('bank.companyBankAccount') : account.account_name }}
                            </span>
                            <div class="flex items-center gap-2">
                                <span v-if="account.bank_name" class="text-ex-black1 dark:text-dark-ex-black1 font-medium">{{ account.bank_name }}</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium">{{ account.iban }}</span>
                            </div>
                        </div>
                    </div>
                    <button @click="handleDeleteBankAccount(account.id)" class="dark:text-dark-ex-error text-ex-error hover:text-red-500 dark:hover:text-red-400 transition-colors">
                        <Icon name="Delete-3" size="xl" />
                    </button>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else-if="!loading" class="mt-4 text-center">
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">{{ $t('bank.noAccounts') }}</div>
            </div>
        </ProfileLayout>

        <!-- New Bank Account Modal -->
        <NewBankAccountModal
            v-model:show="showNewBankModal"
            :user-full-name="getUserFullName()"
            :user-type="user.user_type"
            @save="handleSaveBankAccount($event)"
        />
    </AppLayout>
</template>
