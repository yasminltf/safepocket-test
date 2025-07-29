import { ref, onMounted, onUnmounted } from 'vue';
import { usePage } from '@inertiajs/vue3';

const pollingInterval = ref(null);
const lastNotificationId = ref(null);
const showPopup = ref(false);
const currentNotification = ref(null);
const isPolling = ref(false);

export function useNotificationPolling() {
    const page = usePage();
    
    const startPolling = () => {
        // Only start polling if user is authenticated and not on auth pages
        if (isPolling.value || !page.props.auth?.user) {
            console.log('Notification polling not started:', { 
                isPolling: isPolling.value, 
                hasUser: !!page.props.auth?.user 
            });
            return;
        }
        
        // Don't start polling on authentication-related pages
        const authPages = ['/login', '/register', '/signup', '/auth/google', '/auth/facebook'];
        const currentPath = window.location.pathname;
        if (authPages.some(page => currentPath.startsWith(page))) {
            console.log('Notification polling stopped: on auth page', { currentPath });
            return;
        }
        
        // Don't start polling on OAuth callback pages
        if (currentPath.includes('/callback')) {
            console.log('Notification polling stopped: on callback page', { currentPath });
            return;
        }
        
        // Don't start polling if we're in the middle of an OAuth flow
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('code') || urlParams.has('state') || urlParams.has('error')) {
            console.log('Notification polling stopped: OAuth flow detected', { 
                hasCode: urlParams.has('code'),
                hasState: urlParams.has('state'),
                hasError: urlParams.has('error')
            });
            return;
        }
        
        console.log('Notification polling started');
        isPolling.value = true;
        pollingInterval.value = setInterval(async () => {
            // Check again if user is still authenticated
            if (!page.props.auth?.user) {
                stopPolling();
                return;
            }
            
            // Stop polling if we're on auth pages
            const authPages = ['/login', '/register', '/signup', '/auth/google', '/auth/facebook'];
            const currentPath = window.location.pathname;
            if (authPages.some(page => currentPath.startsWith(page))) {
                stopPolling();
                return;
            }
            
            // Stop polling on OAuth callback pages
            if (currentPath.includes('/callback')) {
                stopPolling();
                return;
            }
            
            // Stop polling if we're in the middle of an OAuth flow
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('code') || urlParams.has('state') || urlParams.has('error')) {
                stopPolling();
                return;
            }
            
            try {
                // Check if CSRF token is available
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (!csrfToken) {
                    stopPolling();
                    return;
                }

                const response = await fetch('/api/notifications/unread-count', {
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                // Check if response is a redirect (status 302, 301, etc.)
                if (response.redirected || response.status >= 300 && response.status < 400) {
                    stopPolling();
                    return;
                }

                if (response.ok) {
                    const data = await response.json();
                    
                    // If we have unread notifications, get the latest one
                    if (data.unread_count > 0) {
                        const notificationsResponse = await fetch('/api/notifications?per_page=1', {
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        });

                        // Check if response is a redirect
                        if (notificationsResponse.redirected || notificationsResponse.status >= 300 && notificationsResponse.status < 400) {
                            stopPolling();
                            return;
                        }

                        if (notificationsResponse.ok) {
                            const notificationsData = await notificationsResponse.json();
                            
                            if (notificationsData.notifications && notificationsData.notifications.length > 0) {
                                const latestNotification = notificationsData.notifications[0];
                                
                                // Check if this is a new notification
                                if (latestNotification.id !== lastNotificationId.value) {
                                    lastNotificationId.value = latestNotification.id;
                                    currentNotification.value = latestNotification;
                                    showPopup.value = true;
                                    
                                    // Auto-hide after 5 seconds
                                    setTimeout(() => {
                                        showPopup.value = false;
                                    }, 5000);
                                }
                            }
                        }
                    }
                }
            } catch (error) {
                // If we get an authentication error or redirect, stop polling
                if (error.message && (error.message.includes('401') || error.message.includes('redirect'))) {
                    stopPolling();
                }
                // Also stop polling if we get a network error during auth flow
                if (error.name === 'TypeError' && error.message.includes('fetch')) {
                    stopPolling();
                }
            }
        }, 10000); // Poll every 10 seconds
    };

    const stopPolling = () => {
        if (pollingInterval.value) {
            clearInterval(pollingInterval.value);
            pollingInterval.value = null;
            console.log('Notification polling stopped');
        }
        isPolling.value = false;
    };

    const closePopup = () => {
        showPopup.value = false;
    };

    const updateLastNotificationId = (id) => {
        lastNotificationId.value = id;
    };

    return {
        showPopup,
        currentNotification,
        isPolling,
        startPolling,
        stopPolling,
        closePopup,
        updateLastNotificationId
    };
} 