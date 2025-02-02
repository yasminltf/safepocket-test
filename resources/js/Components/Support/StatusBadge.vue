<template>
  <div :class="[
    'px-3 py-1 rounded-full text-sm font-medium',
    statusClasses[status] || statusClasses.default
  ]">
    {{ $t('support.status.' + status) }}
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  status: {
    type: String,
    required: true
  }
})

const statusClasses = {
  pending: 'bg-yellow-900/50 text-yellow-500',
  completed: 'bg-green-900/50 text-green-500',
  closed: 'bg-gray-700/50 text-gray-400',
  default: 'bg-gray-700/50 text-gray-400'
}
</script> 