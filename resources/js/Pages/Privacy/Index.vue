<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
import Icon from '@/Components/Icon.vue';
</script>

<template>
    <PublicLayout>
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-ex-black1 dark:text-dark-ex-black1 mb-4">
                {{ $t('privacy.title') }}
            </h1>
            <p class="text-lg text-ex-gray5 dark:text-dark-ex-gray5 max-w-2xl mx-auto">
                {{ $t('privacy.subtitle') }}
            </p>
        </div>

        <!-- Main Content -->
        <div class="bg-ex-white dark:bg-dark-ex-white rounded-2xl shadow-lg p-8">
            <div class="space-y-8">
                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">1. {{ $t('privacy.introduction.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('privacy.introduction.content') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">2. {{ $t('privacy.dataController.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('privacy.dataController.content') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">3. {{ $t('privacy.dataCollected.title') }}</h2>
                    <div class="space-y-3">
                        <ul class="list-disc list-inside space-y-2 text-ex-gray5 dark:text-dark-ex-gray5">
                            <li class="leading-relaxed">{{ $t('privacy.dataCollected.item1') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.dataCollected.item2') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.dataCollected.item3') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.dataCollected.item4') }}</li>
                        </ul>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">4. {{ $t('privacy.purpose.title') }}</h2>
                    <div class="space-y-3">
                        <ul class="list-disc list-inside space-y-2 text-ex-gray5 dark:text-dark-ex-gray5">
                            <li class="leading-relaxed">{{ $t('privacy.purpose.item1') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.purpose.item2') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.purpose.item3') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.purpose.item4') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.purpose.item5') }}</li>
                        </ul>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">5. {{ $t('privacy.legalBasis.title') }}</h2>
                    <div class="space-y-3">
                        <ul class="list-disc list-inside space-y-2 text-ex-gray5 dark:text-dark-ex-gray5">
                            <li class="leading-relaxed">{{ $t('privacy.legalBasis.item1') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.legalBasis.item2') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.legalBasis.item3') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.legalBasis.item4') }}</li>
                        </ul>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">6. {{ $t('privacy.dataSharing.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('privacy.dataSharing.content') }}</p>
                        <ul class="list-disc list-inside space-y-2 text-ex-gray5 dark:text-dark-ex-gray5">
                            <li class="leading-relaxed">{{ $t('privacy.dataSharing.item1') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.dataSharing.item2') }}</li>
                        </ul>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">7. {{ $t('privacy.dataRetention.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('privacy.dataRetention.content') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">8. {{ $t('privacy.yourRights.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('privacy.yourRights.intro') }}</p>
                        <ul class="list-disc list-inside space-y-2 text-ex-gray5 dark:text-dark-ex-gray5">
                            <li class="leading-relaxed">{{ $t('privacy.yourRights.item1') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.yourRights.item2') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.yourRights.item3') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.yourRights.item4') }}</li>
                            <li class="leading-relaxed">{{ $t('privacy.yourRights.item5') }}</li>
                        </ul>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">9. {{ $t('privacy.security.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('privacy.security.content') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">10. {{ $t('privacy.internationalTransfers.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('privacy.internationalTransfers.content') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">11. {{ $t('privacy.contact.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('privacy.contact.intro') }}</p>
                        <div class="bg-ex-gray1 dark:bg-dark-ex-gray1 rounded-xl p-6 border-l-4 border-ex-info">
                            <p class="text-ex-black1 dark:text-dark-ex-black1 leading-relaxed">
                                <strong>{{ $t('privacy.contact.title') }}</strong><br>
                                <a href="mailto:support@safepocket.eu" class="text-ex-info hover:text-ex-info/80 underline">
                                    support@safepocket.eu
                                </a>
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </PublicLayout>
</template> 