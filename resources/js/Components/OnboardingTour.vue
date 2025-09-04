<template>
  <div v-if="isActive" class="fixed inset-0 z-[9999] overflow-hidden">
    <!-- Overlay with cutout -->
    <div 
      class="absolute inset-0 bg-black bg-opacity-75 transition-opacity duration-300"
      :style="overlayStyle"
    ></div>

    <!-- Spotlight border for highlighted element -->
    <div
      v-if="currentStep && highlightedRect"
      class="absolute pointer-events-none transition-all duration-500 ease-in-out"
      :style="spotlightStyle"
    >
      <div class="absolute inset-0 rounded-lg border-2 border-white shadow-2xl animate-pulse"></div>
    </div>

    <!-- Tour popup -->
    <div
      v-if="currentStep"
      class="absolute z-10 max-w-sm bg-white dark:bg-ex-black2 rounded-2xl shadow-2xl p-6 transition-all duration-300"
      :style="popupStyle"
    >
      <!-- Header -->
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-ex-black1 dark:text-ex-gray0">
          {{ $t(`tour.${tourName}.${currentStep.key}.title`) }}
        </h3>
        <button
          @click="closeTour"
          class="text-ex-black1 dark:text-ex-gray2 hover:text-ex-black1 dark:hover:text-ex-gray0 transition-colors"
        >
          <Icon name="X" size="lg" />
        </button>
      </div>

      <!-- Content -->
      <p class="text-ex-black2 dark:text-ex-gray1 mb-6 leading-relaxed">
        {{ $t(`tour.${tourName}.${currentStep.key}.description`) }}
      </p>

      <!-- Progress indicators -->
      <div class="flex items-center justify-center mb-6 space-x-2">
        <div
          v-for="(step, index) in steps"
          :key="step.key"
          class="w-2 h-2 rounded-full transition-colors duration-200"
          :class="index === currentStepIndex ? 'bg-ex-info' : 'bg-ex-gray2 dark:bg-ex-gray3'"
        ></div>
      </div>

      <!-- Actions -->
      <div class="flex items-center justify-between">
        <button
          v-if="currentStepIndex > 0"
          @click="previousStep"
          class="flex items-center space-x-2 px-4 py-2 text-ex-black1 dark:text-ex-gray2 hover:text-ex-black1 dark:hover:text-ex-gray0 transition-colors"
        >
          <Icon name="ChevronLeft" size="sm" />
          <span>{{ $t('common.previous') }}</span>
        </button>
        <div v-else></div>

        <div class="flex items-center space-x-3">
          <button
            @click="skipTour"
            class="px-4 py-2 text-ex-black1 dark:text-ex-gray2 hover:text-ex-black1 dark:hover:text-ex-gray0 transition-colors"
          >
            {{ $t('tour.skip') }}
          </button>
          <button
            @click="nextStep"
            class="flex items-center space-x-2 px-6 py-2 bg-ex-info text-white rounded-xl hover:bg-blue-600 transition-colors"
          >
            <span>{{ isLastStep ? $t('tour.finish') : $t('common.next') }}</span>
            <Icon v-if="!isLastStep" name="ChevronRight" size="sm" />
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import Icon from '@/Components/Icon.vue'
import axios from 'axios'

const props = defineProps({
  tourName: {
    type: String,
    required: true
  },
  steps: {
    type: Array,
    required: true
  },
  autoStart: {
    type: Boolean,
    default: true
  }
})

const emit = defineEmits(['tour-completed', 'tour-skipped', 'tour-closed'])

// Reactive state
const isActive = ref(false)
const currentStepIndex = ref(0)
const highlightedRect = ref(null)
const popupPosition = ref({ top: 0, left: 0 })

// Computed properties
const currentStep = computed(() => props.steps[currentStepIndex.value])
const isLastStep = computed(() => currentStepIndex.value === props.steps.length - 1)

const spotlightStyle = computed(() => {
  if (!highlightedRect.value) return {}

  const rect = highlightedRect.value
  const padding = 8

  return {
    top: `${rect.top - padding}px`,
    left: `${rect.left - padding}px`,
    width: `${rect.width + padding * 2}px`,
    height: `${rect.height + padding * 2}px`,
  }
})

const popupStyle = computed(() => {
  return {
    top: `${popupPosition.value.top}px`,
    left: `${popupPosition.value.left}px`,
  }
})

const overlayStyle = computed(() => {
  if (!highlightedRect.value) return {}

  const rect = highlightedRect.value
  const padding = 8

  // Create a cutout effect using clip-path
  return {
    clipPath: `polygon(
      0% 0%, 
      0% 100%, 
      ${rect.left - padding}px 100%, 
      ${rect.left - padding}px ${rect.top - padding}px, 
      ${rect.left + rect.width + padding}px ${rect.top - padding}px, 
      ${rect.left + rect.width + padding}px ${rect.top + rect.height + padding}px, 
      ${rect.left - padding}px ${rect.top + rect.height + padding}px, 
      ${rect.left - padding}px 100%, 
      100% 100%, 
      100% 0%
    )`
  }
})

// Tour control methods
const startTour = async () => {
  currentStepIndex.value = 0
  isActive.value = true
  await nextTick()
  updateHighlight()
}

const nextStep = async () => {
  if (isLastStep.value) {
    finishTour()
  } else {
    currentStepIndex.value++
    await nextTick()
    updateHighlight()
  }
}

const previousStep = async () => {
  if (currentStepIndex.value > 0) {
    currentStepIndex.value--
    await nextTick()
    updateHighlight()
  }
}

const skipTour = () => {
  markTourAsCompleted()
  emit('tour-skipped')
  closeTour()
}

const finishTour = () => {
  markTourAsCompleted()
  emit('tour-completed')
  closeTour()
}

const closeTour = () => {
  isActive.value = false
  emit('tour-closed')
}

// Highlight and positioning
const updateHighlight = async () => {
  await nextTick()

  if (!currentStep.value || !currentStep.value.selector) {
    highlightedRect.value = null
    positionPopup()
    return
  }

  const element = document.querySelector(currentStep.value.selector)
  if (!element) {
    console.warn(`Tour element not found: ${currentStep.value.selector}`)
    highlightedRect.value = null
    positionPopup()
    return
  }

  // Scroll element into view
  element.scrollIntoView({
    behavior: 'smooth',
    block: 'center',
    inline: 'center'
  })

  // Wait for scroll to complete
  setTimeout(() => {
    const rect = element.getBoundingClientRect()
    highlightedRect.value = {
      top: rect.top,
      left: rect.left,
      width: rect.width,
      height: rect.height
    }
    positionPopup(rect)
  }, 300)
}

const positionPopup = (targetRect = null) => {
  const popup = { width: 384, height: 300 } // max-w-sm approximation
  const viewport = {
    width: window.innerWidth,
    height: window.innerHeight
  }

  let top, left

  if (targetRect) {
    // Position relative to highlighted element
    const preferredPosition = currentStep.value.position || 'bottom'

    switch (preferredPosition) {
      case 'top':
        top = targetRect.top - popup.height - 20
        left = targetRect.left + (targetRect.width / 2) - (popup.width / 2)
        break
      case 'bottom':
        top = targetRect.bottom + 20
        left = targetRect.left + (targetRect.width / 2) - (popup.width / 2)
        break
      case 'left':
        top = targetRect.top + (targetRect.height / 2) - (popup.height / 2)
        left = targetRect.left - popup.width - 20
        break
      case 'right':
        top = targetRect.top + (targetRect.height / 2) - (popup.height / 2)
        left = targetRect.right + 20
        break
      default:
        top = targetRect.bottom + 20
        left = targetRect.left + (targetRect.width / 2) - (popup.width / 2)
    }
  } else {
    // Center in viewport
    top = (viewport.height / 2) - (popup.height / 2)
    left = (viewport.width / 2) - (popup.width / 2)
  }

  // Ensure popup stays within viewport
  top = Math.max(20, Math.min(top, viewport.height - popup.height - 20))
  left = Math.max(20, Math.min(left, viewport.width - popup.width - 20))

  popupPosition.value = { top, left }
}

// User preference tracking
const markTourAsCompleted = async () => {
  try {
    await axios.post('/api/user/tour-completed', {
      tour_name: props.tourName
    })
  } catch (error) {
    console.error('Failed to mark tour as completed:', error)
  }
}

const checkTourStatus = async () => {
  try {
    const response = await axios.get(`/api/user/tour-status/${props.tourName}`)
    return response.data.completed
  } catch (error) {
    console.error('Failed to check tour status:', error)
    return false
  }
}

// Event handlers
const handleResize = () => {
  if (isActive.value) {
    updateHighlight()
  }
}

const handleKeydown = (event) => {
  if (!isActive.value) return

  if (event.key === 'Escape') {
    closeTour()
  } else if (event.key === 'ArrowRight') {
    nextStep()
  } else if (event.key === 'ArrowLeft') {
    previousStep()
  }
}

// Lifecycle
onMounted(async () => {
  window.addEventListener('resize', handleResize)
  window.addEventListener('keydown', handleKeydown)

  if (props.autoStart) {
    const completed = await checkTourStatus()
    if (!completed) {
      // Small delay to ensure page is fully rendered
      setTimeout(startTour, 1000)
    }
  }
})

onUnmounted(() => {
  window.removeEventListener('resize', handleResize)
  window.removeEventListener('keydown', handleKeydown)
})

// Watch for step changes
watch(currentStep, () => {
  updateHighlight()
}, { deep: true })

// Expose methods for manual control
defineExpose({
  startTour,
  closeTour,
  isActive: computed(() => isActive.value)
})
</script>

<style scoped>
/* Additional animations for smooth transitions */
@keyframes spotlight {
  0%, 100% { box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.3); }
  50% { box-shadow: 0 0 0 8px rgba(255, 255, 255, 0.5); }
}

.animate-pulse {
  animation: spotlight 2s ease-in-out infinite;
}
</style>
