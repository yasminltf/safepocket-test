<script setup>
import { ref, computed } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import Lottie from '@/Components/LottieAnimation.vue';

const props = defineProps({
    show: Boolean
});

const emit = defineEmits(['update:show', 'complete']);

const step = ref('document'); // 'document' or 'selfie'
const showCamera = ref(false);
const capturedImage = ref(null);
const capturedVideo = ref(null);
const isRecording = ref(false);
const randomSentence = ref('The Weather Is Rainy Today.');

const title = computed(() => step.value === 'document' ? 'Passport' : 'Selfie');

const handleCapture = (file) => {
    if (step.value === 'document') {
        capturedImage.value = file;
    } else {
        capturedVideo.value = file;
    }
    showCamera.value = false;
};

const handleRetry = () => {
    if (step.value === 'document') {
        capturedImage.value = null;
    } else {
        capturedVideo.value = null;
    }
    showCamera.value = true;
};

const handleContinue = () => {
    if (step.value === 'document') {
        if (!capturedImage.value) {
            showCamera.value = true;
        } else {
            step.value = 'selfie';
            capturedImage.value = null;
            showCamera.value = false;
        }
    } else {
        if (!capturedVideo.value) {
            showCamera.value = true;
        } else {
            emit('complete');
            emit('update:show', false);
        }
    }
};

const startRecording = () => {
    isRecording.value = true;
    // Implement actual recording logic here
};

const stopRecording = () => {
    isRecording.value = false;
    // Implement actual recording stop logic here
    // For now, we'll simulate a captured video
    capturedVideo.value = 'simulated-video';
};
</script>

<template>
    <BaseModal :show="show" :title="title" @update:show="$emit('update:show', $event)">
        <!-- Steps Indicator -->
        <div class="flex items-center gap-4 mb-6">
            <div class="flex-1">
                <div class="flex items-center gap-2 text-lg" :class="step === 'document' ? 'text-ex-success' : 'text-dark-ex-gray5'">
                    <Icon name="passport" size="xl" />
                    <span>Identity Doc</span>
                </div>
                <div class="h-1 bg-ex-success rounded-full mt-2" :class="step === 'document' ? 'w-full' : 'w-0'"></div>
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-2 text-lg" :class="step === 'selfie' ? 'text-ex-success' : 'text-dark-ex-gray5'">
                    <Icon name="camera" size="xl" />
                    <span>Selfie</span>
                </div>
                <div class="h-1 bg-ex-success rounded-full mt-2" :class="step === 'selfie' ? 'w-full' : 'w-0'"></div>
            </div>
        </div>

        <!-- Document Capture Step -->
        <div v-if="step === 'document'" class="space-y-6">
            <div v-if="!showCamera && !capturedImage" class="text-center">
                <div class="w-full h-64 mb-6">
                    <Lottie 
                        path="/lottie-files/passport.json"
                        :loop="true"
                    />
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Passport</h3>
                <p class="text-dark-ex-gray5 mb-6">Take A Clear Photo Of The Front Of Your Passport. Camera Capture With A Mobile Device Will Improve Photo Quality</p>
            </div>

            <!-- Camera View for Document -->
            <div v-if="showCamera && !capturedImage" class="relative aspect-[3/4] bg-black rounded-xl overflow-hidden">
                <!-- Camera implementation would go here -->
                <div class="absolute inset-0 border-2 border-ex-success rounded-xl"></div>
                <button @click="handleCapture('simulated-image')" class="absolute bottom-4 left-1/2 -translate-x-1/2 w-16 h-16 rounded-full border-4 border-white"></button>
            </div>

            <!-- Captured Document Preview -->
            <div v-if="capturedImage" class="relative aspect-[3/4] bg-black rounded-xl overflow-hidden">
                <img src="/preview-passport.jpg" alt="Captured passport" class="w-full h-full object-cover" />
                <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-4">
                    <button @click="handleRetry" class="w-12 h-12 rounded-xl bg-dark-ex-gray1 flex items-center justify-center">
                        <Icon name="refresh" size="xl" class="text-dark-ex-gray5" />
                    </button>
                    <button @click="handleContinue" class="flex-1 mx-4 bg-ex-success text-white rounded-xl py-4 font-semibold">
                        Accept And Continue
                    </button>
                </div>
            </div>
        </div>

        <!-- Selfie Capture Step -->
        <div v-else class="space-y-6">
            <div v-if="!showCamera && !capturedVideo" class="text-center">
                <div class="w-full h-64 mb-6">
                    <Lottie 
                        path="/lottie-files/face-biometric.json"
                        :loop="true"
                    />
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Biometric Verification</h3>
                <p class="text-dark-ex-gray5 mb-6">For Biometric Verification, Please Place The Phone's Selfie Camera In Front Of Your Face And Say The Requested Sentence.</p>
            </div>

            <!-- Camera View for Selfie -->
            <div v-if="showCamera && !capturedVideo" class="relative aspect-[3/4] bg-black rounded-xl overflow-hidden">
                <!-- Context Bar -->
                <div class="absolute top-4 left-4 right-4 bg-black bg-opacity-50 backdrop-blur rounded-xl p-4 flex items-center justify-between">
                    <Icon name="Arrow---Left-3" size="xl" class="text-white" />
                    <span class="text-white">{{ randomSentence }}</span>
                    <Icon name="refresh" size="xl" class="text-white" />
                </div>
                
                <!-- Record Button -->
                <button 
                    @click="isRecording ? stopRecording() : startRecording()"
                    class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center justify-center"
                >
                    <div class="w-16 h-16 rounded-full border-4 border-white flex items-center justify-center">
                        <div class="w-12 h-12 rounded-full" :class="isRecording ? 'bg-ex-danger' : 'bg-white'"></div>
                    </div>
                    <span class="absolute -bottom-8 text-white font-semibold">{{ isRecording ? 'Stop' : 'Record' }}</span>
                </button>
            </div>

            <!-- Captured Video Preview -->
            <div v-if="capturedVideo" class="relative aspect-[3/4] bg-black rounded-xl overflow-hidden">
                <video src="/preview-video.mp4" class="w-full h-full object-cover"></video>
                <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-4">
                    <button @click="handleRetry" class="w-12 h-12 rounded-xl bg-dark-ex-gray1 flex items-center justify-center">
                        <Icon name="refresh" size="xl" class="text-dark-ex-gray5" />
                    </button>
                    <button @click="handleContinue" class="flex-1 mx-4 bg-ex-success text-white rounded-xl py-4 font-semibold">
                        Accept And Upload
                    </button>
                </div>
            </div>
        </div>

        <!-- Continue Button -->
        <button 
            v-if="!showCamera && !capturedImage && !capturedVideo"
            @click="handleContinue"
            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 font-semibold"
        >
            Continue
        </button>
    </BaseModal>
</template> 