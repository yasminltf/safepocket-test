<script setup>
import { ref, watch, onMounted, onBeforeUnmount } from 'vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    message: {
        type: String,
        default: ''
    },
    title: {
        type: String,
        default: ''
    },
    type: {
        type: String,
        default: 'success', // success, error, warning, info
        validator: (value) => ['success', 'error', 'warning', 'info'].includes(value)
    },
    duration: {
        type: Number,
        default: 3000
    },
    position: {
        type: String,
        default: 'top-right', // top-right, top-left, bottom-right, bottom-left, top-center, bottom-center
        validator: (value) => ['top-right', 'top-left', 'bottom-right', 'bottom-left', 'top-center', 'bottom-center'].includes(value)
    }
});

const emit = defineEmits(['update:show']);

const isVisible = ref(props.show);
let timeout = null;

watch(() => props.show, (newVal) => {
    isVisible.value = newVal;
    if (newVal && props.duration > 0) {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            isVisible.value = false;
            emit('update:show', false);
        }, props.duration);
    }
});

const close = () => {
    isVisible.value = false;
    emit('update:show', false);
    clearTimeout(timeout);
};

onMounted(() => {
    if (props.show && props.duration > 0) {
        timeout = setTimeout(() => {
            isVisible.value = false;
            emit('update:show', false);
        }, props.duration);
    }
});

onBeforeUnmount(() => {
    clearTimeout(timeout);
});

const getTypeIcon = () => {
    switch (props.type) {
        case 'success': return 'check-circle';
        case 'error': return 'close-circle';
        case 'warning': return 'warning';
        case 'info': return 'info-circle';
        default: return 'info-circle';
    }
};

const getTypeClass = () => {
    switch (props.type) {
        case 'success': return 'bg-ex-success';
        case 'error': return 'bg-ex-error';
        case 'warning': return 'bg-ex-warning';
        case 'info': return 'bg-ex-info';
        default: return 'bg-ex-success';
    }
};

const getPositionClass = () => {
    // On mobile: always center horizontally. On larger screens: honor the chosen position.
    switch (props.position) {
        case 'top-right':
            return 'top-4 left-1/2 transform -translate-x-1/2 sm:left-auto sm:right-4 sm:-translate-x-0';
        case 'top-left':
            return 'top-4 left-1/2 transform -translate-x-1/2 sm:left-4 sm:right-auto sm:-translate-x-0';
        case 'bottom-right':
            return 'bottom-4 left-1/2 transform -translate-x-1/2 sm:left-auto sm:right-4 sm:-translate-x-0';
        case 'bottom-left':
            return 'bottom-4 left-1/2 transform -translate-x-1/2 sm:left-4 sm:right-auto sm:-translate-x-0';
        case 'top-center':
            return 'top-4 left-1/2 transform -translate-x-1/2';
        case 'bottom-center':
            return 'bottom-4 left-1/2 transform -translate-x-1/2';
        default:
            return 'top-4 left-1/2 transform -translate-x-1/2 sm:left-auto sm:right-4 sm:-translate-x-0';
    }
};
</script>

<template>
    <Transition
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="transform translate-y-2 opacity-0"
        enter-to-class="transform translate-y-0 opacity-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="transform translate-y-0 opacity-100"
        leave-to-class="transform translate-y-2 opacity-0"
    >
        <div 
            v-if="isVisible" 
            class="fixed z-50 max-w-md w-full shadow-lg rounded-lg overflow-hidden"
            :class="getPositionClass()"
        >
            <div class="flex items-center p-4 bg-white dark:bg-dark-ex-white">
                <div :class="getTypeClass()" class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center text-white">
                    <Icon :name="getTypeIcon()" size="xl" />
                </div>
                <div class="ml-3 flex-1">
                    <p v-if="title" class="text-sm font-medium text-ex-black3 dark:text-dark-ex-black3">
                        {{ title }}
                    </p>
                    <p class="text-sm text-ex-black1 dark:text-dark-ex-black1">
                        {{ message }}
                    </p>
                </div>
                <button @click="close" class="ml-4 flex-shrink-0 text-ex-gray4 dark:text-dark-ex-gray4 hover:text-ex-black3 dark:hover:text-dark-ex-black3">
                    <Icon name="close" size="lg" />
                </button>
            </div>
        </div>
    </Transition>
</template> 