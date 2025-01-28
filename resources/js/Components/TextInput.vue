<template>
    <div class="relative">
        <div class="relative">
            <input
                :id="inputId"
                :type="inputType"
                :value="modelValue"
                :placeholder="isFocused ? placeholder : ''"
                :disabled="disabled"
                :maxlength="maxLength"
                @input="$emit('update:modelValue', $event.target.value)"
                @focus="handleFocus"
                @blur="handleBlur"
                :class="[
                    'w-full px-4 py-2.5 rounded-lg border-2 pl-10 pr-10',
                    'transition-colors duration-200',
                    error
                        ? 'border-red-500 focus:ring-red-500 focus:border-red-500'
                        : 'border-ex-gray0 dark:border-dark-ex-gray2 focus:ring-gray-200 dark:focus:ring-gray-700 focus:border-gray-400 dark:focus:border-gray-600',
                    disabled
                        ? 'opacity-50 cursor-not-allowed bg-gray-50 dark:bg-gray-800'
                        : 'bg-white dark:bg-dark-ex-white',
                    'text-gray-900 dark:text-dark-ex-gray3',
                    'placeholder-gray-400 dark:placeholder-gray-500'
                ]"
            />

            <label
                :for="inputId"
                v-if="label"
                :class="[
                    'absolute left-10 px-1 transition-all duration-200',
                    'cursor-text',
                    'bg-white dark:bg-dark-ex-white',
                    error
                        ? 'text-red-500'
                        : 'text-gray-400 dark:text-dark-ex-gray4',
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
                <button
                    v-if="modelValue"
                    type="button"
                    @click="handleClear"
                    class="text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 focus:outline-none"
                >
                    <slot name="rightIcon">
                        <XMarkIcon class="h-5 w-5"/>
                    </slot>
                </button>
            </div>
        </div>

        <div v-if="hint || error || maxLength" class="ml-3 mt-1 text-xs flex justify-between">
            <span :class="error ? 'text-red-500' : 'text-gray-400 dark:text-gray-500'">
                {{ error || hint }}
            </span>
            <span v-if="maxLength" class="text-gray-400 dark:text-gray-500">
                {{ modelValue?.length || 0 }} / {{ maxLength }}
            </span>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { PlusIcon, XMarkIcon } from '@heroicons/vue/24/outline'
import Icon from '@/Components/Icon.vue'

const props = defineProps({
    modelValue: {
        type: [String, Number],
        default: ''
    },
    type: {
        type: String,
        default: 'text'
    },
    label: {
        type: String,
        required: true
    },
    placeholder: {
        type: String,
        default: ''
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
    maxLength: {
        type: Number,
        default: null
    },
    icon: {
        type: String,
        default: ''
    },
    required: {
        type: Boolean,
        default: false
    }
})

const emit = defineEmits(['update:modelValue'])

const isFocused = ref(false)
const showPassword = ref(false)
const inputId = ref(`input-${Math.random().toString(36).substr(2, 9)}`)

const inputType = computed(() => {
    if (props.type === 'password') {
        return showPassword.value ? 'text' : 'password'
    }
    return props.type
})

const handleFocus = () => {
    isFocused.value = true
}

const handleBlur = () => {
    isFocused.value = props.modelValue !== ''
}

const handleClear = () => {
    emit('update:modelValue', '')
    isFocused.value = false
}

const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value
}
</script>
