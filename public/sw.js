// Firebase messaging service worker for push notifications
importScripts('https://www.gstatic.com/firebasejs/9.0.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.0.0/firebase-messaging-compat.js');

// Firebase configuration
const firebaseConfig = {
    apiKey: "AIzaSyCQFU7j9DJSr_enQJD-Itu9Snr1LbS4-JE",
    authDomain: "safepocket-95a03.firebaseapp.com",
    projectId: "safepocket-95a03",
    storageBucket: "safepocket-95a03.firebasestorage.app",
    messagingSenderId: "229991452742",
    appId: "1:229991452742:web:22d0c09e8a3abdd4ffba47",
    measurementId: "G-537RBQDQBT"
};

// Initialize Firebase
firebase.initializeApp(firebaseConfig);

// Initialize Firebase Cloud Messaging
const messaging = firebase.messaging();

// Cache version
const CACHE_VERSION = 'v2.4';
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

// Firebase Cloud Messaging - Handle background messages
messaging.onBackgroundMessage((payload) => {
    try {
        const notificationTitle = payload.notification?.title || 'SafePocket';
        const data = payload.data || {};
        let actions = [];

        if (data.actions) {
            try {
                actions = JSON.parse(data.actions);
            } catch (e) {
                actions = [];
            }
        }

        // Use unique tag from data, or generate one to prevent duplicates
        const notificationTag = data.tag || 'safepocket-notification-' + Date.now();
        
        const notificationOptions = {
            body: payload.notification?.body || 'You have a new notification',
            icon: '/images/icons/icon-192x192.png',
            badge: '/images/icons/icon-72x72.png',
            tag: notificationTag, // Unique tag prevents duplicate notifications
            data: {
                ...data,
                tag: notificationTag, // Ensure tag is in data too
            },
            actions,
            requireInteraction: !!(data.requireInteraction),
            silent: false
        };

        // Show notification
        return self.registration.showNotification(notificationTitle, notificationOptions);
    } catch (err) {
        console.error('Error showing background notification', err);
    }
});

// Handle notification click - merged handler for both update and push notifications
self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const data = event.notification.data || {};

    // Handle update action (from app update notifications)
    if (event.action === 'update') {
        event.waitUntil(
            clients.matchAll().then(clients => {
                clients.forEach(client => {
                    client.postMessage({
                        type: 'UPDATE_REQUESTED'
                    });
                });
            })
        );
        return;
    }

    // Handle push notification clicks
    event.waitUntil((async () => {
        // If there is an action (button) pressed
        if (event.action) {
            if (event.action === 'view') {
                const url = data.link || '/';
                const finalUrl = url.startsWith('http://') || url.startsWith('https://')
                    ? url
                    : new URL(url, self.location.origin).href;
                return clients.openWindow(finalUrl);
            } else if (event.action === 'dismiss') {
                return;
            }
        }

        // Default behaviour: focus/open app root or provided URL
        const url = data.link || '/';
        const finalUrl = url.startsWith('http://') || url.startsWith('https://')
            ? url
            : new URL(url, self.location.origin).href;

        const allClients = await clients.matchAll({type: 'window', includeUncontrolled: true});
        for (const client of allClients) {
            // try to focus an already-open tab
            if (client.url.includes(self.location.origin)) {
                client.focus();
                return client.navigate(finalUrl);
            }
        }
        return clients.openWindow(finalUrl);
    })());
});

// Handle notification close
self.addEventListener('notificationclose', (event) => {
    const data = event.notification.data || {};
    // optional: inform server that notification was closed
    if (data.notificationId) {
        // If you included a CSRF token in the push payload, use it; otherwise create an unauthenticated endpoint
        fetch('/api/notifications/' + data.notificationId + '/close', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': data.csrfToken || ''
            },
            body: JSON.stringify({closedAt: Date.now()}),
            credentials: 'include'
        }).catch(err => console.error('Failed to notify server about close', err));
    }
});
