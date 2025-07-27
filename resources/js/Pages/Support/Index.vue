<template>
  <AppLayout>
      <!-- Header -->
        <div class="dark:bg-dark-ex-white bg-ex-black flex items-center justify-between mt-12 px-6 pb-6 pt-4 border-b dark:border-dark-ex-gray2 border-ex-black">
            <h1 class="text-ex-black1 dark:text-dark-ex-black4 font-bold text-xl">{{ $t('support.title') }}</h1>
            <Link :href="route('support.create')">
                <NewTicketButton icon="Plus-3" width="w-full sm:w-[200px]">
                    {{ $t('support.create_ticket') }}
                </NewTicketButton>
            </Link>
      </div>

        <div class="dark:bg-dark-ex-gray1 bg-ex-black h-screen">
            <div class="top-[88px] left-0 right-0 px-6 py-6 bg-ex-black dark:bg-dark-ex-white">
                <!-- Search Bar -->
                <div class="relative flex items-center justify-between">
                    <TextInput :placeholder="$t('chat.searchPlaceholder')" icon="Search-3" icon-size="xl" :label="$t('chat.searchPlaceholder')" class="w-full" />
                    <button class="ml-4 border border-ex-gray2 dark:border-ex-black1 text-ex-black1 dark:text-dark-ex-black4 rounded-xl p-3" :title="$t('chat.filter')">
                        <Icon name="Filter-3" size="xl" />
                </button>
              </div>
            </div>

            <!-- Ticket List -->
            <div class="flex-1 overflow-y-auto px-4 mt-4">
                <Link v-for="ticket in tickets" :key="ticket.id" :href="route('support.show', ticket.id)">
                    <SupportTicket :ticket="ticket" class="mb-4" />
                </Link>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import SupportTicket from '@/Components/Support/SupportTicket.vue'
import TextInput from '@/Components/TextInput.vue'
import Icon from '@/Components/Icon.vue'
import NewTicketButton from '@/Components/NewTicketButton.vue'

defineProps({
    tickets: Array,
});
</script> 