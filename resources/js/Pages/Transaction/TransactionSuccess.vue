<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { router } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import Lottie from '@/Components/LottieAnimation.vue';

const props = defineProps({
    transactionId: {
        type: String,
        required: true
    },
    buyerName: {
        type: String,
        required: true
    },
    timeToConfirm: {
        type: Number, // in minutes
        required: true
    }
});

const progress = ref(100);
const timeLeft = ref(props.timeToConfirm);
let progressInterval;

onMounted(() => {
    // Start the countdown
    const startTime = Date.now();
    const duration = props.timeToConfirm * 60 * 1000; // Convert minutes to milliseconds

    progressInterval = setInterval(() => {
        const elapsed = Date.now() - startTime;
        const remaining = Math.max(duration - elapsed, 0);
        progress.value = (remaining / duration) * 100;
        timeLeft.value = Math.ceil(remaining / (60 * 1000)); // Convert to minutes

        if (remaining <= 0) {
            clearInterval(progressInterval);
        }
    }, 1000);
});

onBeforeUnmount(() => {
    if (progressInterval) {
        clearInterval(progressInterval);
    }
});

const handleBack = () => {
    router.visit(route('transaction.index'));
};

const copyLink = async () => {
    const url = `${window.location.origin}/transaction/${props.transactionId}`;
    try {
        await navigator.clipboard.writeText(url);
        // You can add a toast notification here
    } catch (err) {
        console.error('Failed to copy:', err);
    }
};

const share = async () => {
    if (navigator.share) {
        try {
            await navigator.share({
                title: 'SafePocket Transaction',
                text: `Check out my transaction on SafePocket: ${props.transactionId}`,
                url: `${window.location.origin}/transaction/${props.transactionId}`
            });
        } catch (err) {
            console.error('Share failed:', err);
        }
    }
};
</script>

<template>
    <div class="min-h-screen flex flex-col" style="background: linear-gradient(180deg, #B4A0FB 0%, #DED6FD 37%, #FFF 100%);">
        <!-- Header -->
        <div class="p-4">
            
        </div>

        <!-- Title -->
        <div class="text-center mt-4 grid grid-cols-3 items-center justify-around gap-4">
            <button @click="handleBack" class="text-[#1E1E1E] mt-1 mr-2">
                <Icon name="arrow-left-2" size="3xl" />
            </button>
            <h1 class="text-2xl font-bold text-[#1E1E1E]">Transaction Created</h1>
        </div>

        <!-- Progress Circle -->
        <div class="flex-1 flex flex-col items-center justify-center px-4 space-y-8">
            <div class="relative w-48 h-48">
                <!-- Circular Progress -->
                <svg class="w-full h-full transform -rotate-90">
                    <circle
                        cx="96"
                        cy="96"
                        r="90"
                        stroke="#7852FF"
                        stroke-width="12"
                        fill="none"
                        stroke-opacity="0.2"
                    />
                    <circle
                        cx="96"
                        cy="96"
                        r="90"
                        stroke="#7852FF"
                        stroke-width="12"
                        fill="none"
                        :stroke-dasharray="565.48"
                        :stroke-dashoffset="565.48 * (1 - progress / 100)"
                        class="transition-all duration-1000 ease-linear"
                    />
                </svg>

                <!-- Placeholder for Lottie animation -->
                <div class="absolute inset-0 flex items-center justify-center w-full h-full">
                   <Lottie path="/lottie-files/hand.json" :loop="true" />
                </div>
            </div>

            <!-- Time Left -->
            <div class="text-xl font-bold text-[#7852FF]">
                {{ timeLeft }} Minutes Left
            </div>

            <!-- Success Message -->
            <div class="text-center space-y-4">
                <h2 class="text-3xl font-bold text-[#1E1E1E]">Transaction Created Successfully.</h2>
                <br><br><br><br>
                <p class="text-xl text-[#1E1E1E] font-bold">Waiting For {{ buyerName }} To Confirm The Transaction</p>
                <p class="text-md text-[#1E1E1E]">Your Transaction Was Created With Number:</p>
                <p class="text-xl font-bold text-[#1E1E1E]">{{ transactionId }}</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="p-4 flex flex-row gap-4">
            <button
                @click="copyLink"
                class="w-full py-4 px-6 border border-ex-gray2 rounded-2xl bg-white text-[#1E1E1E] font-bold flex items-center justify-center gap-2"
            >
                <Icon name="link-1" size="xl" />
                Copy Link
            </button>
            <button
                @click="share"
                class="w-full py-4 px-6 rounded-2xl bg-ex-success text-white font-bold flex items-center justify-center gap-2"
            >
                <Icon name="share-2" size="xl" />
                Share
            </button>
        </div>
    </div>
</template>

<style scoped>
.progress-circle {
    transition: stroke-dashoffset 1s linear;
    stroke-linecap: round;
    transform-origin: 50% 50%;
}
</style> 