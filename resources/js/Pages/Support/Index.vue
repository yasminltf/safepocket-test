<template>
  <AppLayout>
    <div class="flex flex-col h-full bg-dark-800">
      <!-- Header -->
      <div class="flex items-center px-4 py-3 border-b border-dark-600">
        <div class="flex items-center space-x-3">
          <Link :href="route('dashboard')" class="text-gray-400 hover:text-white">
            <div class="w-8 h-8 flex items-center justify-center">
              <ArrowLeftIcon class="w-6 h-6" />
            </div>
          </Link>
          <h1 class="text-xl font-semibold text-white">{{ $t('support.title') }}</h1>
        </div>
      </div>

      <!-- Support Tickets List -->
      <div class="flex-1 overflow-y-auto px-4 py-4 space-y-4">
        <template v-for="ticket in tickets" :key="ticket.id">
          <div class="bg-dark-700 rounded-lg p-4 space-y-3">
            <!-- Ticket Header -->
            <div class="flex justify-between items-center">
              <div class="flex items-center space-x-2">
                <div class="text-gray-400">{{ $t('support.security') }}</div>
                <div class="h-4 w-px bg-dark-600"></div>
                <div class="text-primary">{{ ticket.priority }}</div>
              </div>
              <div class="flex items-center">
                <StatusBadge :status="ticket.status" />
                <button class="ml-2 text-gray-400 hover:text-white">
                  <div class="w-8 h-8 flex items-center justify-center">
                    <EllipsisHorizontalIcon class="w-6 h-6" />
                  </div>
                </button>
              </div>
            </div>

            <!-- Ticket Title -->
            <div class="text-white font-medium">{{ ticket.title }}</div>

            <!-- Ticket Messages -->
            <div class="space-y-3">
              <div v-for="message in ticket.messages" :key="message.id" 
                   class="flex items-start space-x-3">
                <img :src="message.user.avatar" :alt="message.user.name" 
                     class="w-8 h-8 rounded-full object-cover" />
                <div class="flex-1">
                  <div class="flex items-center justify-between">
                    <div class="text-white font-medium">{{ message.user.name }}</div>
                    <div class="text-gray-400 text-sm">{{ message.time }}</div>
                  </div>
                  <div class="mt-1 text-gray-300">{{ message.content }}</div>
                </div>
              </div>
            </div>
          </div>
        </template>
      </div>

      <!-- New Ticket Button -->
      <div class="p-4 border-t border-dark-600">
        <button @click="openNewTicket" 
                class="w-full bg-primary hover:bg-primary-dark text-white font-medium py-3 px-4 rounded-lg transition duration-200">
          {{ $t('support.create_ticket') }}
        </button>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import StatusBadge from '@/Components/Support/StatusBadge.vue'
import { ArrowLeftIcon, EllipsisHorizontalIcon } from '@heroicons/vue/24/outline'

const tickets = ref([
  {
    id: 1,
    title: 'I Forgot Pin Code',
    priority: 'High',
    status: 'pending',
    messages: [
      {
        id: 1,
        user: {
          name: 'Arash',
          avatar: '/path/to/avatar.jpg'
        },
        content: 'I Forgot My Pin Code. I Want To Create New Pin Code. Plz Help Me',
        time: '16:50'
      }
    ]
  }
  // Add more sample tickets as needed
])

const openNewTicket = () => {
  // Implement new ticket creation logic
}
</script> 