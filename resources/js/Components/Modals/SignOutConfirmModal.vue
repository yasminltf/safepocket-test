<script setup>
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean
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
    <BaseModal :show="show" @update:show="$emit('update:show', $event)">
        <div class="p-6 space-y-6">
            <div class="flex justify-end">
                <button @click="$emit('update:show', false)" class="text-ex-gray4">
                    <Icon name="close" size="xl" />
                </button>
            </div>

            <h2 class="text-2xl font-bold dark:text-dark-ex-black3 text-ex-black3 text-center">Remember Sign In Info?</h2>
            
            <p class="text-ex-gray4 text-center">
                You'll Be Able To Sign In Next Time Without Having To Enter Your Username Or Password.
            </p>

            <div class="space-y-4">
                <button @click="handleRememberAndSignOut"
                    class="w-full bg-ex-primary text-white rounded-xl py-4 font-semibold">
                    Remember And Sign Out
                </button>

                <button @click="handleSignOut"
                    class="w-full text-ex-danger font-semibold">
                    Sign Out
                </button>
            </div>
        </div>
    </BaseModal>
</template> 