<script setup>
import { ref, computed, watch } from 'vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    show: {
        type: Boolean,
        required: true
    },
    transaction: {
        type: Object,
        required: true
    },
    otherParty: {
        type: Object,
        required: true
    },
    reviewSubjects: {
        type: Array,
        required: true
    }
});

const emit = defineEmits(['close', 'update:show', 'submitted']);

const ratings = ref({});
const isSubmitting = ref(false);

// Initialize ratings for each subject
watch(() => props.reviewSubjects, (subjects) => {
    if (subjects) {
        subjects.forEach(subject => {
            if (!ratings.value[subject.id]) {
                ratings.value[subject.id] = 0;
            }
        });
    }
}, { immediate: true });

const setRating = (subjectId, rating) => {
    ratings.value[subjectId] = rating;
};

const getStarClass = (subjectId, starNumber) => {
    const rating = ratings.value[subjectId] || 0;
    return starNumber <= rating ? 'text-ex-warning dark:text-dark-ex-warning' : 'text-ex-gray4 dark:text-dark-ex-gray4';
};

const getStarIcon = (subjectId, starNumber) => {
    const rating = ratings.value[subjectId] || 0;
    return starNumber <= rating ? 'Star' : 'Star-3';
};

const canSubmit = computed(() => {
    return props.reviewSubjects.every(subject => 
        ratings.value[subject.id] && ratings.value[subject.id] > 0
    );
});

const submitReview = async () => {
    if (!canSubmit.value) return;
    
    isSubmitting.value = true;
    
    try {
        const reviewData = {
            transaction_id: props.transaction.id,
            reviewed_user_id: props.otherParty.id,
            ratings: ratings.value
        };
        
        const response = await fetch('/api/transactions/' + props.transaction.reference_code + '/review', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(reviewData)
        });
        
        if (response.ok) {
            emit('submitted');
            emit('update:show', false);
        } else {
            const error = await response.json();
            console.error('Review submission failed:', error);
        }
    } catch (error) {
        console.error('Review submission error:', error);
    } finally {
        isSubmitting.value = false;
    }
};

const closeModal = () => {
    emit('update:show', false);
    emit('close');
};
</script>

<template>
    <BaseModal 
        :show="show" 
        :title="t('review.title')"
        @close="closeModal"
        @update:show="$emit('update:show', $event)"
    >
        <div class="space-y-6">
            <!-- User Info -->
            <div class="flex flex-col items-center">
                <div class="relative mb-3">
                    <img 
                        :src="otherParty.avatar || 'https://ui-avatars.com/api/?name=' + otherParty.name + '&background=22D15E'" 
                        :alt="otherParty.name" 
                        class="w-16 h-16 rounded-full object-cover p-1 border-2 border-ex-gray2 dark:border-dark-ex-gray2"
                    />
                </div>
                <h3 class="text-ex-black1 dark:text-white text-lg font-semibold">{{ otherParty.name }}</h3>
                <p class="text-ex-gray5 dark:text-dark-ex-gray5 text-sm">{{ otherParty.phone || otherParty.email }}</p>
            </div>

            <!-- Review Subjects -->
            <div class="space-y-6">
                <div 
                    v-for="subject in reviewSubjects" 
                    :key="subject.id"
                    class="space-y-3"
                >
                    <!-- Subject Title -->
                    <div class="text-ex-white dark:text-dark-ex-black4 text-lg font-semibold">
                        {{ subject.name }}
                    </div>
                    
                    <!-- Subject Description -->
                    <div class="text-ex-gray4 dark:text-dark-ex-gray5 text-sm">
                        {{ subject.description }}
                    </div>
                    
                    <!-- Star Rating in Rounded Container -->
                    <div class="bg-ex-gray3 dark:bg-dark-ex-gray3 rounded-xl p-4">
                        <div class="flex justify-center items-center">
                            <button
                                v-for="star in 5"
                                :key="star"
                                @click="setRating(subject.id, star)"
                                class="transition-colors duration-200 p-1"
                                :class="getStarClass(subject.id, star)"
                            >
                                <div class="text-ex-warning dark:text-dark-ex-warning">
                                    <Icon :name="getStarIcon(subject.id, star)" size="3xl" />
                                </div>
                            </button>
                            <div v-if="star < 5" class="w-px h-6 bg-ex-gray4 dark:bg-dark-ex-gray4 opacity-30 mx-1"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex space-x-3 pt-4">
                <button
                    @click="closeModal"
                    class="flex-1 py-3 px-4 text-ex-success dark:text-ex-success text-sm font-medium rounded-lg border border-ex-success dark:border-ex-success hover:bg-ex-success hover:text-white dark:hover:bg-ex-success dark:hover:text-white transition-colors duration-200"
                >
                    {{ t('review.tryLater') }}
                </button>
                <button
                    @click="submitReview"
                    :disabled="!canSubmit || isSubmitting"
                    class="flex-1 py-3 px-4 bg-ex-success dark:bg-ex-success text-white text-sm font-medium rounded-lg hover:bg-opacity-90 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span v-if="isSubmitting">{{ t('common.submitting') }}</span>
                    <span v-else>{{ t('review.submit') }}</span>
                </button>
            </div>
        </div>
    </BaseModal>
</template> 