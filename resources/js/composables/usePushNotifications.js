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

            // Register service worker if not already registered
            if ('serviceWorker' in navigator) {
                try {
                    await navigator.serviceWorker.register('/firebase-messaging-sw.js');
                    console.log('Service Worker registered successfully');
                } catch (error) {
                    console.error('Service Worker registration failed:', error);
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
            FirebaseService.onMessage((payload) => {
                console.log('Foreground message received:', payload);
                
                // Show in-app notification or toast
                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification(payload.notification?.title || 'SafePocket', {
                        body: payload.notification?.body,
                        icon: '/images/icons/icon-192x192.png',
                        badge: '/images/icons/icon-72x72.png',
                        tag: 'safepocket-foreground',
                        data: payload.data,
                        requireInteraction: false,
                        silent: false
                    });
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