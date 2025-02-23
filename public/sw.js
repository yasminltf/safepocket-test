// Cache version
const CACHE_VERSION = 'v1.1.15';
const CACHE_NAME = `safepocket-${CACHE_VERSION}`;

// Routes that should never be cached
const EXCLUDED_ROUTES = [
    '/login',
    '/logout',
    '/api',
    '/dashboard',
    '/'
];

// Assets to cache
const ASSETS_TO_CACHE = [
    '/offline',
    '/build/assets/app.css',
    '/build/assets/app.js',
    '/images/icons/icon-72x72.png',
    '/images/icons/icon-96x96.png',
    '/images/icons/icon-128x128.png',
    '/images/icons/icon-144x144.png',
    '/images/icons/icon-152x152.png',
    '/images/icons/icon-192x192.png',
    '/images/icons/icon-384x384.png',
    '/images/icons/icon-512x512.png'
];

// Add event listener for the 'install' event
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {
                // Try to cache each asset, but don't fail if some are missing
                return Promise.allSettled(
                    ASSETS_TO_CACHE.map(url =>
                        cache.add(url).catch(error => {
                            console.warn(`Failed to cache ${url}:`, error);
                            return Promise.resolve();
                        })
                    )
                );
            })
    );
    // Skip waiting to activate the new service worker immediately
    self.skipWaiting();
});

// Add event listener for the 'activate' event
self.addEventListener('activate', (event) => {
    event.waitUntil(
        Promise.all([
            // Clean up old caches
            caches.keys().then((cacheNames) => {
                return Promise.all(
                    cacheNames
                        .filter((cacheName) => {
                            return cacheName.startsWith('safepocket-') && cacheName !== CACHE_NAME;
                        })
                        .map((cacheName) => {
                            console.log('[ServiceWorker] Removing old cache:', cacheName);
                            return caches.delete(cacheName);
                        })
                );
            }),
            // Tell clients to update
            self.clients.claim(),
            // Notify all clients about the update
            self.clients.matchAll().then(clients => {
                clients.forEach(client => {
                    client.postMessage({
                        type: 'CACHE_UPDATED',
                        version: CACHE_VERSION
                    });
                });
            })
        ])
    );
});

// Add event listener for the 'fetch' event
self.addEventListener('fetch', (event) => {
    // Skip non-GET requests
    if (event.request.method !== 'GET') {
        return;
    }

    // Get the request URL
    const url = new URL(event.request.url);

    // Skip caching for excluded routes
    if (EXCLUDED_ROUTES.some(route => url.pathname.startsWith(route))) {
        return event.respondWith(
            fetch(event.request)
                .catch(() => {
                    // Only return offline page for HTML routes
                    if (event.request.mode === 'navigate') {
                        return caches.match('/offline');
                    }
                    throw new Error('Network error');
                })
        );
    }

    // For other routes, try cache first, then network
    event.respondWith(
        caches.match(event.request)
            .then((response) => {
                if (response) {
                    return response;
                }

                return fetch(event.request)
                    .then(response => {
                        // Only cache successful responses
                        if (!response || response.status !== 200) {
                            return response;
                        }

                        // Clone the response before caching
                        const responseToCache = response.clone();
                        caches.open(CACHE_NAME)
                            .then((cache) => {
                                cache.put(event.request, responseToCache);
                            })
                            .catch(error => {
                                console.warn('Failed to cache response:', error);
                            });

                        return response;
                    })
                    .catch(() => {
                        if (event.request.mode === 'navigate') {
                            return caches.match('/offline');
                        }
                        throw new Error('Network error');
                    });
            })
    );
});

// Listen for messages from the client
self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
});

// Handle update notifications
self.addEventListener('install', async (event) => {
    try {
        // Check if we have permission to show notifications
        const permission = await Notification.requestPermission();

        if (permission === 'granted') {
            // Show update notification
            await self.registration.showNotification('Update Available', {
                body: 'A new version of SafePocket is available',
                icon: '/images/icons/icon-192x192.png',
                badge: '/images/icons/icon-72x72.png',
                tag: 'update-notification'
            });
        }
    } catch (error) {
        console.warn('Failed to show notification:', error);
    }
});
