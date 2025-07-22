<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import { ref } from 'vue';

const isCollapsed = ref(false);
const toggleMenu = () => {
    isCollapsed.value = !isCollapsed.value;
};

const openEmail = (email) => {
    window.location.href = `mailto:${email}`;
};
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="$t('agreement.title')"
            :is-menu-collapsed="isCollapsed"
            :unread-count="$page.props.unreadNotificationsCount || 0"
            @toggle-menu="toggleMenu"
        />

        <div class="p-6 pt-28 text-ex-black1 dark:text-dark-ex-black1">
            <div class="max-w-4xl mx-auto space-y-6">
                <section>
                    <h2 class="text-2xl font-bold mb-2">1. {{ $t('agreement.about.title') }}</h2>
                    <p>{{ $t('agreement.about.p1') }}</p>
                    <p>{{ $t('agreement.about.p2') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">2. {{ $t('agreement.account.title') }}</h2>
                    <p>{{ $t('agreement.account.p1') }}</p>
                    <p>{{ $t('agreement.account.p2') }}</p>
                    <p>{{ $t('agreement.account.p3') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">3. {{ $t('agreement.transaction.title') }}</h2>
                    <p>{{ $t('agreement.transaction.p1') }}</p>
                    <p>{{ $t('agreement.transaction.p2') }}</p>
                    <p>{{ $t('agreement.transaction.p3') }}</p>
                    <p>{{ $t('agreement.transaction.p4') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">4. {{ $t('agreement.fees.title') }}</h2>
                    <p>{{ $t('agreement.fees.p1') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">5. {{ $t('agreement.safety.title') }}</h2>
                    <p>{{ $t('agreement.safety.p1') }}</p>
                    <p>{{ $t('agreement.safety.p2') }}</p>
                    <p>{{ $t('agreement.safety.p3') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">6. {{ $t('agreement.dispute.title') }}</h2>
                    <p>{{ $t('agreement.dispute.p1') }}</p>
                    <p>{{ $t('agreement.dispute.p2') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">7. {{ $t('agreement.liability.title') }}</h2>
                    <p>{{ $t('agreement.liability.p1') }}</p>
                    <p>{{ $t('agreement.liability.p2') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">8. {{ $t('agreement.responsibilities.title') }}</h2>
                    <p>{{ $t('agreement.responsibilities.p1') }}</p>
                    <p>{{ $t('agreement.responsibilities.p2') }}</p>
                    <p>{{ $t('agreement.responsibilities.p3') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">9. {{ $t('agreement.termination.title') }}</h2>
                    <p>{{ $t('agreement.termination.p1') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">10. {{ $t('agreement.data.title') }}</h2>
                    <p>{{ $t('agreement.data.p1') }}</p>
                    <p>{{ $t('agreement.data.p2') }}</p>
                    <p>{{ $t('agreement.data.p3') }}</p>
                    <p>{{ $t('agreement.data.p4') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">11. {{ $t('agreement.modifications.title') }}</h2>
                    <p>{{ $t('agreement.modifications.p1') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">12. {{ $t('agreement.governingLaw.title') }}</h2>
                    <p>{{ $t('agreement.governingLaw.p1') }}</p>
                </section>

                <section>
                    <p><strong>{{ $t('agreement.contact.title') }}</strong> <a @click="openEmail('support@safepocket.eu')" class="text-ex-blue hover:underline cursor-pointer">support@safepocket.eu</a></p>
                </section>
            </div>
        </div>
    </AppLayout>
</template> 