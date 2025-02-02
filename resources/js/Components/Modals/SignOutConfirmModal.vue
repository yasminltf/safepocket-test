<script setup>
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';

defineProps({
    show: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:show', 'confirm']);

const handleRememberAndSignOut = () => {
    emit('confirm', true); // true indicates remember
};

const handleSignOut = () => {
    emit('confirm', false); // false indicates don't remember
};
</script>

<template>
    <BaseModal :title="$t('signOut.title')" :show="show" @update:show="$emit('update:show', $event)">
        <div class="bg-white dark:bg-dark-ex-white rounded-t-3xl p-6 space-y-6">
            <p class="text-ex-black1 dark:text-dark-ex-black3 font-semibold">
                {{ $t('signOut.description') }}
            </p>

            <div class="space-y-3">
                <button @click="handleRememberAndSignOut"
                    class="w-full bg-ex-success dark:bg-ex-info text-white font-semibold py-4 rounded-xl">
                    {{ $t('signOut.rememberAndSignOut') }}
                </button>

                <button @click="handleSignOut"
                    class="w-full border border-ex-gray2 dark:border-dark-ex-gray2 text-ex-error font-semibold py-4 rounded-xl">
                    {{ $t('signOut.signOut') }}
                </button>
            </div>
        </div>
    </BaseModal>
</template> 