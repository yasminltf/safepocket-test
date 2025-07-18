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

// Handle background messages
messaging.onBackgroundMessage((payload) => {
    console.log('Received background message:', payload);

    const notificationTitle = payload.notification?.title || 'SafePocket';
    const notificationOptions = {
        body: payload.notification?.body || 'You have a new notification',
        icon: '/images/icons/icon-192x192.png',
        badge: '/images/icons/icon-72x72.png',
        tag: 'safepocket-notification',
        data: payload.data || {},
        actions: payload.data?.actions ? JSON.parse(payload.data.actions) : [],
        requireInteraction: true,
        silent: false
    };

    // Show notification
    return self.registration.showNotification(notificationTitle, notificationOptions);
});

// Handle notification click
self.addEventListener('notificationclick', (event) => {
    console.log('Notification clicked:', event);

    event.notification.close();

    // Handle notification actions
    if (event.action) {
        const data = event.notification.data;
        const action = event.action;
        
        // Handle different actions
        if (action === 'view') {
            const url = data.url || '/notifications';
            event.waitUntil(
                clients.openWindow(url)
            );
        } else if (action === 'dismiss') {
            // Just close the notification
            return;
        }
    } else {
        // Default click behavior - open the app
        event.waitUntil(
            clients.openWindow('/')
        );
    }
});

// Handle notification close
self.addEventListener('notificationclose', (event) => {
    console.log('Notification closed:', event);
    
    // You can send analytics or update server here
    const data = event.notification.data;
    if (data.notificationId) {
        // Mark notification as clicked/closed on server
        fetch('/api/notifications/' + data.notificationId + '/click', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': data.csrfToken || ''
            }
        }).catch(console.error);
    }
}); 