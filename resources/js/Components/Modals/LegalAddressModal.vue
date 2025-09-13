<script setup>
import { ref, watch } from 'vue';
import BaseModal from './BaseModal.vue';
import TextArea from '../TextArea.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            legalAddress: ''
        })
    }
});

const emit = defineEmits(['update:show', 'save']);

const legalAddress = ref(props.initialData.legalAddress);

// Watch for changes in initialData
watch(() => props.initialData, (newData) => {
    legalAddress.value = newData.legalAddress || '';
}, { deep: true });

const save = () => {
    emit('save', {
        legalAddress: legalAddress.value
    });
    emit('update:show', false);
};
</script>

<template>
    <BaseModal :show="show" :title="t('profile.companyModal.legalAddress')" @update:show="$emit('update:show', $event)">
        <div class="text-ex-black1 dark:text-ex-gray1 mb-4">{{ t('profile.companyModal.legalAddressDescription') }}</div>

        <div class="space-y-4">
            <TextArea 
                :label="t('profile.companyModal.legalAddress')" 
                v-model="legalAddress" 
                :placeholder="t('profile.companyModal.legalAddress')"
                :rows="4"
                required
            />
        </div>

        <button @click="save"
            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 flex items-center justify-center gap-2">
            <i>
                <svg width="22" height="23" viewBox="0 0 22 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <mask id="mask0_115_29185" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="22"
                        height="23">
                        <rect y="0.5" width="22" height="22" fill="#D9D9D9" />
                    </mask>
                    <g mask="url(#mask0_115_29185)">
                        <path
                            d="M9.16667 16.3333L4.58333 11.75L5.99167 10.3417L9.16667 13.5167L16.0083 6.675L17.4167 8.08333L9.16667 16.3333Z"
                            fill="white" />
                    </g>
                </svg>
            </i>
            {{ t('profile.companyModal.save') }}
        </button>
    </BaseModal>
</template>
