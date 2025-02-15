/* eslint-disable no-console */

// Check if service workers are supported
if ('serviceWorker' in navigator) {
    // Wait for the page to load
    window.addEventListener('load', async () => {
        try {
            // Request notification permission early
            if ('Notification' in window) {
                await Notification.requestPermission();
            }

            // Unregister any existing service workers first
            const registrations = await navigator.serviceWorker.getRegistrations();
            for (let registration of registrations) {
                await registration.unregister();
            }

            // Register the new service worker
            const registration = await navigator.serviceWorker.register('/sw.js', {
                scope: '/'
            });

            console.log('ServiceWorker registration successful with scope:', registration.scope);

            // Function to show update notification
            const showUpdateNotification = () => {
                const event = new CustomEvent('swUpdated', { detail: { ready: true } });
                window.dispatchEvent(event);
            };

            // Check for updates on page load
            if (registration.active) {
                registration.update();
            }

            // Handle new service worker installation
            registration.addEventListener('updatefound', () => {
                const newWorker = registration.installing;
                console.log('New service worker installing...');

                newWorker.addEventListener('statechange', () => {
                    // When the new service worker is installed and we have an existing controller
                    if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                        console.log('New content is available; please refresh.');
                        showUpdateNotification();
                    }
                });
            });

            // Listen for messages from the service worker
            navigator.serviceWorker.addEventListener('message', (event) => {
                if (event.data && event.data.type === 'CACHE_UPDATED') {
                    console.log('Cache updated to version:', event.data.version);
                    showUpdateNotification();
                }
            });

            // Check for updates every 60 minutes
            setInterval(() => {
                registration.update().catch(error => {
                    console.warn('Failed to check for updates:', error);
                });
            }, 60 * 60 * 1000);

        } catch (error) {
            console.error('ServiceWorker registration failed:', error);
        }
    });

    // Handle offline mode
    window.addEventListener('online', () => {
        console.log('Application is online');
    });

    window.addEventListener('offline', () => {
        console.log('Application is offline');
    });
} 