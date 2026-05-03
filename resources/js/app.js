import './bootstrap';
import '../css/app.css';
import '../../public/fonts/style.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import {createApp, h, Suspense, watch} from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import { Ziggy } from './ziggy';
import lottie from 'lottie-web';
import { PerfectScrollbarPlugin } from 'vue3-perfect-scrollbar';
import 'vue3-perfect-scrollbar/style.css';
// Import dynamic translation system instead of static i18n
import i18n from './i18n-dynamic.js';
import ToastContainer from '@/Components/ToastContainer.vue';

const appName = import.meta.env.VITE_APP_NAME || 'SafePocket';

// load splash screen before app mounted
(function startLottieSplash() {

    const urlParams = new URLSearchParams(window.location.search);
    const isPwaLaunchFromQuery = urlParams.get('is_pwa') === '1';

    const isPwaLaunchFromStorage = localStorage.getItem('is_pwa_local') === '1';

    // save is_pwa flag in local storage for handle Splash Screen
    if (isPwaLaunchFromQuery) {
        localStorage.setItem('is_pwa_local', '1');
    }

    const isRootRoute = window.location.pathname === '/';

    if (isPwaLaunchFromQuery || isPwaLaunchFromStorage) {

        // Prevent splash from appearing on the home page
        if (!isRootRoute) {
            const splashScreen = document.getElementById('splash-screen-container');
            const lottieContainer = document.getElementById('lottie-splash');

            if (splashScreen && lottieContainer) {
                splashScreen.style.display = 'flex';

                lottie.loadAnimation({
                    container: lottieContainer,
                    renderer: 'svg',
                    loop: true,
                    autoplay: true,
                    path: '/lottie-files/Social-handle.json'
                });
            }
        }
    }
})();

// Wait for translations to load before starting the app
const initializeApp = async () => {
    // Wait for i18n to be ready (translations loaded)
    await new Promise((resolve) => {
        const checkReady = () => {
            const currentLocale = i18n.global.locale.value;
            const messages = i18n.global.getLocaleMessage(currentLocale);
            if (Object.keys(messages).length > 0) {
                resolve();
            } else {
                setTimeout(checkReady, 50);
            }
        };
        checkReady();
    });

    createInertiaApp({
        title: (title) => `${appName}`,
        resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue', { eager: false })),
        setup({ el, App, props, plugin })
        {
            const app = createApp({
                render: () =>
                    // 2. Wrap the entire Inertia App in Suspense
                    h(Suspense, null, {
                        // The default slot is your actual page component
                        default: () => h(App, props),

                        // The fallback is what shows during the async wait
                        fallback: () => h('div'),
                    }),
            });

            // Set initial locale from page props
            // const savedLang = localStorage.getItem('language');
            // // first check local storage for initial locale
            // if (savedLang) {
            //
            //     i18n.global.locale.value = savedLang;
            // } else if (props.initialPage.props.locale) {
            //
            //     i18n.global.locale.value = props.initialPage.props.locale;
            //     localStorage.setItem('language', props.initialPage.props.locale);
            // }

            // Check localStorage first, then fall back to server locale

            const initialProps = props.initialPage.props;
            const savedLang = localStorage.getItem('language');
            const suggestedLang = initialProps.suggestedLanguage;

            // Priority 1: Use language saved by the user
            if (savedLang) {

                i18n.global.locale.value = savedLang;
            } else if (suggestedLang) {
                // Priority 2: Use the language suggested by the server (IP-based)
                i18n.global.locale.value = suggestedLang;
                localStorage.setItem('language', suggestedLang);
            } else if (initialProps.locale) {
                // Fallback: Use the default application locale
                i18n.global.locale.value = initialProps.locale;
                localStorage.setItem('language', initialProps.locale);
            }

            // Watch for locale changes in page props
            watch(
                () => props.initialPage.props.locale,
                (newLocale) => {
                    if (newLocale && !localStorage.getItem('language')) {
                        i18n.global.locale.value = newLocale;
                        localStorage.setItem('language', newLocale);
                    }
                }
            );

            // Register global components
            app.component('ToastContainer', ToastContainer);

            const mountedApp = app
                .use(plugin)
                .use(i18n) // Use dynamic i18n
                .use(ZiggyVue, Ziggy)
                .use(PerfectScrollbarPlugin)
                .mount(el);

            // remove splash screen after app mounted
            const splashScreen = document.getElementById('splash-screen-container');
            if (splashScreen) {
                const LOTTIE_ANIMATION_DURATION = 2500;
                //Load lottie animation
                setTimeout(() => {
                    splashScreen.classList.add('splash-screen-hidden');

                    setTimeout(() => {
                        splashScreen.remove();
                    }, 500); // fade out
                }, LOTTIE_ANIMATION_DURATION);
            }

            return mountedApp;
        },
        progress: {
            color: '#4B5563',
        },
    });
};

// Start the app initialization
initializeApp();
