const CACHE_NAME = 'safepocket-cache-v1';
const PUBLIC_URLS = [
    '/',
    '/offline',
    '/images/logo.svg',
    '/build/assets/css/app.css',
    '/build/assets/js/app.js'
];

const APP_URLS = [
    '/login',
    '/dashboard',
    '/wallet',
    '/profile',
    '/transaction',
    '/chat'
];

// Install event
self.addEventListener('install', event => {
    console.log('[ServiceWorker] Install');
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                console.log('[ServiceWorker] Caching app shell');
                return cache.addAll(PUBLIC_URLS);
            })
            .catch(error => {
                console.error('[ServiceWorker] Install failed:', error);
            })
    );
    // Force the waiting service worker to become the active service worker
    self.skipWaiting();
});

// Fetch event
self.addEventListener('fetch', event => {
    const url = new URL(event.request.url);
    const isAppRoute = APP_URLS.some(route => url.pathname.startsWith(route));

    if (isAppRoute) {
        // For app routes, use network first, then cache
        event.respondWith(
            fetch(event.request)
                .then(response => {
                    const responseClone = response.clone();
                    caches.open(CACHE_NAME)
                        .then(cache => {
                            cache.put(event.request, responseClone);
                        });
                    return response;
                })
                .catch(() => {
                    return caches.match(event.request)
                        .then(response => {
                            if (response) {
                                return response;
                            }
                            return caches.match('/offline');
                        });
                })
        );
    } else {
        // For public routes, use cache first, then network
        event.respondWith(
            caches.match(event.request)
                .then(response => {
                    if (response) {
                        return response;
                    }
                    return fetch(event.request)
                        .then(response => {
                            if (!response || response.status !== 200 || response.type !== 'basic') {
                                return response;
                            }
                            const responseClone = response.clone();
                            caches.open(CACHE_NAME)
                                .then(cache => {
                                    cache.put(event.request, responseClone);
                                });
                            return response;
                        });
                })
                .catch(() => {
                    if (event.request.mode === 'navigate') {
                        return caches.match('/offline');
                    }
                })
        );
    }
});

// Activate event
self.addEventListener('activate', event => {
    console.log('[ServiceWorker] Activate');
    const cacheWhitelist = [CACHE_NAME];

    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cacheName => {
                    if (cacheWhitelist.indexOf(cacheName) === -1) {
                        console.log('[ServiceWorker] Deleting old cache:', cacheName);
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
    // Ensure the service worker takes control immediately
    self.clients.claim();
}); 