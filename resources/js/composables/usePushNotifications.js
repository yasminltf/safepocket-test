import { ref, onMounted, onUnmounted } from 'vue';
import FirebaseService from '@/Services/FirebaseService';

export function usePushNotifications() {
    const isSupported = ref(false);
    const isPermissionGranted = ref(false);
    const fcmToken = ref(null);
    const isInitialized = ref(false);

    const initialize = async () => {
        try {
            // Check if notifications are supported
            if (!('Notification' in window) || !('serviceWorker' in navigator)) {
                console.log('Push notifications not supported');
                return false;
            }

            isSupported.value = true;

            // Note: Service worker is registered in registerServiceWorker.js
            // We don't need to register it again here, just ensure it's ready
            if ('serviceWorker' in navigator) {
                try {
                    const registration = await navigator.serviceWorker.ready;
                    console.log('Service Worker ready for push notifications');
                } catch (error) {
                    console.error('Service Worker not ready:', error);
                    return false;
                }
            }

            // Request permission
            const permission = await FirebaseService.requestPermission();
            isPermissionGranted.value = permission;

            if (permission) {
                // Get FCM token
                const token = await FirebaseService.getFcmToken();
                if (token) {
                    fcmToken.value = token;
                    
                    // Register token with backend
                    const registered = await FirebaseService.registerToken(token);
                    if (registered) {
                        console.log('FCM token registered successfully');
                    } else {
                        console.error('Failed to register FCM token');
                    }
                }
            }

            // Set up foreground message handler
            FirebaseService.onMessage(async (payload) => {
                console.log('Foreground message received:', payload);
                
                // When app is in foreground, we need to manually show the notification
                // because onBackgroundMessage only fires when app is in background
                try {
                    const data = payload.data || {};
                    const notificationTitle = data.title || payload.notification?.title || 'SafePocket';
                    const notificationBody = data.body || payload.notification?.body || 'You have a new notification';
                    const notificationTag = data.tag || 'safepocket-notification-' + Date.now();
                    
                    // Check if notifications are allowed
                    if (Notification.permission === 'granted') {
                        const registration = await navigator.serviceWorker.ready;
                        
                        await registration.showNotification(notificationTitle, {
                            body: notificationBody,
                            icon: '/images/icons/icon-192x192.png',
                            badge: '/images/icons/icon-72x72.png',
                            tag: notificationTag,
                            data: {
                                ...data,
                                tag: notificationTag,
                            },
                            requireInteraction: false,
                        });
                        
                        console.log('Foreground notification shown:', notificationTitle);
                    }
                } catch (error) {
                    console.error('Error showing foreground notification:', error);
                }
            });

            isInitialized.value = true;
            return true;
        } catch (error) {
            console.error('Push notification initialization failed:', error);
            return false;
        }
    };

    const requestPermission = async () => {
        if (!isSupported.value) return false;
        
        const permission = await FirebaseService.requestPermission();
        isPermissionGranted.value = permission;
        
        if (permission && !fcmToken.value) {
            const token = await FirebaseService.getFcmToken();
            if (token) {
                fcmToken.value = token;
                await FirebaseService.registerToken(token);
            }
        }
        
        return permission;
    };

    const unregister = async () => {
        if (fcmToken.value) {
            await FirebaseService.unregisterToken(fcmToken.value);
            fcmToken.value = null;
        }
    };

    // Auto-initialize on mount
    onMounted(() => {
        initialize();
    });

    // Cleanup on unmount
    onUnmounted(() => {
        // Note: We don't unregister on unmount as the user might want to keep receiving notifications
        // Only unregister when explicitly requested (e.g., logout)
    });

    return {
        isSupported,
        isPermissionGranted,
        fcmToken,
        isInitialized,
        initialize,
        requestPermission,
        unregister
    };
} 