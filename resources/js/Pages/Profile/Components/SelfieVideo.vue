<script setup>
import { ref, nextTick, onMounted } from 'vue';
import Icon from '@/Components/Icon.vue';
import Lottie from '@/Components/LottieAnimation.vue';

const emit = defineEmits(['complete']);

const showInitialState = ref(true);
const showCamera = ref(false);
const showRecordedVideo = ref(false);
const randomSentence = ref('The Weather Is Rainy Today.');
const videoStream = ref(null);
const videoRef = ref(null);
const mediaRecorder = ref(null);
const recordedChunks = ref([]);
const isRecording = ref(false);
const recordedVideoUrl = ref(null);
const isVideoPlaying = ref(false);
const recordedVideoRef = ref(null);

const sentences = [
    'The Weather Is Rainy Today.',
    'I Love Sunny Days In Summer.',
    'The Mountains Are Beautiful.',
    'The Ocean Is Very Blue Today.',
    'Birds Are Singing In The Trees.'
];

const regenerateSentence = () => {
    const currentSentence = randomSentence.value;
    let newSentence;
    do {
        newSentence = sentences[Math.floor(Math.random() * sentences.length)];
    } while (newSentence === currentSentence);
    randomSentence.value = newSentence;
};

const toggleVideoPlayback = () => {
    if (!recordedVideoRef.value) return;
    
    if (isVideoPlaying.value) {
        recordedVideoRef.value.pause();
    } else {
        recordedVideoRef.value.play();
    }
    isVideoPlaying.value = !isVideoPlaying.value;
};

// Add event listeners for video playback
const setupVideoPlayback = () => {
    if (!recordedVideoRef.value) return;
    
    recordedVideoRef.value.addEventListener('ended', () => {
        isVideoPlaying.value = false;
    });
    
    recordedVideoRef.value.addEventListener('pause', () => {
        isVideoPlaying.value = false;
    });
    
    recordedVideoRef.value.addEventListener('play', () => {
        isVideoPlaying.value = true;
    });
};

onMounted(() => {
    // Don't open camera immediately, wait for user to click Continue
});

// Function to detect browser
const getBrowser = () => {
    const userAgent = navigator.userAgent.toLowerCase();
    if (userAgent.includes('safari') && !userAgent.includes('chrome')) {
        return 'safari';
    } else if (userAgent.includes('firefox')) {
        return 'firefox';
    } else if (userAgent.includes('chrome')) {
        return 'chrome';
    }
    return 'unknown';
};

// Function to get supported MIME type based on browser
const getSupportedMimeType = () => {
    const browser = getBrowser();
    
    if (browser === 'safari') {
        const types = [
            'video/mp4;codecs=h264,aac',
            'video/mp4',
            'video/webm;codecs=h264,opus'
        ];
        for (const type of types) {
            if (MediaRecorder.isTypeSupported(type)) {
                return type;
            }
        }
    }
    
    const types = [
        'video/webm;codecs=vp8,opus',
        'video/webm;codecs=vp9,opus',
        'video/webm;codecs=h264,opus',
        'video/webm',
        'video/mp4;codecs=h264,aac',
        'video/mp4'
    ];

    for (const type of types) {
        if (MediaRecorder.isTypeSupported(type)) {
            return type;
        }
    }
    
    return '';
};

const openCamera = async () => {
    try {
        showCamera.value = true;
        await nextTick();
        stopCamera();

        const constraints = {
            video: {
                facingMode: 'user',
                width: { ideal: 1280 },
                height: { ideal: 720 }
            },
            audio: true
        };

        const stream = await navigator.mediaDevices.getUserMedia(constraints);
        videoStream.value = stream;
        
        if (!videoRef.value) {
            console.error('Video element not found');
            return;
        }

        videoRef.value.srcObject = stream;
        videoRef.value.muted = true;
        await videoRef.value.play();
        
    } catch (error) {
        console.error('Error accessing camera:', error);
        showCamera.value = false;
        alert('Unable to access camera. Please ensure camera permissions are granted.');
    }
};

const stopCamera = () => {
    if (videoStream.value) {
        videoStream.value.getTracks().forEach(track => track.stop());
        videoStream.value = null;
    }
};

const startRecording = async () => {
    try {
        if (!videoStream.value) {
            await openCamera();
        }

        recordedChunks.value = [];
        const mimeType = getSupportedMimeType();
        
        const options = {
            mimeType,
            videoBitsPerSecond: 2500000
        };

        if (getBrowser() === 'safari') {
            options.audioBitsPerSecond = 64000;
        } else {
            options.audioBitsPerSecond = 128000;
        }

        mediaRecorder.value = new MediaRecorder(videoStream.value, options);

        mediaRecorder.value.ondataavailable = (event) => {
            if (event.data.size > 0) {
                recordedChunks.value.push(event.data);
            }
        };

        mediaRecorder.value.onstop = () => {
            const blob = new Blob(recordedChunks.value, { type: mimeType });
            if (recordedVideoUrl.value) {
                URL.revokeObjectURL(recordedVideoUrl.value);
            }
            recordedVideoUrl.value = URL.createObjectURL(blob);
            showCamera.value = false;
            showRecordedVideo.value = true;
            isRecording.value = false;
        };

        const timeslice = getBrowser() === 'safari' ? 1000 : 250;
        mediaRecorder.value.start(timeslice);
        isRecording.value = true;
    } catch (error) {
        console.error('Error starting recording:', error);
        alert('Failed to start recording. Please ensure camera permissions are granted.');
    }
};

const stopRecording = () => {
    if (mediaRecorder.value && mediaRecorder.value.state !== 'inactive') {
        mediaRecorder.value.stop();
        stopCamera();
    }
};

const retryRecording = () => {
    if (recordedVideoUrl.value) {
        URL.revokeObjectURL(recordedVideoUrl.value);
        recordedVideoUrl.value = null;
    }
    recordedChunks.value = [];
    showRecordedVideo.value = false;
    isRecording.value = false;
    openCamera();
};

const acceptAndUpload = () => {
    emit('complete', recordedVideoUrl.value);
};

const startVerification = () => {
    showInitialState.value = false;
    openCamera();
};
</script>

<template>
    <div class="space-y-6">
        <!-- Initial State -->
        <div v-if="showInitialState" class="space-y-6 dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 px-12">
            <div class="text-center space-y-4">
                <h2 class="text-2xl font-bold dark:text-dark-ex-black3 text-ex-black3">Biometric Verification</h2>
                <p class="dark:text-dark-ex-black3 text-ex-black3 font-semibold text-sm">For Biometric Verification, Please Place The Phone's Selfie Camera In Front Of Your Face And Say The Requested Sentence.</p>
            </div>

            <div class="w-full aspect-[4/3] mb-6 mx-auto dark:bg-dark-ex-white bg-ex-black1 rounded-2xl flex items-center justify-center">
                <Lottie path="/lottie-files/face-biometric.json" :loop="true" />
            </div>

            <button @click="startVerification" class="w-full bg-ex-success text-white rounded-xl py-4 font-semibold">
                Continue
            </button>
        </div>

        <!-- Camera View -->
        <div v-if="!showInitialState && showCamera" class="fixed inset-0 bg-black">
            <!-- Context Bar -->
            <div class="absolute top-12 left-4 right-4 z-50">
                <div class="bg-dark-ex-black1 rounded-[28px] p-4 flex items-center justify-between shadow-lg">
                    <div class="flex items-center gap-2">
                        <button @click="$emit('back')" class="text-white">
                            <Icon name="arrow-left-2" size="xl" />
                        </button>
                        <span class="text-white text-sm">Context</span>
                    </div>
                    <span class="text-white text-base font-medium">{{ randomSentence }}</span>
                    <button @click="regenerateSentence" class="w-8 h-8 rounded-full bg-dark-ex-black3 flex items-center justify-center">
                        <Icon name="refresh" size="xl" class="text-white" />
                    </button>
                </div>
            </div>

            <!-- Camera View with Face Outline -->
            <div class="absolute inset-0">
                <video
                    ref="videoRef"
                    class="w-full h-full object-cover"
                    autoplay
                    playsinline
                    muted
                    :disablePictureInPicture="true"
                    :playsInline="true"
                ></video>
                <!-- Face Outline Overlay -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="relative w-[85%] max-w-[400px]">
                        <svg width="100%" height="100%" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="200" cy="200" rx="150" ry="175" stroke="white" stroke-width="2" stroke-dasharray="10 10"/>
                        </svg>
                        <!-- Recording Indicator -->
                        <div v-if="isRecording" class="absolute top-4 left-4 flex items-center gap-2">
                            <div class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></div>
                            <span class="text-white text-sm font-medium">Recording...</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Record Button -->
            <div class="absolute bottom-8 left-4 right-4">
                <button 
                    v-if="!isRecording"
                    @click="startRecording" 
                    class="w-full bg-ex-success text-white rounded-[28px] py-5 font-semibold flex items-center justify-center gap-2"
                >
                    <Icon name="record" size="xl" />
                    <span>Record</span>
                </button>
                <button 
                    v-else
                    @click="stopRecording" 
                    class="w-full bg-red-500 text-white rounded-[28px] py-5 font-semibold"
                >
                    Stop Recording
                </button>
            </div>
        </div>

        <!-- Recorded Video View -->
        <div v-if="!showInitialState && showRecordedVideo" class="fixed inset-0 bg-black">
            <div class="absolute inset-0">
                <video 
                    ref="recordedVideoRef"
                    class="w-full h-full object-cover"
                    :key="recordedVideoUrl"
                    @loadedmetadata="setupVideoPlayback"
                >
                    <source :src="recordedVideoUrl" type="video/webm;codecs=vp8,opus">
                    Your browser does not support the video tag.
                </video>
                <!-- Play/Pause Button Overlay -->
                <button 
                    @click="toggleVideoPlayback"
                    class="absolute inset-0 w-full h-full flex items-center justify-center bg-black bg-opacity-20"
                >
                    <div class="w-16 h-16 rounded-full bg-black bg-opacity-50 flex items-center justify-center">
                        <Icon :name="isVideoPlaying ? 'pause' : 'play'" size="2xl" class="text-white" />
                    </div>
                </button>
            </div>

            <!-- Bottom Action Buttons -->
            <div class="absolute bottom-8 left-4 right-4 flex gap-4">
                <button @click="retryRecording" class="w-16 h-16 rounded-[20px] border-2 border-ex-success bg-ex-white flex items-center justify-center text-ex-success">
                    <Icon name="refresh-2" size="xl" />
                </button>
                <button @click="acceptAndUpload" class="flex-1 bg-ex-success text-white rounded-[20px] py-4 font-semibold flex items-center justify-center gap-2">
                    <Icon name="upload" size="xl" />
                    <span>Accept And Upload</span>
                </button>
            </div>
        </div>
    </div>
</template> 