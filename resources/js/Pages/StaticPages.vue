<script setup>

import PublicLayout from "@/Layouts/PublicLayout.vue";
import { ref, onMounted } from "vue";

const props = defineProps(
    {
        title: Object,
        subtitle: Object,
        content: Object
    }
);

const currentLanguage = ref(localStorage.getItem('language') || 'en');

onMounted(() => {
    document.querySelectorAll('p').forEach(p => {
        p.classList.add('text-ex-gray5', 'dark:text-dark-ex-gray5', 'leading-relaxed');
    });

    document.querySelectorAll('h2').forEach(h => {
        h.classList.add('text-2xl', 'font-bold', 'mb-4', 'text-ex-black1', 'dark:text-dark-ex-black1');
    });

    document.querySelectorAll('ul, ol').forEach(l => {
        l.classList.add('list-disc', 'list-inside', 'space-y-2', 'text-ex-gray5', 'dark:text-dark-ex-gray5');
    });

    document.querySelectorAll('li').forEach(li => {
        li.classList.add('leading-relaxed');
    });

    document.querySelectorAll('li').forEach(li => {
        li.classList.add('leading-relaxed');
    });

    document.querySelectorAll('blockquote').forEach(blockquote => {
        blockquote.classList.add('bg-ex-gray1', 'dark:bg-dark-ex-gray1', 'rounded-xl', 'p-6', 'border-l-4', 'border-ex-info');
    });
});

</script>

<template>
    <PublicLayout>
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-ex-black1 dark:text-dark-ex-black1 mb-4">
                {{ title[currentLanguage] }}
            </h1>
            <p v-if="subtitle !== undefined" class="text-lg text-ex-gray5 dark:text-dark-ex-gray5 max-w-2xl mx-auto">
                {{ subtitle[currentLanguage] }}
            </p>
        </div>

        <!-- Main Content -->
        <div v-html="content[currentLanguage]"
             class="bg-ex-white dark:bg-dark-ex-white rounded-2xl shadow-lg p-8"></div>
    </PublicLayout>
</template>

<style>
ol
{
    list-style-type: decimal !important;
}

.attachment__caption
{
    display: none;
}
</style>
