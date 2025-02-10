/* eslint-disable no-console */

// Check if service workers are supported
if ('serviceWorker' in navigator) {
    const baseUrl = import.meta.env.VITE_APP_URL || window.location.origin;
    
    navigator.serviceWorker.register(`${baseUrl}/service-worker.js`)
        .then(registration => {
            console.log('ServiceWorker registration successful');

            registration.addEventListener('updatefound', () => {
                console.log('New content is downloading.')
            });

            registration.addEventListener('activate', () => {
                console.log('Service worker has been activated.')
            });

            registration.addEventListener('install', () => {
                console.log('Service worker has been installed.')
            });
        })
        .catch(error => {
            console.error('ServiceWorker registration failed:', error)
        });

    // Handle updates and offline mode
    window.addEventListener('load', () => {
        navigator.serviceWorker.ready.then(registration => {
            registration.addEventListener('statechange', () => {
                if (registration.active) {
                    console.log('Service worker is active')
                }
            });
        });

        // Handle offline mode
        window.addEventListener('online', () => {
            console.log('Application is online')
        });

        window.addEventListener('offline', () => {
            console.log('Application is offline')
        });
    });
} 