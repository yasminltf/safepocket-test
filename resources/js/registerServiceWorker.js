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
            function showUpdateNotification(worker) {
                window.dispatchEvent(new CustomEvent('swUpdated', {
                    detail: {
                        registration: registration,
                        waitingWorker: worker
                    }
                }));
            }

            // Add periodic update check
            async function checkForUpdates() {
                if (!registration) return;
                
                try {
                    // Check if enough time has passed since last dismissal
                    const lastDismissed = localStorage.getItem('updatePromptDismissedAt');
                    const fourHoursInMs = 4 * 60 * 60 * 1000;
                    
                    if (!lastDismissed || (Date.now() - parseInt(lastDismissed)) > fourHoursInMs) {
                        await registration.update();
                    }
                } catch (error) {
                    console.error('Error checking for updates:', error);
                }
            }

            // Check for updates every 4 hours
            setInterval(checkForUpdates, 4 * 60 * 60 * 1000);

            // Initial check after 1 minute
            setTimeout(checkForUpdates, 60 * 1000);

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
                        showUpdateNotification(newWorker);
                    }
                });
            });

            // Listen for messages from the service worker
            navigator.serviceWorker.addEventListener('message', (event) => {
                if (event.data && event.data.type === 'CACHE_UPDATED') {
                    console.log('Cache updated to version:', event.data.version);
                    showUpdateNotification(registration.waiting);
                }
            });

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