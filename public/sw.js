// Cache version
const CACHE_VERSION = 'v1.2.2';
const CACHE_NAME = `safepocket-${CACHE_VERSION}`;

// Routes that should never be cached
const EXCLUDED_ROUTES = [
    '/login',
    '/logout',
    '/api',
    '/dashboard',
    '/'
];

// Static assets to cache (excluding Vite build assets which have dynamic names)
const ASSETS_TO_CACHE = [
    '/offline',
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

    // Special handling for Vite build assets - always fetch fresh but cache for offline
    if (url.pathname.startsWith('/build/')) {
        return event.respondWith(
            fetch(event.request)
                .then(response => {
                    if (response && response.status === 200) {
                        // Cache the response for offline use
                        const responseToCache = response.clone();
                        caches.open(CACHE_NAME)
                            .then((cache) => {
                                cache.put(event.request, responseToCache);
                            })
                            .catch(error => {
                                console.warn('Failed to cache build asset:', error);
                            });
                    }
                    return response;
                })
                .catch(() => {
                    // Fallback to cache if network fails
                    return caches.match(event.request);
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
self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    
    if (event.action === 'update') {
        // Handle update action
        event.waitUntil(
            clients.matchAll().then(clients => {
                clients.forEach(client => {
                    client.postMessage({
                        type: 'UPDATE_REQUESTED'
                    });
                });
            })
        );
    }
});
