<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <AppLayout>
        <!-- Header with back button -->
        <div class="flex items-center p-4">
            <Link :href="route('profile.index')" class="text-white">
                <Icon name="Arrow---Left-3" size="2xl" />
            </Link>
            <h1 class="text-white text-xl font-bold ml-4">Personal Information</h1>
        </div>

        <div class="p-4">
            <!-- Content will be implemented later -->
        </div>
    </AppLayout>
</template> 