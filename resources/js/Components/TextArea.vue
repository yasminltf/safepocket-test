<script setup>
import { computed } from 'vue';

const props = defineProps({
    modelValue: {
        type: String,
        default: ''
    },
    label: {
        type: String,
        required: true
    },
    placeholder: {
        type: String,
        default: ''
    },
    required: {
        type: Boolean,
        default: false
    },
    rows: {
        type: Number,
        default: 3
    }
});

const emit = defineEmits(['update:modelValue']);

const value = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val)
});
</script>

<template>
    <div>
        <label class="block text-ex-black1 dark:text-dark-ex-black1 font-bold text-sm mb-2">
            {{ label }}
            <span v-if="required" class="text-red-500">*</span>
        </label>
        <textarea
            v-model="value"
            :placeholder="placeholder"
            :rows="rows"
            class="w-full px-4 py-3 border border-ex-gray2 dark:border-dark-ex-gray2 rounded-xl bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-dark-ex-black1 focus:outline-none focus:ring-2 focus:ring-ex-success resize-none"
        ></textarea>
    </div>
</template>
