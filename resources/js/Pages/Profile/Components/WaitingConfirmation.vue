<script setup>
import { ref } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Lottie from '@/Components/LottieAnimation.vue';

const props = defineProps({
    show: Boolean
});

const emit = defineEmits(['update:show']);
</script>

<template>
    <BaseModal 
        :show="show" 
        @update:show="$emit('update:show', $event)"
    >
        <div class="text-center py-8">
            <div class="w-full h-64 mb-6">
                <Lottie 
                    path="/lottie-files/waiting-confirm.json"
                    :loop="true"
                />
            </div>
            
            <h2 class="text-2xl font-bold text-ex-warning mb-4">Waiting For Confirmation</h2>
            
            <p class="dark:text-dark-ex-black4 text-ex-black4 mb-2">Thank You For Completing Our Verification Process.</p>
            
            <p class="dark:text-dark-ex-black4 text-ex-black4 mb-2">This Process May Take Some Time. Please Be Patient While Your Account Is Upgraded To A Higher Level.</p>
            
            <p class="dark:text-dark-ex-black4 text-ex-black4">We Appreciate Your Cooperation!</p>
        </div>
    </BaseModal>
</template> 