import { createInertiaApp } from '@inertiajs/vue3'
import createServer from '@inertiajs/vue3/server'
import { renderToString } from '@vue/server-renderer'
import { createSSRApp, h } from 'vue'
import { ZiggyVue } from '../../vendor/tightenco/ziggy'
import { Ziggy } from './ziggy'

// 1. Explicitly import the page. 
// Vite will automatically "crawl" this file and bundle 
// every sub-component used inside it.
import LandingPage from './Pages/Landing2.vue'

// Pages that should be SSR-rendered (for SEO)
const SSR_ENABLED_PAGES = ['landing2']

createServer(page =>
    createInertiaApp({
        page,
        render: async (app) => {
            // Always render the app - for non-SSR pages, it will just render an empty div
            return await renderToString(app);
        },
        resolve: name => {
            const nameLower = name.toLowerCase()
            
            // Only provide full components for SSR-enabled pages
            if (SSR_ENABLED_PAGES.includes(nameLower)) {
                const pages = {
                    'landing2': LandingPage,
                }
                return pages[nameLower]
            }
            
            // For all other pages, return an empty component
            // This allows SSR to complete without errors, and client-side will hydrate properly
            return {
                name: 'SSRPlaceholder',
                render() {
                    return h('div')
                }
            }
        },
        setup({ App, props, plugin }) {
            // Merge server-provided Ziggy routes with static routes
            const serverZiggy = page.props.ziggy || {}
            const ziggyConfig = {
                ...Ziggy,
                ...serverZiggy,
                routes: {
                    ...Ziggy.routes,
                    ...(serverZiggy.routes || {})
                }
            }
            
            return createSSRApp({
                render: () => h(App, props),
            })
            .use(plugin)
            .use(ZiggyVue, ziggyConfig)
        },
    }),
)