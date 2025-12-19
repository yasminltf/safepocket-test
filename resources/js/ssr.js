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

createServer(page =>
    createInertiaApp({
        page,
        render: (app) => {
            if (page.component.toLowerCase() === 'landing2') {
                return renderToString(app);
            }
            return null;
        },
        resolve: name => {
            // 2. Only provide the LandingPage to the resolver.
            const pages = {
                'landing2': LandingPage,
                'Landing2': LandingPage
            }
            
            // Fallback for other pages so the server doesn't crash
            return pages[name] || { render: () => h('div') }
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