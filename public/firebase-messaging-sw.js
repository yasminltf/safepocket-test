// Firebase messaging service worker for push notifications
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

// Make the new service worker take control asap
self.addEventListener('install', (event) => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(self.clients.claim());
});

messaging.onBackgroundMessage((payload) => {
    try {
        // Read from data field (we send title/body in data to prevent auto-display)
        const data = payload.data || {};
        const notificationTitle = data.title || payload.notification?.title || 'SafePocket';
        const notificationBody = data.body || payload.notification?.body || 'You have a new notification';
        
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
            body: notificationBody,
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
