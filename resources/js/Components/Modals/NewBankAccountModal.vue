<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import Dropdown from '@/Components/Dropdown.vue';
const props = defineProps({
    show: Boolean
});

const countries = ref([
    { label: 'Estonia', value: 'EE' },
]);
const emit = defineEmits(['update:show', 'save']);

const formData = ref({
    country: '',
    bankName: '',
    accountName: '',
    swiftCode: '',
    iban: '',
    additionalInfo: ''
});

const save = () => {
    emit('save', {
        id: Date.now(),
        name: formData.value.accountName,
        bank: formData.value.bankName,
        iban: formData.value.iban,
        logo: null
    });
    emit('update:show', false);
    // Reset form
    formData.value = {
        country: '',
        bankName: '',
        accountName: '',
        swiftCode: '',
        iban: '',
        additionalInfo: ''
    };
};
</script>

<template>
    <BaseModal 
        :show="show" 
        :title="$t('bank.addNew')"
        :subtitle="$t('bank.description')"
        @update:show="$emit('update:show', $event)"
    >
        <div class="space-y-4 mt-4">
            <Dropdown
                v-model="formData.country"
                :options="countries"
                :label="$t('bank.country')"
                :placeholder="$t('bank.country')"
                icon="global"
            />

            <TextInput
                v-model="formData.bankName"
                :label="$t('bank.bank')"
                :placeholder="$t('bank.bank')"
                icon="bank"
            />

            <TextInput
                v-model="formData.accountName"
                :label="$t('bank.name')"
                :placeholder="$t('bank.name')"
                icon="Profile-3"
            />

            <TextInput
                v-model="formData.swiftCode"
                :label="$t('bank.swiftCode')"
                :placeholder="$t('bank.swiftCode')"
                icon="code"
            />

            <TextInput
                v-model="formData.iban"
                :label="$t('bank.iban')"
                :placeholder="$t('bank.iban')"
                icon="code"
            />

            <TextInput
                v-model="formData.additionalInfo"
                :label="$t('bank.additionalInfo')"
                :placeholder="$t('bank.additionalInfo')"
                type="textarea"
                rows="6"
                icon="Document-3"
            />
        </div>

        <button 
            @click="save"
            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2 font-semibold"
        >
            {{ $t('common.done') }}
        </button>
    </BaseModal>
</template> 