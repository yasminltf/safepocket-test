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
  pending: 'bg-ex-warning text-white',
  completed: 'bg-ex-success text-white',
  closed: 'bg-ex-error text-white',
  default: 'bg-ex-gray4 text-white'
}
</script> 