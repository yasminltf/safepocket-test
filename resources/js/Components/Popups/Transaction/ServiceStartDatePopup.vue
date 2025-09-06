<template>
    <BaseModal :show="show" @close="$emit('close')" :title="$t('transaction.create.service.startDate')">
        <div class="space-y-6">
            <!-- Start Date Selection -->
            <div>
                <label class="block text-sm font-medium text-ex-black1 dark:text-dark-ex-black1 mb-2">
                    {{ $t('transaction.create.service.startDate') }}
                </label>
                <input
                    v-model="formData.startDate"
                    type="date"
                    class="w-full p-3 border border-ex-gray3 dark:border-dark-ex-gray3 rounded-xl bg-ex-white dark:bg-dark-ex-gray1 text-ex-black1 dark:text-dark-ex-black1 focus:border-ex-success focus:ring-1 focus:ring-ex-success"
                    :min="today"
                />
            </div>

            <!-- Submit Button -->
            <div class="flex gap-3 pt-4">
                <button
                    @click="$emit('close')"
                    class="flex-1 py-3 px-4 border border-ex-gray3 dark:border-dark-ex-gray3 text-ex-black1 dark:text-dark-ex-black1 rounded-xl hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray2 transition-colors"
                >
                    {{ $t('common.cancel') }}
                </button>
                <button
                    @click="handleSave"
                    :disabled="!formData.startDate"
                    class="flex-1 py-3 px-4 bg-ex-success text-white rounded-xl hover:bg-ex-success/90 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    {{ $t('common.save') }}
                </button>
            </div>
        </div>
    </BaseModal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    initialData: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(['close', 'save']);

const formData = ref({
    startDate: null
});

// Get today's date in YYYY-MM-DD format
const today = computed(() => {
    return new Date().toISOString().split('T')[0];
});

// Watch for show prop changes to reset form
watch(() => props.show, (newValue) => {
    if (newValue) {
        formData.value = {
            startDate: props.initialData?.startDate || null
        };
    }
});

const handleSave = () => {
    if (formData.value.startDate) {
        emit('save', {
            startDate: formData.value.startDate
        });
        emit('close');
    }
};
</script>
