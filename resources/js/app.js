import './bootstrap';
import '../css/app.css';
import '../../public/fonts/style.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h, watch } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import { Ziggy } from './ziggy';
import i18n from './i18n';
// import './registerServiceWorker';
import ToastContainer from '@/Components/ToastContainer.vue';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });
        
        // Set initial locale from page props
        if (props.initialPage.props.locale) {
            i18n.global.locale.value = props.initialPage.props.locale;
        }
        
        // Watch for locale changes in page props
        watch(
            () => props.initialPage.props.locale,
            (newLocale) => {
                if (newLocale) {
                    i18n.global.locale.value = newLocale;
                }
            }
        );
        
        // Register global components
        app.component('ToastContainer', ToastContainer);
        
        return app
            .use(plugin)
            .use(ZiggyVue)
            .use(i18n)
            .use(Ziggy)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
