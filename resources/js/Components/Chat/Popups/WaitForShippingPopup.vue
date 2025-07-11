<script setup>
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    title: String,
    message: String,
    sellerName: String
});

const emit = defineEmits(['close']);
</script>

<template>
    <BaseModal :show="show" @close="$emit('close')" :title="title">
        <div class="p-6 text-center">
            <div class="flex justify-center items-center w-16 h-16 rounded-full bg-ex-gray-lightest mx-auto mb-4">
                <div class="text-ex-blue">
                    <Icon name="truck-time" size="xl" />
                </div>
            </div>
            <h3 class="text-lg font-semibold text-ex-black dark:text-dark-ex-black mb-2">{{ title }}</h3>
            <p class="text-sm text-ex-gray-dark dark:text-dark-ex-gray-dark" v-html="message"></p>
        </div>
    </BaseModal>
</template> 