<script setup>
defineProps({
    title: {
        type: String,
        required: true
    },
    message: {
        type: String,
        required: true
    }
});
</script>

<template>
    <div class="border border-dashed border-ex-gray4 dark:border-dark-ex-gray2 rounded-xl p-4 mb-8 mx-auto max-w-[80%]">
        <h4 class="text-ex-warning dark:text-dark-ex-warning text-center font-semibold mb-2">{{ $t('chat.steps.confirmation') }}</h4>
        <h4 class="text-ex-black3 dark:text-dark-ex-black3 text-center font-semibold mb-2">{{ title }}</h4>
        <p class="text-ex-black dark:text-dark-ex-black text-center text-sm">{{ message }}</p>
    </div>
</template> 