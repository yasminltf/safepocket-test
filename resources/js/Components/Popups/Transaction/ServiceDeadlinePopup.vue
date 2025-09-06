<template>
    <BaseModal :show="show" @close="$emit('close')" :title="$t('transaction.create.service.deadline')">
        <div class="space-y-6">
            <!-- Deadline Selection -->
            <div>
                <label class="block text-sm font-medium text-ex-black1 dark:text-dark-ex-black1 mb-2">
                    {{ $t('transaction.create.service.deadline') }}
                </label>
                <input
                    v-model="formData.deadline"
                    type="date"
                    class="w-full p-3 border border-ex-gray3 dark:border-dark-ex-gray3 rounded-xl bg-ex-white dark:bg-dark-ex-gray1 text-ex-black1 dark:text-dark-ex-black1 focus:border-ex-success focus:ring-1 focus:ring-ex-success"
                    :min="minDate"
                />
                <p class="text-xs text-ex-gray5 dark:text-dark-ex-gray5 mt-1">
                    {{ $t('transaction.create.service.deadlineHint') }}
                </p>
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
                    :disabled="!formData.deadline"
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
    },
    startDate: {
        type: String,
        default: null
    }
});

const emit = defineEmits(['close', 'save']);

const formData = ref({
    deadline: null
});

// Minimum date should be at least tomorrow, or the day after start date
const minDate = computed(() => {
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    
    if (props.startDate) {
        const startDate = new Date(props.startDate);
        startDate.setDate(startDate.getDate() + 1); // At least one day after start date
        
        return startDate > tomorrow ? startDate.toISOString().split('T')[0] : tomorrow.toISOString().split('T')[0];
    }
    
    return tomorrow.toISOString().split('T')[0];
});

// Watch for show prop changes to reset form
watch(() => props.show, (newValue) => {
    if (newValue) {
        formData.value = {
            deadline: props.initialData?.deadline || null
        };
    }
});

const handleSave = () => {
    if (formData.value.deadline) {
        emit('save', {
            deadline: formData.value.deadline
        });
        emit('close');
    }
};
</script>
