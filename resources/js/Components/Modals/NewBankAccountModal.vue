<script setup>
import { ref, watch } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import Dropdown from '@/Components/Dropdown.vue';
const props = defineProps({
    show: Boolean,
    userFullName: {
        type: String,
        default: ''
    },
    userType: {
        type: String,
        default: 'personal'
    }
});

const countries = ref([
    { label: 'Estonia', value: 'EE' },
]);
const emit = defineEmits(['update:show', 'save']);

const formData = ref({
    country: '',
    bankName: '',
    accountName: props.userFullName,
    swiftCode: '',
    iban: '',
    additionalInfo: ''
});

// Watch for changes in userFullName prop and update form data
watch(() => props.userFullName, (newName) => {
    formData.value.accountName = newName;
});

const save = () => {
    // Emit the raw form data
    emit('save', formData.value);
    
    // Reset form
    formData.value = {
        country: '',
        bankName: '',
        accountName: props.userFullName,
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
                :label="userType === 'company' ? $t('bank.companyCountry') : $t('bank.country')"
                :placeholder="userType === 'company' ? $t('bank.companyCountry') : $t('bank.country')"
                icon="global"
            />

            <TextInput
                v-model="formData.bankName"
                :label="userType === 'company' ? $t('bank.companyBankName') : $t('bank.bank')"
                :placeholder="userType === 'company' ? $t('bank.companyBankName') : $t('bank.bank')"
                icon="bank"
            />

            <TextInput
                v-model="formData.accountName"
                :label="userType === 'company' ? $t('bank.companyBankAccount') : $t('bank.name')"
                :placeholder="userType === 'company' ? $t('bank.companyBankAccount') : $t('bank.name')"
                icon="Profile-3"
                :disabled="true"
            />

            <TextInput
                v-model="formData.swiftCode"
                :label="$t('bank.swiftCode')"
                :placeholder="$t('bank.swiftCode')"
                icon="code"
            />

            <TextInput
                v-model="formData.iban"
                :label="userType === 'company' ? $t('bank.companyIBAN') : $t('bank.iban')"
                :placeholder="userType === 'company' ? $t('bank.companyIBAN') : $t('bank.iban')"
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