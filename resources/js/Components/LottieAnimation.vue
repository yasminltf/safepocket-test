<script setup>
import { onMounted, onBeforeUnmount, ref } from 'vue';
import lottie from 'lottie-web';

const props = defineProps({
    path: {
        type: String,
        required: true
    },
    loop: {
        type: Boolean,
        default: true
    },
    autoplay: {
        type: Boolean,
        default: true
    },
    width: {
        type: String,
        default: '100%'
    },
    height: {
        type: String,
        default: '100%'
    }
});

const emit = defineEmits(['error']);
const container = ref(null);
let animation = null;

onMounted(() => {
    try {
        if (container.value) {
            animation = lottie.loadAnimation({
                container: container.value,
                renderer: 'svg',
                loop: props.loop,
                autoplay: props.autoplay,
                path: props.path
            });

            animation.addEventListener('DOMLoaded', () => {
                console.log('Animation loaded successfully');
            });

            animation.addEventListener('error', (error) => {
                console.error('Animation error:', error);
                emit('error', error);
            });
        }
    } catch (error) {
        console.error('Error initializing animation:', error);
        emit('error', error);
    }
});

onBeforeUnmount(() => {
    if (animation) {
        animation.destroy();
    }
});

// Expose methods to control the animation
defineExpose({
    play: () => animation?.play(),
    pause: () => animation?.pause(),
    stop: () => animation?.stop()
});
</script>

<template>
    <div 
        ref="container" 
        :style="{ 
            width: width,
            height: height
        }"
        class="flex items-center justify-center"
    ></div>
</template> 