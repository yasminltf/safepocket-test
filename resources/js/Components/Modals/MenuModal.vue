<script setup>
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import BaseModal from '@/Components/Modals/BaseModal.vue';
import Icon from '@/Components/Icon.vue';
import SignOutConfirmModal from '@/Components/Modals/SignOutConfirmModal.vue';
import { useCsrfToken } from '@/composables/useCsrfToken';

defineProps({
    show: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:show']);

const showSignOutConfirm = ref(false);
const { getValidCsrfToken } = useCsrfToken();

const menuItems = [
    {
        id: 'setting',
        name: 'menu.settings',
        icon: 'setting-2',
        route: 'profile.settings'
    },
];

const staticPages = [];

const currentLanguage = ref(localStorage.getItem('language') || 'en');

onMounted(async () => {

    const csrfToken = await getValidCsrfToken();
    if (!csrfToken) {
      console.error('CSRF token not found');
      return;
    }

    const formData = new FormData();
    formData.append('_token', csrfToken);

    const response = await fetch(route('pages.index', {show: 'app'}), {
        method: 'GET',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json',
        },
    });

    if (response.ok)
    {
        const data = await response.json();

        if (data.length > 0)
        {
            data.forEach((page) => {
                const item = {
                    id: page.slug,
                    label: page.label,
                    icon: 'notepad',
                    route: 'page',
                    slug: page.slug,
                };

              staticPages.push(item);
            });
        }
    }
});

const handleItemClick = (routeName, slug) => {
    emit('update:show', false);

    if (slug)
      router.visit(route(routeName, {slug: slug}));

    else
      router.visit(route(routeName));
};

const handleSignOut = async (remember) => {
    try {
        // Get valid CSRF token
        const csrfToken = await getValidCsrfToken();
        if (!csrfToken) {
            console.error('CSRF token not found');
            return;
        }

        // Prepare form data
        const formData = new FormData();
        formData.append('_token', csrfToken);

        // Make AJAX request
        const response = await fetch(route('logout'), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData
        });

        if (response.ok) {
            // Success - redirect to login
            const data = await response.json();
            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                window.location.href = route('login');
            }
        } else {
            console.error('Logout failed:', response.status);
            // Fallback to direct redirect
            window.location.href = route('login');
        }
    } catch (error) {
        console.error('Logout error:', error);
        // Fallback to direct redirect
        window.location.href = route('login');
    }
};


const version = new Date().getFullYear();
</script>

<template>
    <BaseModal :title="$t('menu.title')" :show="show" @update:show="emit('update:show', $event)">
        <div class="bg-white dark:bg-dark-ex-white rounded-t-3xl p-6 space-y-6">
            <!-- Menu Items -->
            <div class="space-y-3">
                <button v-for="item in menuItems" :key="item.id"
                    @click="handleItemClick(item.route, item?.slug)"
                    class="w-full flex justify-between font-semibold border-b border-ex-gray2 dark:border-dark-ex-gray2 items-center gap-4 px-4 py-3 hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1 text-ex-black1 dark:text-dark-ex-black3">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5 flex items-center gap-4">
                        <Icon :name="item.icon" size="2xl" />
                        <span class="ml-2">{{ $t(item.name) }}</span>
                    </div>
                    <Icon name="arrow-right-1" size="2xl" />
                </button>

                <button v-for="item in staticPages" :key="item.id"
                    @click="handleItemClick(item.route, item?.slug)"
                    class="w-full flex justify-between font-semibold border-b border-ex-gray2 dark:border-dark-ex-gray2 items-center gap-4 px-4 py-3 hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1 text-ex-black1 dark:text-dark-ex-black3">
                    <div class="text-ex-gray5 dark:text-dark-ex-gray5 flex items-center gap-4">
                        <Icon :name="item.icon" size="2xl" />
                        <span class="ml-2">{{ item.label[currentLanguage] }}</span>
                    </div>
                    <Icon name="arrow-right-1" size="2xl" />
                </button>

                <!-- Sign Out Button -->
                <button @click="showSignOutConfirm = true"
                    class="w-full border-b border-ex-gray2 dark:border-dark-ex-gray2 flex items-center gap-4 px-4 py-3 hover:bg-ex-gray1 dark:hover:bg-dark-ex-gray1 text-ex-error font-semibold">
                    <Icon name="Logout-3" size="2xl" />
                    <span>{{ $t('menu.signOut') }}</span>
                </button>
            </div>

            <!-- Version -->
            <div class="text-center text-ex-gray5 dark:text-dark-ex-gray0">
                {{ version }}
            </div>
        </div>
    </BaseModal>

    <!-- Sign Out Confirmation Modal -->
    <SignOutConfirmModal v-model:show="showSignOutConfirm" @confirm="handleSignOut" />
</template>
