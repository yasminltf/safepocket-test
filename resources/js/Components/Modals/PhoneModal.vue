<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '@/Components/TextInput.vue';
const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            countryCode: 'EE',
            phoneNumber: ''
        })
    }
});

const emit = defineEmits(['update:show', 'save']);

const countryCode = ref(props.initialData.countryCode);
const phoneNumber = ref(props.initialData.phoneNumber);

const save = () => {
    emit('save', {
        countryCode: countryCode.value,
        phoneNumber: phoneNumber.value
    });
    emit('update:show', false);
};
</script>

<template>
    <BaseModal :show="show" title="Phone Number" @update:show="$emit('update:show', $event)">
        <div class="text-gray-400 mb-4">{{ $t('profile.phoneModal.phoneDescription') }}</div>

        <div class="flex gap-4">
            <div class="w-32 dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-4 flex items-center gap-2">
                <img :src="`/images/flags/${countryCode}.svg`" alt="Estonia" class="w-6 h-6" />
                <Icon name="arrow-down" size="xl" class="text-gray-400" />
            </div>
            <TextInput v-model="phoneNumber" type="tel" :label="$t('profile.phoneModal.phoneNumber')" class="flex-1" />
        </div>

        <button 
            @click="save"
            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2"
        >
            <Icon name="Send" size="xl" />
            {{ $t('profile.phoneModal.sendCode') }}
        </button>
    </BaseModal>
</template>
