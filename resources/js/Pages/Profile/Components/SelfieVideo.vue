<script setup>
import { ref, nextTick, onMounted } from 'vue';
import axios from 'axios';
import Icon from '@/Components/Icon.vue';
import Lottie from '@/Components/LottieAnimation.vue';
import { useI18n } from 'vue-i18n';
const { t, locale } = useI18n();

const emit = defineEmits(['complete', 'recording-state-change']);

const showInitialState = ref(true);
const showCamera = ref(false);
const showRecordedVideo = ref(false);
const randomSentence = ref('');
const videoStream = ref(null);
const videoRef = ref(null);
const mediaRecorder = ref(null);
const recordedChunks = ref([]);
const isRecording = ref(false);
const recordedVideoUrl = ref(null);
const recordedVideoFile = ref(null);
const isVideoPlaying = ref(false);
const recordedVideoRef = ref(null);
const availableCameras = ref([]);
const selectedCameraId = ref(null);
const sentences = ref([]);
const sentencesLoading = ref(false);

const fetchSentences = async () => {
    sentencesLoading.value = true;
    try {
        const response = await axios.get('/api/kyc-sentences', {
            headers: {
                'Accept-Language': locale.value
            }
        });
        
        if (response.data && Array.isArray(response.data) && response.data.length > 0) {
            sentences.value = response.data.map(item => item.sentence);
            // Set initial random sentence
            randomSentence.value = sentences.value[Math.floor(Math.random() * sentences.value.length)];
        } else {
            // Fallback to hardcoded sentences if API fails
            sentences.value = [
                t('verification.selfie.shoutOut1'),
                t('verification.selfie.shoutOut2'),
                t('verification.selfie.shoutOut3'),
                t('verification.selfie.shoutOut4'),
                t('verification.selfie.shoutOut5')
            ];
            randomSentence.value = sentences.value[0];
        }
    } catch (error) {
        console.error('Error fetching KYC sentences:', error);
        // Fallback to hardcoded sentences
        sentences.value = [
            t('verification.selfie.shoutOut1'),
            t('verification.selfie.shoutOut2'),
            t('verification.selfie.shoutOut3'),
            t('verification.selfie.shoutOut4'),
            t('verification.selfie.shoutOut5')
        ];
        randomSentence.value = sentences.value[0];
    } finally {
        sentencesLoading.value = false;
    }
};

const regenerateSentence = () => {
    if (sentences.value.length === 0) return;
    
    const currentSentence = randomSentence.value;
    let newSentence;
    do {
        newSentence = sentences.value[Math.floor(Math.random() * sentences.value.length)];
    } while (newSentence === currentSentence && sentences.value.length > 1);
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

    // For iOS Safari, ensure proper video attributes
    recordedVideoRef.value.setAttribute('playsinline', 'true');
    recordedVideoRef.value.setAttribute('webkit-playsinline', 'true');
    
    // Force video display in iOS Safari
    recordedVideoRef.value.style.width = '100%';
    recordedVideoRef.value.style.height = '100%';
    recordedVideoRef.value.style.objectFit = 'cover';

    // Enable audio for playback
    recordedVideoRef.value.muted = false;
    recordedVideoRef.value.volume = 1.0;

    recordedVideoRef.value.addEventListener('ended', () => {
        isVideoPlaying.value = false;
    });

    recordedVideoRef.value.addEventListener('pause', () => {
        isVideoPlaying.value = false;
    });

    recordedVideoRef.value.addEventListener('play', () => {
        isVideoPlaying.value = true;
    });

    // For iOS Safari, try to play on first touch
    if (getBrowser() === 'safari' && /iPhone|iPad|iPod/.test(navigator.userAgent)) {
        const playPromise = recordedVideoRef.value.play();
        if (playPromise !== undefined) {
            playPromise.catch(() => {
                // Auto-play was prevented, show play button
                isVideoPlaying.value = false;
            });
        }
    }
};

onMounted(async () => {
    // Fetch KYC sentences from API
    await fetchSentences();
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

    // Try MP4 first for better compatibility with server validation
    const mp4Types = [
        'video/mp4;codecs=h264,aac',
        'video/mp4'
    ];
    
    for (const type of mp4Types) {
        if (MediaRecorder.isTypeSupported(type)) {
            return type;
        }
    }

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

const loadCameras = async () => {
    try {
        const devices = await navigator.mediaDevices.enumerateDevices();
        availableCameras.value = devices.filter(device => device.kind === 'videoinput');
        
        // Prefer front camera if available
        const frontCamera = availableCameras.value.find(camera => 
            camera.label.toLowerCase().includes('front') || 
            camera.label.toLowerCase().includes('user')
        );
        
        selectedCameraId.value = frontCamera?.deviceId || availableCameras.value[0]?.deviceId;
        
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
            // First try: Use selected camera with ideal resolution and audio
            {
                video: {
                    deviceId: selectedCameraId.value ? { exact: selectedCameraId.value } : undefined,
                    width: { ideal: 1280 },
                    height: { ideal: 720 },
                    facingMode: { ideal: 'user' }
                },
                audio: {
                    echoCancellation: true,
                    noiseSuppression: true,
                    autoGainControl: true
                }
            },
            // Second try: Just use selected camera with audio
            {
                video: {
                    deviceId: selectedCameraId.value ? { exact: selectedCameraId.value } : undefined,
                    facingMode: { ideal: 'user' }
                },
                audio: {
                    echoCancellation: true,
                    noiseSuppression: true,
                    autoGainControl: true
                }
            },
            // Third try: Any front camera with audio
            {
                video: {
                    facingMode: { ideal: 'user' }
                },
                audio: {
                    echoCancellation: true,
                    noiseSuppression: true,
                    autoGainControl: true
                }
            },
            // Last try: Any camera with audio
            {
                video: true,
                audio: {
                    echoCancellation: true,
                    noiseSuppression: true,
                    autoGainControl: true
                }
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
        videoRef.value.muted = true; // Keep muted during recording to prevent feedback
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
            
            // Create a File object from the Blob
            const fileExtension = mimeType.startsWith('video/mp4') ? 'mp4' : 'webm';
            recordedVideoFile.value = new File([blob], `selfie_video.${fileExtension}`, { type: mimeType });
            
            // Debug the created file
            console.log('Selfie video file created:', recordedVideoFile.value);
            console.log('Selfie video file size:', recordedVideoFile.value.size);
            console.log('Selfie video file type:', recordedVideoFile.value.type);
            
            showCamera.value = false;
            showRecordedVideo.value = true;
            isRecording.value = false;
        };

        const timeslice = getBrowser() === 'safari' ? 1000 : 250;
        mediaRecorder.value.start(timeslice);
        isRecording.value = true;
    } catch (error) {
        console.error('Error starting recording:', error);
        alert(t('common.unableToAccessCamera'));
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
    recordedVideoFile.value = null;
    showRecordedVideo.value = false;
    isRecording.value = false;
    openCamera();
};

const acceptAndUpload = () => {
    // Make sure we have a file before emitting
    if (!recordedVideoFile.value) {
        console.error('Video file is not ready yet');
        alert(t('common.pleaseWait'));
        return;
    }
    
    console.log('Emitting video file:', recordedVideoFile.value);
    console.log('Shoutout text:', randomSentence.value);
    console.log('SelfieVideo: Emitting recording-state-change: false');
    emit('recording-state-change', false);
    emit('complete', recordedVideoFile.value, randomSentence.value);
};

const startVerification = () => {
    showInitialState.value = false;
    console.log('SelfieVideo: Emitting recording-state-change: true');
    emit('recording-state-change', true);
    openCamera();
};
</script>

<template>
    <div class="space-y-6">
        <!-- Initial State -->
        <div v-if="showInitialState" class="space-y-6 dark:bg-dark-ex-white bg-ex-white rounded-2xl p-4 px-12">
            <div class="text-center space-y-4">
                <h2 class="text-2xl font-bold dark:text-dark-ex-black3 text-ex-black3">{{ t('verification.selfie.title') }}</h2>
                <p class="dark:text-dark-ex-black3 text-ex-black3 font-semibold text-sm">{{ t('verification.selfie.welcomeDescription') }}</p>
            </div>

            <div
                class="w-full aspect-[4/3] mb-6 mx-auto dark:bg-dark-ex-white bg-ex-black1 rounded-2xl flex items-center justify-center">
                <Lottie path="/lottie-files/face-biometric.json" :loop="true" />
            </div>

            <button @click="startVerification" class="w-full bg-ex-success text-white rounded-xl py-4 font-semibold">
                {{ t('common.continue') }}
            </button>
        </div>

        <!-- Camera View -->
        <div v-if="!showInitialState && showCamera" class="fixed inset-0 bg-black">
            <!-- Context Bar -->
            <div class="absolute top-12 left-4 right-4 z-50">
                <div class="bg-dark-ex-gray1 rounded-[18px] p-4 flex items-center justify-between shadow-lg">
                    <div class="flex items-center gap-2">
                        <button @click="() => { showInitialState = true; emit('recording-state-change', false); }" class="text-white">
                            <Icon name="arrow-left-2" size="xl" />
                        </button>
                    </div>
                    <div class="flex flex-col items-start">
                        <span class="text-ex-gray4 text-sm">{{ t('verification.selfie.context') }}</span>
                        <span class="text-white text-base font-medium">{{ randomSentence }}</span>
                    </div>
                    <button @click="regenerateSentence"
                        class="w-8 h-8 rounded-full items-center justify-center text-ex-white">
                        <Icon name="refresh-2" size="xl" />
                    </button>
                </div>
            </div>

            <!-- Camera View with Face Outline -->
            <div class="absolute inset-0">
                <video ref="videoRef" class="w-full h-full object-cover" autoplay playsinline muted
                    :disablePictureInPicture="true" :playsInline="true"></video>
                <!-- Face Outline Overlay -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="relative w-[85%] max-w-[400px]">
                        <svg width="100%" height="100%" viewBox="0 0 400 400" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="200" cy="200" rx="150" ry="175" stroke="white" stroke-width="2"
                                stroke-dasharray="10 10" />
                        </svg>
                        <!-- Recording Indicator -->
                        <div v-if="isRecording" class="absolute top-4 left-4 flex items-center gap-2">
                            <div class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></div>
                            <span class="text-white text-sm font-medium">{{ t('common.recording') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Record Button -->
            <div class="absolute bottom-0 w-full dark:bg-dark-ex-white bg-ex-black1 p-4">
                <button v-if="!isRecording" @click="startRecording"
                    class="w-full bg-ex-success text-white rounded-[28px] py-5 font-semibold flex items-center justify-center gap-2">
                    <Icon name="record-circle" size="xl" />
                    <span>{{ t('common.record') }}</span>
                </button>
                <button v-else @click="stopRecording"
                    class="w-full bg-red-500 text-white rounded-[28px] py-5 font-semibold">
                    {{ t('common.stopRecording') }}
                </button>
            </div>
        </div>

        <!-- Recorded Video View -->
        <div v-if="!showInitialState && showRecordedVideo" class="fixed inset-0 bg-black">
            <div class="absolute inset-0">
                <video ref="recordedVideoRef" class="w-full h-full object-cover" :key="recordedVideoUrl"
                    @loadedmetadata="setupVideoPlayback" controls>
                    <source :src="recordedVideoUrl" type="video/webm;codecs=vp8,opus">
                    {{ t('common.yourBrowserDoesNotSupportTheVideoTag') }}
                </video>
                <!-- Play/Pause Button Overlay -->
                <button @click="toggleVideoPlayback"
                    class="absolute inset-0 w-full h-full flex items-center justify-center bg-black bg-opacity-20">
                    <div class="w-16 h-16 rounded-full bg-dark-ex-gray3 text-ex-white bg-opacity-20 flex items-center justify-center">
                        <Icon :name="isVideoPlaying ? 'pause-circle' : 'play-circle'" size="2xl" />
                    </div>
                </button>
            </div>

            <!-- Bottom Action Buttons -->
            <div class="absolute bottom-0 w-full flex gap-4 dark:bg-dark-ex-white p-4">
                <button @click="retryRecording"
                    class="w-16 h-16 rounded-[20px] border-2 border-ex-success flex items-center justify-center text-ex-success">
                    <Icon name="refresh-2" size="xl" />
                </button>
                <button @click="acceptAndUpload"
                    class="flex-1 bg-ex-success text-white rounded-[20px] py-4 font-semibold flex items-center justify-center gap-2">
                    <Icon name="upload" size="xl" />
                    <span>{{ t('common.acceptAndUpload') }}</span>
                </button>
            </div>
        </div>
    </div>
</template>