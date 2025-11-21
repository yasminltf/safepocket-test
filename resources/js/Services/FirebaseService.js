import { initializeApp } from 'firebase/app';
import { getMessaging, getToken, onMessage } from 'firebase/messaging';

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

// Domain-specific VAPID keys (if you have different keys for different domains)
const getVapidKey = () => {
    const hostname = window.location.hostname;
    
    // Production domain
    if (hostname === 'safepocket.eu' || hostname === 'www.safepocket.eu') {
        return 'BCA4Rfqp47X7nshbQYeJzcnohevA-TFArt0qRfSGp0j8FCU4cJ1xY6LDNgsTPzKAEFkb-TxD4yuNyx8kEqnOS60';
    }
    
    // Localhost and other domains
    return 'BCA4Rfqp47X7nshbQYeJzcnohevA-TFArt0qRfSGp0j8FCU4cJ1xY6LDNgsTPzKAEFkb-TxD4yuNyx8kEqnOS60';
};

// Initialize Firebase
const app = initializeApp(firebaseConfig);
const messaging = getMessaging(app);

const FirebaseService = {
    async requestPermission() {
        if (!('Notification' in window)) return false;
        try {
            const permission = await Notification.requestPermission();
            return permission === 'granted';
        } catch (e) {
            console.error('Notification permission error:', e);
            return false;
        }
    },
    async getFcmToken() {
        try {
            // Ensure the main service worker is registered
            const registration = await navigator.serviceWorker.ready;
            
            const token = await getToken(messaging, {
                vapidKey: getVapidKey(),
                serviceWorkerRegistration: registration
            });
            return token;
        } catch (e) {
            console.error('FCM token error:', e);
            return null;
        }
    },
    async registerToken(token, deviceInfo = null) {
        try {
            const response = await fetch('/api/user/fcm-token', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    token: token,
                    device_type: 'web',
                    device_info: deviceInfo || this.getDeviceInfo()
                })
            });
            
            const result = await response.json();
            return result.success;
        } catch (e) {
            console.error('Token registration error:', e);
            return false;
        }
    },
    async unregisterToken(token) {
        try {
            const response = await fetch('/api/user/fcm-token', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ token: token })
            });
            
            const result = await response.json();
            return result.success;
        } catch (e) {
            console.error('Token unregistration error:', e);
            return false;
        }
    },
    getDeviceInfo() {
        const userAgent = navigator.userAgent;
        let browser = 'Unknown';
        let os = 'Unknown';

        // Browser detection
        if (userAgent.includes('Chrome')) browser = 'Chrome';
        else if (userAgent.includes('Firefox')) browser = 'Firefox';
        else if (userAgent.includes('Safari')) browser = 'Safari';
        else if (userAgent.includes('Edge')) browser = 'Edge';

        // OS detection
        if (userAgent.includes('Windows')) os = 'Windows';
        else if (userAgent.includes('Mac')) os = 'macOS';
        else if (userAgent.includes('Linux')) os = 'Linux';
        else if (userAgent.includes('Android')) os = 'Android';
        else if (userAgent.includes('iOS')) os = 'iOS';

        return `${browser} on ${os}`;
    },
    onMessage(callback) {
        onMessage(messaging, callback);
    }
};

export default FirebaseService; 