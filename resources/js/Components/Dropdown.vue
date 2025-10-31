<script setup>
import { ref } from 'vue'
import Icon from '@/Components/Icon.vue'

const props = defineProps({
    modelValue: {
        type: [String, Number],
        default: ''
    },
    options: {
        type: Array,
        required: true
    },
    label: {
        type: String,
        required: true
    },
    placeholder: {
        type: String,
        default: 'Select an option'
    },
    hint: {
        type: String,
        default: ''
    },
    error: {
        type: String,
        default: ''
    },
    disabled: {
        type: Boolean,
        default: false
    },
    icon: {
        type: String,
        default: ''
    },
    required: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:modelValue']);
const isFocused = ref(false);
const inputId = ref(`dropdown-${Math.random().toString(36).substr(2, 9)}`);

const handleFocus = () => {
    isFocused.value = true;
};

const handleBlur = () => {
    isFocused.value = props.modelValue !== '';
};

const handleClear = () => {
    emit('update:modelValue', '');
};
</script>

<template>
    <div class="relative">
        <div class="relative">
            <select
                :id="inputId"
                :value="modelValue"
                @change="$emit('update:modelValue', $event.target.value)"
                :disabled="disabled"
                @focus="handleFocus"
                @blur="handleBlur"
                :class="[
                    'w-full px-4 py-2.5 rounded-lg border-2 pl-10 pr-10',
                    'transition-colors duration-200 appearance-none',
                    error
                        ? 'border-ex-danger focus:ring-ex-danger focus:border-ex-danger'
                        : 'border-ex-gray2 dark:border-dark-ex-gray2 focus:ring-ex-gray3 dark:focus:ring-dark-ex-gray2 focus:border-ex-gray3 dark:focus:border-dark-ex-gray2',
                    disabled
                        ? 'opacity-50 cursor-not-allowed bg-ex-white dark:bg-dark-ex-white'
                        : 'bg-ex-white dark:bg-dark-ex-white cursor-pointer',
                    'text-ex-black1 dark:text-dark-ex-black1'
                ]"
            >
                <option value="" disabled selected>{{ isFocused ? placeholder : '' }}</option>
                <option v-for="option in options" :key="option.value" :value="option.value">
                    {{ option.label }}
                </option>
            </select>

            <label
                :for="inputId"
                v-if="label"
                :class="[
                    'absolute left-10 px-1 transition-all duration-200',
                    'cursor-text',
                    'bg-ex-white dark:bg-dark-ex-white',
                    error
                        ? 'text-ex-danger dark:text-dark-ex-danger'
                        : 'text-ex-gray5 dark:text-dark-ex-gray5',
                    (isFocused || modelValue)
                        ? '-top-2.5 text-sm'
                        : 'top-3'
                ]"
            >
                {{ label }}
                <span v-if="required" class="text-dark-ex-error">*</span>
            </label>

            <div v-if="icon" class="absolute left-3 top-1/2 -translate-y-1/2 text-ex-gray4 dark:text-dark-ex-gray4">
                <Icon :name="icon" size="xl" />
            </div>

            <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-2">
                <button v-if="modelValue"
                    type="button"
                    @click="handleClear"
                    class="text-ex-gray4 dark:text-dark-ex-gray4 hover:text-ex-error dark:hover:text-dark-ex-error"
                >
                    <Icon name="close" size="xl" />
                </button>
<!--                <Icon name="arrow-down" size="xl" class="text-ex-gray4 dark:text-dark-ex-gray4" />-->
            </div>
        </div>

        <div v-if="error" class="mt-1 text-sm text-ex-danger dark:text-dark-ex-danger">
            {{ error }}
        </div>

        <div v-else-if="hint" class="mt-1 text-sm text-ex-gray4 dark:text-dark-ex-gray4">
            {{ hint }}
        </div>
    </div>
</template>
