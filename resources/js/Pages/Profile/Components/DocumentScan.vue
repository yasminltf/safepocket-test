<script setup>
import { ref, nextTick, onMounted } from 'vue';
import Icon from '@/Components/Icon.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const emit = defineEmits(['complete']);

const showCamera = ref(false);
const showCapturedImage = ref(false);
const documentImage = ref(null);
const videoStream = ref(null);
const videoRef = ref(null);
const availableCameras = ref([]);
const selectedCameraId = ref(null);
const documentFile = ref(null);

onMounted(() => {
    openCamera();
});

const loadCameras = async () => {
    try {
        const devices = await navigator.mediaDevices.enumerateDevices();
        availableCameras.value = devices.filter(device => device.kind === 'videoinput');
        
        // Prefer back camera if available
        const backCamera = availableCameras.value.find(camera => 
            camera.label.toLowerCase().includes('back') || 
            camera.label.toLowerCase().includes('environment')
        );
        
        selectedCameraId.value = backCamera?.deviceId || availableCameras.value[0]?.deviceId;
        
        console.log('Available cameras:', availableCameras.value);
    } catch (error) {
        console.error('Error loading cameras:', error);
    }
};

const switchCamera = async () => {
    if (availableCameras.value.length <= 1) return;

    const currentIndex = availableCameras.value.findIndex(camera => camera.deviceId === selectedCameraId.value);
    const nextIndex = (currentIndex + 1) % availableCameras.value.length;
    selectedCameraId.value = availableCameras.value[nextIndex].deviceId;

    await openCamera();
};

const openCamera = async () => {
    try {
        showCamera.value = true;
        await nextTick();
        
        // Stop any existing stream
        stopCamera();

        // Load cameras if not already loaded
        if (availableCameras.value.length === 0) {
            await loadCameras();
        }

        // Try different camera constraints in order of preference
        const constraintsList = [
            // First try: Use selected camera with ideal resolution
            {
                video: {
                    deviceId: selectedCameraId.value ? { exact: selectedCameraId.value } : undefined,
                    width: { ideal: 1280 },
                    height: { ideal: 720 },
                    facingMode: { ideal: 'environment' }
                }
            },
            // Second try: Just use selected camera
            {
                video: {
                    deviceId: selectedCameraId.value ? { exact: selectedCameraId.value } : undefined,
                    facingMode: { ideal: 'environment' }
                }
            },
            // Third try: Any back camera
            {
                video: {
                    facingMode: { ideal: 'environment' }
                }
            },
            // Last try: Any camera
            {
                video: true
            }
        ];

        let stream = null;
        let error = null;

        // Try each constraint until one works
        for (const constraints of constraintsList) {
            try {
                stream = await navigator.mediaDevices.getUserMedia(constraints);
                if (stream) {
                    console.log('Successfully opened camera with constraints:', constraints);
                    break;
                }
            } catch (e) {
                error = e;
                console.log('Failed with constraints:', constraints, 'Error:', e);
                continue;
            }
        }

        if (!stream) {
            throw error || new Error('No camera available');
        }

        videoStream.value = stream;
        
        if (!videoRef.value) {
            console.error('Video element not found');
            return;
        }

        videoRef.value.srcObject = stream;
        videoRef.value.muted = true;
        videoRef.value.setAttribute('playsinline', true);

        // Update available cameras after successful stream
        await loadCameras();

        await videoRef.value.play();

    } catch (error) {
        console.error('Error accessing camera:', error);
        let errorMessage = t('common.unableToAccessCamera');
        
        if (error.name === 'NotAllowedError') {
            errorMessage = t('common.cameraPermissionDenied');
        } else if (error.name === 'NotFoundError') {
            errorMessage = t('common.noCameraFound');
        } else if (error.name === 'NotReadableError' || error.name === 'TrackStartError') {
            errorMessage = t('common.cameraInUse');
        }
        
        alert(errorMessage);
        showCamera.value = false;
    }
};

const stopCamera = () => {
    if (videoStream.value) {
        videoStream.value.getTracks().forEach(track => track.stop());
        videoStream.value = null;
    }
};

const handleCapture = () => {
    const canvas = document.createElement('canvas');
    const video = videoRef.value;

    if (video) {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        // Store the data URL for preview
        documentImage.value = canvas.toDataURL('image/jpeg');
        
        // Convert canvas to blob and then to file using a Promise
        return new Promise((resolve) => {
            canvas.toBlob((blob) => {
                const file = new File([blob], 'passport_front.jpg', { type: 'image/jpeg' });
                documentFile.value = file;
                console.log('Document file created:', file);
                console.log('Document file size:', file.size);
                console.log('Document file type:', file.type);
                
                stopCamera();
                showCamera.value = false;
                showCapturedImage.value = true;
                resolve();
            }, 'image/jpeg', 0.95);
        });
    }
};

const retryCapture = () => {
    documentImage.value = null;
    documentFile.value = null;
    showCapturedImage.value = false;
    openCamera();
};

const acceptAndContinue = () => {
    // Make sure we have a file before emitting
    if (!documentFile.value) {
        console.error('Document file is not ready yet');
        alert(t('common.pleaseWait'));
        return;
    }
    
    console.log('Emitting document file:', documentFile.value);
    emit('complete', documentFile.value);
};
</script>

<template>
    <div class="space-y-6">
        <!-- Camera View -->
        <div class="space-y-6">
            <div v-if="showCamera" class="w-full aspect-[4/3] bg-black rounded-[20px] relative overflow-hidden">
                <video ref="videoRef" class="absolute inset-0 w-full h-full object-cover" autoplay playsinline muted
                    :disablePictureInPicture="true" :playsInline="true"></video>
                <!-- <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="border-2 border-dashed border-ex-success rounded-lg w-4/5 h-4/5 flex items-center justify-center">
                        <div class="text-white opacity-50">
                            <Icon name="Camera-3" size="4xl" />
                        </div>
                    </div>
                </div> -->
                <!-- Camera Switch Button -->
                <!-- <button v-if="availableCameras.length > 1" @click="switchCamera"
                    class="absolute top-4 right-4 w-10 h-10 rounded-full bg-ex-success flex items-center justify-center">
                    <Icon name="refresh-2" size="xl" class="text-white" />
                </button> -->
            </div>

            <div v-if="showCamera" class="flex justify-center gap-4">
                <button @click="handleCapture"
                    class="w-16 h-16 rounded-full dark:bg-dark-ex-white bg-ex-black1 border-4 flex items-center justify-center">
                    <div class="w-12 h-12 rounded-full dark:bg-dark-ex-white bg-ex-white"></div>
                </button>
            </div>

            <!-- Captured Image View -->
            <div v-if="showCapturedImage" class="space-y-6">
                <div class="w-full aspect-[4/3] dark:bg-dark-ex-white bg-ex-black1 rounded-2xl overflow-hidden">
                    <img :src="documentImage" alt="Captured Passport" class="w-full h-full object-cover" />
                </div>

                <div class="flex gap-4">
                    <button @click="retryCapture"
                        class="w-16 h-16 rounded-xl border-2 border-ex-success dark:bg-dark-ex-white bg-ex-white flex items-center justify-center dark:text-ex-success text-ex-success">
                        <Icon name="refresh-2" size="xl" />
                    </button>
                    <button @click="acceptAndContinue"
                        class="flex-1 items-center justify-center gap-2 bg-ex-success text-white rounded-xl py-4 font-semibold">
                        {{ $t('common.acceptAndContinue') }}
                        <Icon name="arrow-right-1" size="xl" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>