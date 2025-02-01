<script setup>
import { ref } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import TextInput from '../TextInput.vue';

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            firstName: '',
            middleName: '',
            lastName: ''
        })
    }
});

const emit = defineEmits(['update:show', 'save']);

const firstName = ref(props.initialData.firstName);
const middleName = ref(props.initialData.middleName);
const lastName = ref(props.initialData.lastName);

const save = () => {
    emit('save', {
        firstName: firstName.value,
        middleName: middleName.value,
        lastName: lastName.value
    });
    emit('update:show', false);
};
</script>

<template>
    <BaseModal :show="show" title="Full Name" @update:show="$emit('update:show', $event)">
        <div class="text-ex-gray0 dark:text-ex-gray1 mb-4">{{ $t('profile.nameModal.nameDescription') }}</div>

        <div class="space-y-4">
            <TextInput :label="$t('profile.nameModal.firstName')" v-model="firstName" placeholder="First Name" />
            <TextInput :label="$t('profile.nameModal.middleName')" v-model="middleName" placeholder="Middle Name" />
            <TextInput :label="$t('profile.nameModal.lastName')" v-model="lastName" placeholder="Last Name" />
        </div>

        <button @click="save"
            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2">
            <i>
                <svg width="22" height="23" viewBox="0 0 22 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <mask id="mask0_115_29185" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="22"
                        height="23">
                        <path
                            d="M10.9987 2.7207C4.63978 2.7207 2.51953 4.84095 2.51953 11.1999C2.51953 17.5588 4.63978 19.679 10.9987 19.679C17.3576 19.679 19.4779 17.5588 19.4779 11.1999C19.3695 8.46682 17.5219 2.94472 10.9987 2.7207Z"
                            stroke="#717375" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M10.9647 15.9881C12.6 15.9881 13.9256 14.6625 13.9256 13.0272C13.9256 11.392 12.6 10.0664 10.9647 10.0664C9.32952 10.0664 8.00391 11.392 8.00391 13.0272C8.00391 14.6625 9.32952 15.9881 10.9647 15.9881Z"
                            stroke="#717375" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M10.1802 6.39844H6.66016" stroke="#717375" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </mask>
                    <g mask="url(#mask0_115_29185)">
                        <rect width="22" height="22" transform="translate(0 0.199219)" fill="#F7F7FB" />
                    </g>
                </svg>
            </i>
            Save
        </button>
    </BaseModal>
</template>