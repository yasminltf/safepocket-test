import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import path from 'path';

export default defineConfig(({ command }) => ({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            ssr: 'resources/js/ssr.js',
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/js'
        },
    },
    build: {
        // Split CSS per component
        cssCodeSplit: true,
        
        // Inline small assets (<4KB) to reduce HTTP requests
        assetsInlineLimit: 4096,
        
        // Better minification for production
        minify: 'terser',
        terserOptions: {
            compress: {
                drop_console: true,  // Remove console.log
                drop_debugger: true, // Remove debugger statements
                pure_funcs: ['console.log', 'console.info', 'console.debug'], // Remove specific console methods
            },
            format: {
                comments: false, // Remove comments
            },
        },
        
        // Warn about large chunks
        chunkSizeWarningLimit: 500, // KB
        
        rollupOptions: {
            output: {
                // Better asset organization
                assetFileNames: (assetInfo) => {
                    let extType = assetInfo.name.split('.')[1];
                    if (/png|jpe?g|svg|gif|tiff|bmp|ico/i.test(extType)) {
                        extType = 'img';
                    } else if (/woff|woff2|eot|ttf|otf/i.test(extType)) {
                        extType = 'fonts';
                    } else if (/css/i.test(extType)) {
                        extType = 'css';
                    }
                    return `assets/${extType}/[name]-[hash][extname]`;
                },
                
                // Code splitting strategy (safer approach)
                manualChunks(id) {
                    // Split Vue core separately
                    if (id.includes('node_modules/vue') || id.includes('node_modules/@vue')) {
                        return 'vue-core';
                    }
                    // Split Inertia separately
                    if (id.includes('node_modules/@inertiajs')) {
                        return 'inertia';
                    }
                    // Heavy animation libraries
                    if (id.includes('node_modules/gsap')) {
                        return 'gsap';
                    }
                    if (id.includes('node_modules/lottie-web')) {
                        return 'lottie';
                    }
                    // Firebase (large)
                    if (id.includes('node_modules/firebase')) {
                        return 'firebase';
                    }
                    // Everything else from node_modules
                    if (id.includes('node_modules')) {
                        return 'vendor';
                    }
                },
                
                // Better chunk naming
                chunkFileNames: (chunkInfo) => {
                    // Don't hash SSR entry file
                    if (chunkInfo.name === 'ssr') {
                        return '[name].js';
                    }
                    return 'assets/js/[name]-[hash].js';
                },
                entryFileNames: (chunkInfo) => {
                    // Don't hash SSR entry file
                    if (chunkInfo.name === 'ssr') {
                        return '[name].js';
                    }
                    return 'assets/js/[name]-[hash].js';
                },
            },
        },
    },
    

    
    // CSS optimization
    css: {
        devSourcemap: command === 'serve',
    },
    
    server: command === 'serve' ? {
        host: '0.0.0.0',
        hmr: { host: 'localhost' },
        // Only use HTTPS in production
        https: process.env.NODE_ENV === 'production',
    } : {},
}));
