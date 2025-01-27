<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import { ref } from 'vue';

const isCollapsed = ref(false);
const toggleMenu = () => {
    isCollapsed.value = !isCollapsed.value;
};
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Privacy and Policy"
            :is-menu-collapsed="isCollapsed"
            @toggle-menu="toggleMenu"
        />

        <div class="p-6 pt-28">
            <!-- Content will be implemented later -->
        </div>
    </AppLayout>
</template> 