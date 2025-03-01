<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            countryCode: 'EE',
            phoneNumber: ''
        })
    },
    isLoading: Boolean,
    error: String
});

const emit = defineEmits(['update:show', 'sendCode']);

const countryCode = ref(props.initialData.countryCode || 'EE');
const phoneNumber = ref(props.initialData.phoneNumber || '');

const sendCode = () => {
    if (!phoneNumber.value) return;
    
    emit('sendCode', {
        countryCode: countryCode.value,
        phoneNumber: phoneNumber.value
    });
};
</script>

<template>
    <BaseModal :show="show" :title="t('profile.phoneModal.title')" @update:show="$emit('update:show', $event)">
        <div class="text-gray-400 mb-4">{{ t('profile.phoneModal.phoneDescription') }}</div>

        <div class="flex gap-4">
            <div class="w-32 dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-4 flex items-center gap-2">
                <img :src="`/images/flags/${countryCode}.svg`" alt="Country Flag" class="w-6 h-6" />
                <Icon name="arrow-down" size="xl" class="text-gray-400" />
            </div>
            <TextInput v-model="phoneNumber" type="tel" :label="t('profile.phoneModal.phoneNumber')" class="flex-1" />
        </div>

        <div v-if="error" class="text-ex-danger text-center mt-4">
            {{ error }}
        </div>

        <button 
            @click="sendCode"
            :disabled="!phoneNumber || isLoading"
            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2"
            :class="{ 'opacity-50 cursor-not-allowed': !phoneNumber || isLoading }"
        >
            <div v-if="isLoading" class="animate-spin rounded-full h-5 w-5 border-t-2 border-b-2 border-white"></div>
            <template v-else>
                <Icon name="Send" size="xl" />
                {{ t('profile.phoneModal.sendCode') }}
            </template>
        </button>
    </BaseModal>
</template>
