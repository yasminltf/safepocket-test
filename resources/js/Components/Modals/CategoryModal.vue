<script setup>
import { ref, computed } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            category: ''
        })
    }
});

const emit = defineEmits(['update:show', 'save']);

const searchQuery = ref('');
const selectedCategory = ref(props.initialData.category);

const categories = [
    {
        id: 'digital-goods',
        name: 'Digital Goods',
        icon: 'Digital-2',
        subcategories: ['Software', 'Games', 'E-books', 'Music']
    },
    {
        id: 'home-kitchen',
        name: 'Home And Kitchen',
        icon: 'Kitchen',
        subcategories: ['Appliances', 'Cookware', 'Furniture']
    },
    {
        id: 'entertainment',
        name: 'Entertainment',
        icon: 'Entertainment',
        subcategories: ['Movies', 'Music', 'Books']
    },
    {
        id: 'musical-instruments',
        name: 'Musical Instruments',
        icon: 'Music',
        subcategories: ['Guitar', 'Piano', 'Drums']
    },
    {
        id: 'games',
        name: 'Games',
        icon: 'Game',
        subcategories: ['Video Games', 'Board Games', 'Card Games']
    }
];

const filteredCategories = computed(() => {
    if (!searchQuery.value) return categories;
    const query = searchQuery.value.toLowerCase();
    return categories.filter(category => 
        category.name.toLowerCase().includes(query) ||
        category.subcategories.some(sub => sub.toLowerCase().includes(query))
    );
});

const save = () => {
    emit('save', { category: selectedCategory.value });
    emit('update:show', false);
};
</script>

<template>
    <BaseModal :show="show" title="Category" @update:show="$emit('update:show', $event)">
        <div class="space-y-4">
            <div class="relative">
                <Icon name="Search" class="absolute left-4 top-1/2 -translate-y-1/2 text-ex-gray5 dark:text-dark-ex-gray5" size="xl" />
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Search"
                    class="w-full bg-ex-black1 dark:bg-dark-ex-gray1 text-white rounded-xl pl-12 pr-4 py-4 placeholder-ex-gray5 dark:placeholder-dark-ex-gray5"
                />
            </div>

            <div class="space-y-2 max-h-[60vh] overflow-y-auto">
                <div v-for="category in filteredCategories" :key="category.id"
                    class="bg-ex-black1 dark:bg-dark-ex-gray1 rounded-xl p-4 cursor-pointer"
                    :class="{ 'border-2 border-ex-success dark:border-dark-ex-success': selectedCategory === category.id }"
                    @click="selectedCategory = category.id"
                >
                    <div class="flex items-center gap-4">
                        <Icon :name="category.icon" size="2xl" class="text-ex-gray5 dark:text-dark-ex-gray5" />
                        <span class="text-white">{{ category.name }}</span>
                        <Icon name="arrow-down" size="xl" class="ml-auto text-ex-gray5 dark:text-dark-ex-gray5" />
                    </div>
                </div>
            </div>
        </div>

        <button 
            @click="save"
            class="w-full bg-ex-success dark:bg-dark-ex-success text-white rounded-xl py-4 mt-6 flex items-center justify-center"
            :disabled="!selectedCategory"
        >
            Done
        </button>
    </BaseModal>
</template> 