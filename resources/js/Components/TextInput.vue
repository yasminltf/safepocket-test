<template>
    <div class="relative">
        <div class="relative">
            <input v-if="type !== 'textarea'"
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
                    'w-full px-4 py-2.5 rounded-lg border-2 pr-10',
                    icon ? 'pl-10' : '',
                    'transition-colors duration-200',
                    error
                        ? 'border-ex-danger focus:ring-ex-danger focus:border-ex-danger'
                        : 'border-ex-gray2 dark:border-dark-ex-gray2 focus:ring-ex-gray3 dark:focus:ring-dark-ex-gray2 focus:border-ex-gray3 dark:focus:border-dark-ex-gray2',
                    disabled
                        ? 'opacity-50 cursor-not-allowed bg-gray-50 dark:bg-gray-800'
                        : 'bg-ex-white dark:bg-dark-ex-white',
                    'text-ex-black1 dark:text-dark-ex-black1',
                    'placeholder-ex-gray4 dark:placeholder-dark-ex-gray3'
                ]"
            />
            <textarea v-else
                :id="inputId"
                :value="modelValue"
                :placeholder="isFocused ? placeholder : ''"
                :disabled="disabled"
                :maxlength="maxLength"
                @input="$emit('update:modelValue', $event.target.value)"
                @focus="handleFocus"
                @blur="handleBlur"
                :rows="rows"
                :class="[
                    'w-full px-4 py-2.5 rounded-lg border-2',
                    icon ? 'pl-10 pr-10' : 'pl-4 pr-4',
                    'transition-colors duration-200',
                    error
                        ? 'border-ex-danger focus:ring-ex-danger focus:border-ex-danger'
                        : 'border-ex-gray2 dark:border-dark-ex-gray2 focus:ring-ex-gray3 dark:focus:ring-dark-ex-gray2 focus:border-ex-gray3 dark:focus:border-dark-ex-gray2',
                    disabled
                        ? 'opacity-50 cursor-not-allowed bg-gray-50 dark:bg-gray-800'
                        : 'bg-ex-white dark:bg-dark-ex-white',
                    'text-ex-black1 dark:text-dark-ex-black1',
                    'placeholder-ex-gray4 dark:placeholder-dark-ex-gray3'
                ]"
            />

            <label
                :for="inputId"
                v-if="label"
                :class="[
                    'absolute left-10 px-1 transition-all duration-200',
                    icon ? 'left-10' : 'left-4',
                    'cursor-text',
                    'bg-ex-white dark:bg-dark-ex-white',
                    error
                        ? 'text-ex-danger dark:text-dark-ex-danger'
                        : 'text-ex-gray5 dark:text-dark-ex-gray5',
                    (isFocused || modelValue)
                        ? '-top-2 left-3 text-xs'
                        : 'top-2.5 text-sm mt-1'
                ]"
            >
                {{ label }}
                <span v-if="required" class="text-dark-ex-error">*</span>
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
                    class="text-ex-gray0 dark:text-dark-ex-gray5 hover:text-ex-gray0 dark:hover:text-dark-ex-gray5 focus:outline-none"
                >
                    <slot name="rightIcon">
                        <XMarkIcon class="h-5 w-5"/>
                    </slot>
                </button>
            </div>
        </div>

        <div v-if="hint || error || maxLength" class="ml-3 mt-1 text-xs flex justify-between">
            <span :class="error ? 'text-ex-error dark:text-dark-ex-error' : 'text-ex-gray0 dark:text-dark-ex-gray5'">
                {{ error || hint }}
            </span>
            <span v-if="maxLength" class="text-ex-gray0 dark:text-dark-ex-gray5">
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
    },
    rows: {
        type: Number,
        default: 3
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
