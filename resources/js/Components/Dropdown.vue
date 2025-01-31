<script setup>
import { ref } from 'vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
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
                    'w-full px-4 py-3 rounded-lg border-2 pl-10 pr-10',
                    'transition-colors duration-200 appearance-none',
                    error
                        ? 'border-ex-danger focus:ring-ex-danger focus:border-ex-danger'
                        : 'border-ex-gray0 dark:border-dark-ex-gray2 focus:ring-dark-ex-gray2 dark:focus:ring-dark-ex-gray2 focus:border-ex-gray0 dark:focus:border-dark-ex-gray2',
                    disabled
                        ? 'opacity-50 cursor-not-allowed bg-ex-black1 dark:bg-dark-ex-white'
                        : 'bg-ex-black1 dark:bg-dark-ex-white cursor-pointer',
                    'text-ex-gray0 dark:text-ex-gray3'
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
                    'bg-ex-black1 dark:bg-dark-ex-white',
                    error
                        ? 'text-ex-danger'
                        : 'text-ex-gray0 dark:text-dark-ex-gray4',
                    (isFocused || modelValue)
                        ? '-top-2 left-3 text-xs'
                        : 'top-2.5 text-sm mt-1'
                ]"
            >
                {{ label }}
            </label>

            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <slot name="leftIcon">
                    <div class="text-ex-gray0 dark:text-dark-ex-gray5">
                        <Icon :name="icon" size="2xl" />
                    </div>
                </slot>
            </div>

            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <div class="flex items-center gap-2">
                    <button
                        v-if="modelValue"
                        type="button"
                        @click="handleClear"
                        class="text-ex-gray0 dark:text-dark-ex-gray5 hover:text-ex-gray0 dark:hover:text-dark-ex-gray5 focus:outline-none"
                    >
                        <XMarkIcon class="h-5 w-5"/>
                    </button>
                    <svg class="w-4 h-4 text-ex-gray0 dark:text-dark-ex-gray5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
        </div>

        <div v-if="hint || error" class="ml-3 mt-1 text-xs flex justify-between">
            <span :class="error ? 'text-ex-danger' : 'text-ex-gray0 dark:text-dark-ex-gray5'">
                {{ error || hint }}
            </span>
        </div>
    </div>
</template>