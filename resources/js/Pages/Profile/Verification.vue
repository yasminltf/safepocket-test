<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProfileLayout from '@/Layouts/ProfileLayout.vue';
import Icon from '@/Components/Icon.vue';
import WaitingConfirmation from './Components/WaitingConfirmation.vue';
import Lottie from '@/Components/LottieAnimation.vue';
import { router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    verificationMethod: {
        type: String,
        required: false
    },
    status: {
        type: String,
        required: false
    }
});

const showWaitingConfirmation = ref(false);
const showIntro = ref(true);

const verificationMethods = ref([
    {
        id: 'passport',
        name: t('verification.passport.title'),
        icon: 'personalcard',
        status: null, // null, 'pending', 'verified'
    },
    {
        id: 'national_id',
        name: t('verification.nationalId'),
        icon: 'user-rectangle',
        status: null,
    },
    {
        id: 'driver_license',
        name: t('verification.drivingLicense'),
        icon: 'car',
        status: null,
    }
]);

// Update status when props change
if (props.verificationMethod && props.status) {
    const method = verificationMethods.value.find(m => m.id === props.verificationMethod);
    if (method) {
        method.status = props.status;
        showWaitingConfirmation.value = true;
    }
}

const handleMethodClick = (methodId) => {
    const method = verificationMethods.value.find(m => m.id === methodId);
    // Don't proceed if method is pending
    if (method && method.status === 'pending') return;

    if (methodId === 'passport') {
        router.visit(route('profile.passport-verification'));
    } else if (methodId === 'national_id') {
        router.visit(route('profile.national-id-verification'));
    } else if (methodId === 'driver_license') {
        router.visit(route('profile.driver-license-verification'));
    }
};

const handleVerificationComplete = (methodId) => {
    const method = verificationMethods.value.find(m => m.id === methodId);
    if (method) {
        method.status = 'pending';
    }
    showWaitingConfirmation.value = true;
};
</script>

<template>
    <AppLayout :hide-bottom-nav="true">
        <div class="min-h-screen">
            <ProfileLayout :title="$t('verification.title')">
                <div class="space-y-6">
                    <!-- Welcome Section with Animation -->
                    <div v-if="showIntro" class="p-6 text-center">
                        <div class="w-72 h-72 mb-6 mx-auto dark:bg-dark-ex-white bg-ex-black1 rounded-2xl">
                            <Lottie 
                                path="/lottie-files/verification.json"
                                :loop="true"
                            />
                        </div>
                        <h2 class="text-2xl font-bold dark:text-dark-ex-black1 text-ex-black1 mb-2">{{ $t('verification.welcome') }}</h2>
                        <p class="dark:text-dark-ex-black1 text-ex-black1">{{ $t('verification.welcomeDescription') }}</p>
                        
                        <div class="flex justify-around mt-8">
                            <div class="text-center">
                                <div class="dark:text-dark-ex-black1 text-ex-black1">
                                    <Icon name="Camera-3" size="2xl" />
                                </div>
                                <p class="dark:text-dark-ex-black1 text-ex-black1 font-bold">{{ $t('verification.smpRearCamera') }}</p>
                            </div>
                            <div class="text-center">
                                <div class="dark:text-dark-ex-black1 text-ex-black1">
                                    <Icon name="transform" size="2xl" />
                                </div>
                                <p class="dark:text-dark-ex-black1 text-ex-black1 font-bold">{{ $t('verification.smpRearCamera') }}</p>
                            </div>
                            <div class="text-center">
                                <div class="dark:text-dark-ex-black1 text-ex-black1">
                                    <Icon name="flash-light" size="2xl" />
                                </div>
                                <p class="dark:text-dark-ex-black1 text-ex-black1 font-bold">{{ $t('verification.smpRearCamera') }}</p>
                            </div>
                        </div>

                        <button 
                            @click="showIntro = false"
                            class="w-full bg-ex-success text-white rounded-xl py-4 mt-12 font-semibold"
                        >
                            {{ $t('common.continue') }}
                        </button>
                    </div>

                    <!-- Verification Methods -->
                    <div v-if="!showIntro" class="space-y-2">
                        <h3 class="text-xl text-white px-2">{{ $t('verification.selectMethod') }}</h3>
                        <div v-for="method in verificationMethods" 
                            :key="method.id"
                            @click="handleMethodClick(method.id)"
                            :class="{ 'cursor-pointer': !method.status, 'opacity-75 cursor-not-allowed': method.status === 'pending' }"
                            class="w-full dark:bg-dark-ex-white bg-ex-black1 rounded-xl p-4 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="dark:text-dark-ex-black1 text-ex-black1">
                                    <Icon :name="method.icon" size="2xl" />
                                </div>
                                <span class="dark:text-dark-ex-black3 text-ex-black3 text-lg">{{ method.name }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span v-if="method.status === 'pending'" class="text-ex-warning">{{ $t('common.pending') }}</span>
                                <span v-else-if="method.status === 'verified'" class="text-ex-success">{{ $t('common.verified') }}</span>
                                <div v-if="!method.status" class="dark:text-dark-ex-black1 text-ex-black1">
                                    <Icon name="Plus-3" size="xl" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </ProfileLayout>

            <!-- Waiting Confirmation Modal -->
            <WaitingConfirmation
                v-if="showWaitingConfirmation"
                v-model:show="showWaitingConfirmation"
            />
        </div>
    </AppLayout>
</template> 