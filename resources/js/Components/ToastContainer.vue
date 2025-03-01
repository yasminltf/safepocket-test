<script setup>
import { computed } from 'vue';
import Toast from '@/Components/Toast.vue';
import ToastService from '@/Services/ToastService';

// Group toasts by position
const groupedToasts = computed(() => {
    const groups = {};
    
    ToastService.toasts.forEach(toast => {
        if (!groups[toast.position]) {
            groups[toast.position] = [];
        }
        groups[toast.position].push(toast);
    });
    
    return groups;
});

const positions = [
    'top-left', 'top-center', 'top-right',
    'bottom-left', 'bottom-center', 'bottom-right'
];

const hideToast = (id) => {
    ToastService.hide(id);
};
</script>

<template>
    <div>
        <template v-for="position in positions" :key="position">
            <div 
                v-if="groupedToasts[position]" 
                class="fixed z-50 p-4 flex flex-col"
                :class="{
                    'top-0': position.includes('top'),
                    'bottom-0': position.includes('bottom'),
                    'left-0': position.includes('left'),
                    'right-0': position.includes('right'),
                    'left-1/2 transform -translate-x-1/2': position.includes('center'),
                    'items-start': position.includes('left'),
                    'items-end': position.includes('right'),
                    'items-center': position.includes('center'),
                }"
            >
                <Toast
                    v-for="toast in groupedToasts[position]"
                    :key="toast.id"
                    :show="toast.show"
                    :message="toast.message"
                    :title="toast.title"
                    :type="toast.type"
                    :duration="toast.duration"
                    :position="toast.position"
                    class="mb-2 last:mb-0"
                    @update:show="(value) => !value && hideToast(toast.id)"
                />
            </div>
        </template>
    </div>
</template> 