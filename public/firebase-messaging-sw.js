// Firebase messaging service worker for push notifications
// Version: 2.1.0 - Added foreground notification support (2025-11-21)
const SW_VERSION = '2.1.0';
const SW_BUILD_TIME = '2025-11-21T17:45:00Z';

console.log(`[FCM SW] Service worker version ${SW_VERSION} loaded at ${SW_BUILD_TIME}`);

importScripts('https://www.gstatic.com/firebasejs/9.0.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.0.0/firebase-messaging-compat.js');

// Firebase configuration for multiple domains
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

// Make the new service worker take control immediately
self.addEventListener('install', (event) => {
    console.log(`[FCM SW] Installing version ${SW_VERSION}`);
    // Skip waiting to activate immediately
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    console.log(`[FCM SW] Activating version ${SW_VERSION}`);
    event.waitUntil(
        Promise.all([
            // Take control of all clients immediately
            self.clients.claim(),
            // Clean up old caches if needed
            caches.keys().then(cacheNames => {
                return Promise.all(
                    cacheNames.map(cacheName => {
                        // Keep only current cache, delete old ones if needed
                        if (cacheName.startsWith('fcm-') && !cacheName.includes(SW_VERSION)) {
                            console.log(`[FCM SW] Deleting old cache: ${cacheName}`);
                            return caches.delete(cacheName);
                        }
                    })
                );
            })
        ]).then(() => {
            console.log(`[FCM SW] Version ${SW_VERSION} activated successfully`);
            // Notify all clients that the service worker has updated
            return self.clients.matchAll().then(clients => {
                clients.forEach(client => {
                    client.postMessage({
                        type: 'SW_UPDATED',
                        version: SW_VERSION,
                        buildTime: SW_BUILD_TIME
                    });
                });
            });
        })
    );
});

messaging.onBackgroundMessage((payload) => {
    console.log('[FCM SW] onBackgroundMessage received', payload);
    try {
        // Read from data field first, fallback to notification field
        const data = payload.data || {};
        const notificationTitle = data.title || payload.notification?.title || 'SafePocket';
        const notificationBody = data.body || payload.notification?.body || 'You have a new notification';
        
        console.log('[FCM SW] Notification data:', {
            title: notificationTitle,
            body: notificationBody,
            hasDataTitle: !!data.title,
            hasDataBody: !!data.body,
            hasNotificationTitle: !!payload.notification?.title,
            hasNotificationBody: !!payload.notification?.body,
            tag: data.tag,
        });
        
        let actions = [];

        if (data.actions) {
            try {
                actions = JSON.parse(data.actions);
            } catch (e) {
                actions = [];
            }
        }

        // Use unique tag from data to prevent duplicates
        // If Firebase auto-shows the notification, this tag will replace it
        const notificationTag = data.tag || 'safepocket-notification-' + Date.now();
        
        const notificationOptions = {
            body: notificationBody,
            icon: '/images/icons/icon-192x192.png',
            badge: '/images/icons/icon-72x72.png',
            tag: notificationTag, // Same tag as webpush.notification.tag - prevents duplicates
            data: {
                ...data,
                tag: notificationTag,
            },
            actions,
            requireInteraction: !!(data.requireInteraction),
            silent: false
        };

        // Show notification (this will replace any auto-shown notification with the same tag)
        console.log('[FCM SW] Showing notification with tag:', notificationTag);
        return self.registration.showNotification(notificationTitle, notificationOptions)
            .then(() => {
                console.log('[FCM SW] Notification shown successfully with tag:', notificationTag);
            })
            .catch((err) => {
                console.error('[FCM SW] Error showing notification:', err);
            });
    } catch (err) {
        console.error('[FCM SW] Error in onBackgroundMessage:', err);
    }
});

// Handle notification click
self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const data = event.notification.data || {};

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

// Listen for messages from the main app (for debugging/version checks)
self.addEventListener('message', (event) => {
    console.log('[FCM SW] Message received:', event.data);
    
    if (event.data && event.data.type === 'GET_VERSION') {
        event.ports[0].postMessage({
            version: SW_VERSION,
            buildTime: SW_BUILD_TIME
        });
    }
    
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
});
