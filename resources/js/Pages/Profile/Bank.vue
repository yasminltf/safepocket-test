<script setup>
import { ref, onMounted } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import NewBankAccountModal from '@/Components/Modals/NewBankAccountModal.vue';
import { useToast } from '@/composables/useToast.js';

const showNewBankModal = ref(false);
const bankAccounts = ref([]);
const loading = ref(true);
const { showToast } = useToast();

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
            showToast('error', 'Failed to load bank accounts');
        }
    } catch (error) {
        console.error('Error fetching bank accounts:', error);
        showToast('error', 'Failed to load bank accounts');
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
            showToast('success', result.message || 'Bank account added successfully');
            await fetchBankAccounts(); // Refresh the list
            showNewBankModal.value = false;
        } else {
            showToast('error', result.message || 'Failed to add bank account');
        }
    } catch (error) {
        console.error('Error saving bank account:', error);
        showToast('error', 'Failed to add bank account');
    }
};

// Handle deleting bank account
const handleDeleteBankAccount = async (accountId) => {
    if (!confirm('Are you sure you want to delete this bank account?')) {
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
            showToast('success', result.message || 'Bank account deleted successfully');
            await fetchBankAccounts(); // Refresh the list
        } else {
            showToast('error', result.message || 'Failed to delete bank account');
        }
    } catch (error) {
        console.error('Error deleting bank account:', error);
        showToast('error', 'Failed to delete bank account');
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
            <!-- Add New Bank Account Button -->
            <button @click="showNewBankModal = true"
                class="w-full dark:bg-dark-ex-white bg-ex-black1 rounded-xl py-4 px-2 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="dark:text-dark-ex-gray5 text-ex-gray5">
                        <Icon name="Location-3" size="2xl" />
                    </div>
                    <span class="text-ex-gray5 dark:text-dark-ex-gray5 text-lg">{{ $t('bank.addNew') }}</span>
                </div>
                <div class="dark:text-dark-ex-black3 text-ex-black3">
                    <Icon name="Plus-3" size="xl" />
                </div>
            </button>

            <!-- Loading State -->
            <div v-if="loading" class="mt-4 text-center">
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">Loading bank accounts...</div>
            </div>

            <!-- Bank Accounts List -->
            <div v-else-if="bankAccounts.length > 0" class="mt-4 space-y-4">
                <div v-for="account in bankAccounts" 
                     :key="account.id"
                     class="w-full dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-2 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-8 h-8 rounded-full bg-[#97C93D] text-sm flex items-center justify-center uppercase text-white font-semibold">
                            {{ account.bank_name.substring(0, 3).toLowerCase() }}
                        </div>
                        <div class="flex flex-col">
                            <span class="text-ex-gray5 dark:text-dark-ex-gray5 text-lg">{{ account.account_name }}</span>
                            <div class="flex items-center gap-2">
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium">{{ account.bank_name }}</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium">{{ account.iban }}</span>
                            </div>
                        </div>
                    </div>
                    <button @click="handleDeleteBankAccount(account.id)" class="dark:text-dark-ex-black3 text-ex-black3 hover:text-red-500 dark:hover:text-red-400 transition-colors">
                        <Icon name="more-square" size="xl" />
                    </button>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else-if="!loading" class="mt-4 text-center">
                <div class="text-ex-gray4 dark:text-dark-ex-gray4">No bank accounts added yet.</div>
            </div>
        </ProfileLayout>

        <!-- New Bank Account Modal -->
        <NewBankAccountModal 
            v-model:show="showNewBankModal"
            @save="handleSaveBankAccount($event)"
        />
    </AppLayout>
</template> 