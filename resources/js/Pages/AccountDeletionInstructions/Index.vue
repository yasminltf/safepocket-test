<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
import Icon from '@/Components/Icon.vue';

const goToSupport = () => {
    window.location.href = '/support';
};
</script>

<template>
    <PublicLayout>
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-ex-black1 dark:text-dark-ex-black1 mb-4">
                {{ $t('accountDeletion.title') }}
            </h1>
            <p class="text-lg text-ex-gray5 dark:text-dark-ex-gray5 max-w-2xl mx-auto">
                {{ $t('accountDeletion.subtitle') }}
            </p>
        </div>

        <!-- Main Content -->
        <div class="bg-ex-white dark:bg-dark-ex-white rounded-2xl shadow-lg p-8 mb-8">
            <div class="space-y-8">
                <!-- What happens when you delete your account -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-ex-info rounded-full flex items-center justify-center mr-4">
                            <div class="text-ex-white">
                                <Icon name="warning" size="xl" />
                            </div>
                        </div>
                        <h2 class="text-xl font-semibold text-ex-black1 dark:text-dark-ex-black1">
                            {{ $t('accountDeletion.whatHappens.title') }}
                        </h2>
                    </div>
                    <div class="ml-14 space-y-4">
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-ex-error rounded-full mt-3 mr-4 flex-shrink-0"></div>
                            <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">
                                {{ $t('accountDeletion.whatHappens.point1') }}
                            </p>
                        </div>
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-ex-error rounded-full mt-3 mr-4 flex-shrink-0"></div>
                            <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">
                                {{ $t('accountDeletion.whatHappens.point2') }}
                            </p>
                        </div>
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-ex-error rounded-full mt-3 mr-4 flex-shrink-0"></div>
                            <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">
                                {{ $t('accountDeletion.whatHappens.point3') }}
                            </p>
                        </div>
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-ex-error rounded-full mt-3 mr-4 flex-shrink-0"></div>
                            <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">
                                {{ $t('accountDeletion.whatHappens.point4') }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Requirements before deletion -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-ex-warning rounded-full flex items-center justify-center mr-4">
                            <div class="text-ex-white">
                                <Icon name="warning" size="xl" />
                            </div>
                        </div>
                        <h2 class="text-xl font-semibold text-ex-black1 dark:text-dark-ex-black1">
                            {{ $t('accountDeletion.requirements.title') }}
                        </h2>
                    </div>
                    <div class="ml-14 space-y-4">
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-ex-warning rounded-full mt-3 mr-4 flex-shrink-0"></div>
                            <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">
                                {{ $t('accountDeletion.requirements.point1') }}
                            </p>
                        </div>
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-ex-warning rounded-full mt-3 mr-4 flex-shrink-0"></div>
                            <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">
                                {{ $t('accountDeletion.requirements.point2') }}
                            </p>
                        </div>
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-ex-warning rounded-full mt-3 mr-4 flex-shrink-0"></div>
                            <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">
                                {{ $t('accountDeletion.requirements.point3') }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- How to request deletion -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-ex-success rounded-full flex items-center justify-center mr-4">
                            <div class="text-ex-white">
                                <Icon name="tick" size="xl" />
                            </div>
                        </div>
                        <h2 class="text-xl font-semibold text-ex-black1 dark:text-dark-ex-black1">
                            {{ $t('accountDeletion.howToRequest.title') }}
                        </h2>
                    </div>
                    <div class="ml-14">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 mb-6 leading-relaxed">
                            {{ $t('accountDeletion.howToRequest.description') }}
                        </p>
                        <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-6 border-l-4 border-ex-info">
                            <p class="text-ex-black1 dark:text-dark-ex-black1 leading-relaxed">
                                {{ $t('accountDeletion.howToRequest.contactText') }}
                                <button 
                                    @click="goToSupport"
                                    class="text-ex-info hover:text-ex-info/80 underline font-medium ml-1 transition-colors"
                                >
                                    {{ $t('accountDeletion.howToRequest.clickHere') }}
                                </button>
                                {{ $t('accountDeletion.howToRequest.submitRequest') }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Processing time -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-ex-info rounded-full flex items-center justify-center mr-4">
                            <div class="text-ex-white">
                                <Icon name="clock" size="xl" />
                            </div>
                        </div>
                        <h2 class="text-xl font-semibold text-ex-black1 dark:text-dark-ex-black1">
                            {{ $t('accountDeletion.processingTime.title') }}
                        </h2>
                    </div>
                    <div class="ml-14">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">
                            {{ $t('accountDeletion.processingTime.description') }}
                        </p>
                    </div>
                </section>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="bg-ex-white dark:bg-dark-ex-white rounded-2xl shadow-lg p-8">
            <div class="text-center">
                <div class="flex items-center justify-center mb-6">
                    <div class="w-8 h-8 bg-ex-info rounded-full flex items-center justify-center mr-3">
                        <div class="text-ex-white">
                            <Icon name="support" size="lg" />
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-ex-black1 dark:text-dark-ex-black1">
                        {{ $t('accountDeletion.contactInfo.title') }}
                    </h3>
                </div>
                <p class="text-ex-gray5 dark:text-dark-ex-gray5 mb-6 leading-relaxed">
                    {{ $t('accountDeletion.contactInfo.description') }}
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a 
                        href="mailto:support@safepocket.eu"
                        class="flex items-center text-ex-info hover:text-ex-info/80 font-medium transition-colors"
                    >
                        <Icon name="email" size="lg" class="mr-2" />
                        support@safepocket.eu
                    </a>
                    <button 
                        @click="goToSupport"
                        class="flex items-center bg-ex-info hover:bg-ex-info/90 text-ex-white px-6 py-3 rounded-xl font-medium transition-colors shadow-lg"
                    >
                        <Icon name="support" size="lg" class="mr-2" />
                        {{ $t('accountDeletion.contactInfo.contactSupport') }}
                    </button>
                </div>
            </div>
        </div>
    </PublicLayout>
</template> 