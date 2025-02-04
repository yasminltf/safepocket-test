<script setup>
import BasePopup from '@/Components/Popups/BasePopup.vue';
import Icon from '@/Components/Icon.vue';

defineProps({
    show: {
        type: Boolean,
        required: true
    },
    addresses: {
        type: Array,
        required: true
    },
    title: {
        type: String,
        required: true
    },
    message: {
        type: String,
        required: true
    },
    confirmText: {
        type: String,
        required: true
    },
    refuseText: {
        type: String,
        required: true
    }
});

const emit = defineEmits(['close', 'confirm', 'refuse']);
</script>

<template>
    <BasePopup
        :show="show"
        :title="title"
        @close="emit('close')"
    >
        <div class="flex flex-col gap-6">
            <p class="text-ex-black dark:text-dark-ex-black text-center">{{ message }}</p>
            
            <div class="space-y-4">
                <div v-for="address in addresses" :key="address.id" 
                    class="p-4 rounded-xl bg-ex-black1 dark:bg-dark-ex-gray1 flex items-start gap-4 cursor-pointer hover:bg-opacity-80 transition-colors"
                >
                    <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                        <Icon :name="address.type.toLowerCase()" size="xl" />
                    </div>
                    <div class="flex-1">
                        <h4 class="text-ex-white dark:text-dark-ex-black3 font-semibold mb-1">{{ address.name }}</h4>
                        <p class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm mb-1">{{ address.phone }}</p>
                        <p class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">{{ address.address }}</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-center gap-4">
                <button
                    @click="emit('refuse')"
                    class="px-6 py-3 rounded-xl bg-ex-black1 dark:bg-dark-ex-gray1 text-ex-gray4 dark:text-dark-ex-gray5 text-sm font-medium transition-colors hover:bg-opacity-80"
                >
                    {{ refuseText }}
                </button>
                <button
                    @click="emit('confirm')"
                    class="px-6 py-3 rounded-xl bg-ex-warning dark:bg-dark-ex-warning text-ex-black3 dark:text-dark-ex-black3 text-sm font-medium transition-colors hover:bg-opacity-80"
                >
                    {{ confirmText }}
                </button>
            </div>
        </div>
    </BasePopup>
</template> 