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
            :title="$t('privacy.title')"
            :is-menu-collapsed="isCollapsed"
            :unread-count="$page.props.unreadNotificationsCount || 0"
            @toggle-menu="toggleMenu"
        />

        <div class="p-6 pt-28 text-ex-black1 dark:text-dark-ex-black1">
            <div class="max-w-4xl mx-auto space-y-6">
                <section>
                    <h2 class="text-2xl font-bold mb-2">1. {{ $t('privacy.introduction.title') }}</h2>
                    <p>{{ $t('privacy.introduction.content') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">2. {{ $t('privacy.dataController.title') }}</h2>
                    <p>{{ $t('privacy.dataController.content') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">3. {{ $t('privacy.dataCollected.title') }}</h2>
                    <ul class="list-disc list-inside space-y-2">
                        <li>{{ $t('privacy.dataCollected.item1') }}</li>
                        <li>{{ $t('privacy.dataCollected.item2') }}</li>
                        <li>{{ $t('privacy.dataCollected.item3') }}</li>
                        <li>{{ $t('privacy.dataCollected.item4') }}</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">4. {{ $t('privacy.purpose.title') }}</h2>
                    <ul class="list-disc list-inside space-y-2">
                        <li>{{ $t('privacy.purpose.item1') }}</li>
                        <li>{{ $t('privacy.purpose.item2') }}</li>
                        <li>{{ $t('privacy.purpose.item3') }}</li>
                        <li>{{ $t('privacy.purpose.item4') }}</li>
                        <li>{{ $t('privacy.purpose.item5') }}</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">5. {{ $t('privacy.legalBasis.title') }}</h2>
                    <ul class="list-disc list-inside space-y-2">
                        <li>{{ $t('privacy.legalBasis.item1') }}</li>
                        <li>{{ $t('privacy.legalBasis.item2') }}</li>
                        <li>{{ $t('privacy.legalBasis.item3') }}</li>
                        <li>{{ $t('privacy.legalBasis.item4') }}</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">6. {{ $t('privacy.dataSharing.title') }}</h2>
                    <p>{{ $t('privacy.dataSharing.content') }}</p>
                    <ul class="list-disc list-inside space-y-2 mt-2">
                        <li>{{ $t('privacy.dataSharing.item1') }}</li>
                        <li>{{ $t('privacy.dataSharing.item2') }}</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">7. {{ $t('privacy.dataRetention.title') }}</h2>
                    <p>{{ $t('privacy.dataRetention.content') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">8. {{ $t('privacy.yourRights.title') }}</h2>
                    <p>{{ $t('privacy.yourRights.intro') }}</p>
                    <ul class="list-disc list-inside space-y-2 mt-2">
                        <li>{{ $t('privacy.yourRights.item1') }}</li>
                        <li>{{ $t('privacy.yourRights.item2') }}</li>
                        <li>{{ $t('privacy.yourRights.item3') }}</li>
                        <li>{{ $t('privacy.yourRights.item4') }}</li>
                        <li>{{ $t('privacy.yourRights.item5') }}</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">9. {{ $t('privacy.security.title') }}</h2>
                    <p>{{ $t('privacy.security.content') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">10. {{ $t('privacy.internationalTransfers.title') }}</h2>
                    <p>{{ $t('privacy.internationalTransfers.content') }}</p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-2">11. {{ $t('privacy.contact.title') }}</h2>
                    <p>{{ $t('privacy.contact.intro') }}</p>
                    <p class="mt-2">
                        Email: <a @click="openEmail('info@safepocket.eu')" class="text-ex-blue hover:underline cursor-pointer">info@safepocket.eu</a><br>
                        Address: Tedre tn 27-35, 11311 Tallinn, Estonia<br>
                        DigiXpress OÜ
                    </p>
                </section>
            </div>
        </div>
    </AppLayout>
</template> 