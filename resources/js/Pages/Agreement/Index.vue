<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
import Icon from '@/Components/Icon.vue';
</script>

<template>
    <PublicLayout>
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-ex-black1 dark:text-dark-ex-black1 mb-4">
                {{ $t('agreement.title') }}
            </h1>
            <p class="text-lg text-ex-gray5 dark:text-dark-ex-gray5 max-w-2xl mx-auto">
                {{ $t('agreement.subtitle') }}
            </p>
        </div>

        <!-- Main Content -->
        <div class="bg-ex-white dark:bg-dark-ex-white rounded-2xl shadow-lg p-8">
            <div class="space-y-8">
                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">1. {{ $t('agreement.about.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.about.p1') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.about.p2') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">2. {{ $t('agreement.account.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.account.p1') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.account.p2') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.account.p3') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">3. {{ $t('agreement.transaction.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.transaction.p1') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.transaction.p2') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.transaction.p3') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.transaction.p4') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">4. {{ $t('agreement.fees.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.fees.p1') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">5. {{ $t('agreement.safety.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.safety.p1') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.safety.p2') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.safety.p3') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">6. {{ $t('agreement.dispute.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.dispute.p1') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.dispute.p2') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">7. {{ $t('agreement.liability.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.liability.p1') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.liability.p2') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">8. {{ $t('agreement.responsibilities.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.responsibilities.p1') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.responsibilities.p2') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.responsibilities.p3') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">9. {{ $t('agreement.termination.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.termination.p1') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">10. {{ $t('agreement.data.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.data.p1') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.data.p2') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.data.p3') }}</p>
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.data.p4') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">11. {{ $t('agreement.modifications.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.modifications.p1') }}</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-4 text-ex-black1 dark:text-dark-ex-black1">12. {{ $t('agreement.governingLaw.title') }}</h2>
                    <div class="space-y-3">
                        <p class="text-ex-gray5 dark:text-dark-ex-gray5 leading-relaxed">{{ $t('agreement.governingLaw.p1') }}</p>
                    </div>
                </section>
            </div>
        </div>
    </PublicLayout>
</template> 