<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import Lottie from '@/Components/LottieAnimation.vue';
import { router } from '@inertiajs/vue3';

const currentStep = ref('document'); // 'document' or 'selfie'
const documentImage = ref(null);
const selfieImage = ref(null);

const handleDocumentCapture = (image) => {
    documentImage.value = image;
    currentStep.value = 'selfie';
};

const handleSelfieCapture = (image) => {
    selfieImage.value = image;
    // Submit verification data
    router.post(route('profile.verification.submit'), {
        document: documentImage.value,
        selfie: selfieImage.value
    }, {
        onSuccess: () => {
            router.visit(route('profile.verification'));
        }
    });
};
</script>

<template>
    <AppLayout :hide-bottom-nav="true">
        <div class="min-h-screen">
            <ProfileLayout title="Passport Verification">
                <div class="flex justify-around px-4 items-center h-16 dark:bg-dark-ex-white bg-ex-black1">
                    <span class="text-ex-black1 font-bold flex items-center" :class="currentStep === 'document' ? 'text-ex-success' : 'dark:text-dark-ex-black3 text-ex-black3'">
                        <Icon name="personalcard " size="xl"/>
                        <span :class="currentStep === 'document' ? 'text-ex-success' : 'text-ex-black1'" class="ml-2">Scan Documents</span>
                    </span>
                    <div class="dark:text-dark-ex-gray5 text-ex-gray5">
                        <Icon name="arrow-right-1" size="xl" />
                    </div>
                    <span class="text-ex-black1 font-bold flex items-center" :class="currentStep === 'selfie' ? 'text-ex-success' : 'dark:text-dark-ex-black3 text-ex-black3'">
                        <Icon name="mobile-2" size="xl"/>
                        <span :class="currentStep === 'selfie' ? 'text-ex-success' : 'dark:text-dark-ex-black3 text-ex-black3'" class="ml-2">Selfie</span>
                    </span>
                </div>
                <div class="space-y-6 dark:bg-dark-ex-white bg-ex-black1 rounded-2xl p-4">
                    <!-- Document Capture Step -->
                    <div v-if="currentStep === 'document'" class="space-y-6">
                        <div class="text-center space-y-4">
                            <h2 class="text-2xl font-bold dark:text-dark-ex-black1 text-ex-black1">Scan Your Passport</h2>
                            <p class="dark:text-dark-ex-black1 text-ex-black1">Position your passport within the frame and ensure all details are clearly visible</p>
                        </div>

                        <div class="w-72 h-72 mb-6 mx-auto dark:bg-dark-ex-white bg-ex-black1 rounded-2xl">
                            <Lottie 
                                path="/lottie-files/passport.json"
                                :loop="true"
                            />
                        </div>
                    </div>

                    <!-- Selfie Capture Step -->
                    <div v-if="currentStep === 'selfie'" class="space-y-6">
                        <div class="w-72 h-72 mb-6 mx-auto dark:bg-dark-ex-white bg-ex-black1 rounded-2xl">
                            <Lottie 
                                path="/lottie-files/selfie.json"
                                :loop="true"
                            />
                        </div>
                        <div class="text-center space-y-4">
                            <h2 class="text-2xl font-bold dark:text-dark-ex-black1 text-ex-black1">Take a Selfie</h2>
                            <p class="dark:text-dark-ex-black1 text-ex-black1">Position your face within the frame and ensure good lighting</p>
                        </div>
                        
                        <div class="camera-view dark:bg-dark-ex-white bg-ex-black1 rounded-2xl p-4">
                            <!-- Camera view will be implemented here -->
                        </div>

                        <button 
                            @click="handleSelfieCapture('test-image')"
                            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 font-semibold"
                        >
                            Take Selfie
                        </button>
                    </div>

                    <button @click="showCamera = true" class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 font-semibold">
                            Continue
                        </button>
                        
                        <div v-if="showCamera" class="camera-view dark:bg-dark-ex-white bg-ex-black1 rounded-2xl p-4">
                            <!-- Camera view will be implemented here -->
                        </div>

                        <button v-if="showCamera" 
                            @click="handleDocumentCapture('test-image')"
                            class="w-full bg-ex-success text-white rounded-xl py-4 mt-6 font-semibold"
                        >
                            Capture Passport
                        </button>
                </div>
            </ProfileLayout>
        </div>
    </AppLayout>
</template> 