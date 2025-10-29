<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import BaseModal from './BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import axios from 'axios';
import BasePopup from '../Popups/BasePopup.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: Boolean,
    initialData: {
        type: Object,
        default: () => ({
            category: null
        })
    },
    transactionType: {
        type: String,
        default: 'product'
    }
});

const emit = defineEmits(['update:show', 'save']);

const loading = ref(false);
const searchQuery = ref('');
const selectedCategory = ref(props.initialData.category);

// Watch for changes in initialData and update selectedCategory
watch(() => props.initialData.category, (newCategory) => {
    selectedCategory.value = newCategory;
}, { immediate: true });

const categories = ref([]);

const fetchCategories = async () => {
    loading.value = true;
    const response = await axios.get('/api/categories', {
        params: {
            type: props.transactionType
        }
    });
    categories.value = response.data;
    loading.value = false;
};

fetchCategories();

// Re-fetch categories when transaction type changes
watch(() => props.transactionType, () => {
    fetchCategories();
});

const filteredCategories = computed(() => {
    if (!searchQuery.value) return categories.value;
    const query = searchQuery.value.toLowerCase();
    return categories.value.filter(category =>
        category.name.toLowerCase().includes(query) ||
        category.subcategories.some(sub => sub.name.toLowerCase().includes(query))
    );
});

const save = () => {
    emit('save', { categoryId: selectedCategory.value.id, categoryName: selectedCategory.value.name });
    emit('update:show', false);
};

const toggleSubcategories = (categoryId) => {
    const category = categories.value.find(category => category.id === categoryId);
    category.showSubcategories = !category.showSubcategories;
};

// Add escape key handler
const handleEscapeKey = (event) => {
    if (event.key === 'Escape' && props.show) {
        emit('update:show', false);
    }
};

onMounted(() => {
    document.addEventListener('keydown', handleEscapeKey);
});

onUnmounted(() => {
    document.removeEventListener('keydown', handleEscapeKey);
});
</script>

<template>
    <BasePopup :show="show" title="Category" @update:show="$emit('update:show', $event)">
        <!-- loading -->
        <div v-if="loading" class="flex justify-center items-center h-full">
            <div
                class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-ex-success dark:border-dark-ex-success">
            </div>
        </div>
        <div v-else class="space-y-4">
            <div class="relative">
                <div class="text-ex-gray5 dark:text-dark-ex-gray5">
                    <Icon name="Search" class="absolute left-4 top-1/2 -translate-y-1/2" size="xl" />
                </div>
                <input v-model="searchQuery" type="text" placeholder="Search"
                    class="w-full border border-ex-gray2 dark:border-dark-ex-gray2 bg-ex-white dark:bg-dark-ex-white text-ex-black1 dark:text-dark-ex-black1 rounded-xl pl-12 pr-4 py-4 placeholder-ex-gray5 dark:placeholder-dark-ex-gray5" />
            </div>

            <div class="space-y-2 max-h-[50vh] overflow-y-auto pb-4">
                <div v-for="category in filteredCategories" :key="category.id"
                    class="bg-ex-white dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer"
                    @click="toggleSubcategories(category.id)">
                    <div class="flex items-center gap-4">
                        <i :class="category.icon" class="text-ex-gray5 dark:text-dark-ex-gray5"></i>
                        <span class="text-ex-black1 dark:text-dark-ex-black1">{{ category.name }}</span>
                        <Icon name="arrow-down" :class="{ 'rotate-180': category.showSubcategories }" size="xl"
                            class="ml-auto text-ex-gray5 dark:text-dark-ex-gray5 transition-transform duration-300" />
                    </div>

                    <transition
                        enter-active-class="transition-all duration-300 ease-out"
                        leave-active-class="transition-all duration-200 ease-in"
                        enter-from-class="opacity-0 max-h-0"
                        enter-to-class="opacity-100 max-h-[500px]"
                        leave-from-class="opacity-100 max-h-[500px]"
                        leave-to-class="opacity-0 max-h-0"
                    >
                        <div v-if="category.showSubcategories" class="mt-7 mx-4 overflow-hidden">
                            <div v-for="subcategory in category.subcategories" :key="subcategory.id" 
                                class="mt-3 rounded-2xl p-5 cursor-pointer border border-ex-gray2 dark:border-dark-ex-gray2"
                                :class="{ 
                                    'bg-ex-success dark:bg-dark-ex-success': selectedCategory?.id === subcategory.id,
                                    'bg-ex-white dark:bg-dark-ex-white': selectedCategory?.id !== subcategory.id
                                }"
                                @click.stop="selectedCategory = subcategory">
                                <span class="text-ex-black1 dark:text-dark-ex-black1">{{ subcategory.name }}</span>
                            </div>
                        </div>
                    </transition>
                </div>
            </div>
        </div>

        <div class="mt-6 pb-2">
            <button @click="save"
                class="w-full bg-ex-success dark:bg-dark-ex-success text-white rounded-xl py-4 flex items-center justify-center"
                :disabled="!selectedCategory">
                {{ t('common.done') }}
            </button>
        </div>
    </BasePopup>
</template>
