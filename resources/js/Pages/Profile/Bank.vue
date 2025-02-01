<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import NewBankAccountModal from '@/Components/Modals/NewBankAccountModal.vue';

const showNewBankModal = ref(false);

const bankAccounts = ref([
    {
        id: 1,
        name: 'Arash Shahnazi',
        bank: 'SEB',
        iban: 'EE610433773341736',
        logo: '/images/banks/seb.svg'
    }
]);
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

            <!-- Bank Accounts List -->
            <div v-if="bankAccounts.length > 0" class="mt-4 space-y-4">
                <div v-for="account in bankAccounts" 
                     :key="account.id"
                     class="w-full dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-2 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-8 h-8 rounded-full bg-[#97C93D] text-sm flex items-center justify-center uppercase text-white font-semibold">
                            {{ account.bank.toLowerCase() }}
                        </div>
                        <div class="flex flex-col">
                            <span class="text-ex-gray5 dark:text-dark-ex-gray5 text-lg">{{ account.name }}</span>
                            <div class="flex items-center gap-2">
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium">{{ account.bank }}</span>
                                <span class="text-ex-black1 dark:text-dark-ex-black1 font-medium">{{ account.iban }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="dark:text-dark-ex-black3 text-ex-black3">
                        <Icon name="more-square" size="xl" />
                    </div>
                </div>
            </div>
        </ProfileLayout>

        <!-- New Bank Account Modal -->
        <NewBankAccountModal 
            v-model:show="showNewBankModal"
            @save="bankAccounts.push($event)"
        />
    </AppLayout>
</template> 