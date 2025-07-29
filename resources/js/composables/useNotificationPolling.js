import { ref, onMounted, onUnmounted } from 'vue';
import { usePage } from '@inertiajs/vue3';

const pollingInterval = ref(null);
const lastNotificationId = ref(null);
const showPopup = ref(false);
const currentNotification = ref(null);
const isPolling = ref(false);
const authCheckAttempts = ref(0);
const maxAuthCheckAttempts = 5; // Maximum attempts to check auth state

export function useNotificationPolling() {
    const page = usePage();
    
    const isFullyAuthenticated = () => {
        // Check if user is authenticated and has all necessary data
        const user = page.props.auth?.user;
        return user && user.id && user.email && !user.deleted_at;
    };
    
    const isSessionStable = () => {
        // Check if we have a stable session by looking for session-related cookies
        const cookies = document.cookie.split(';');
        const sessionCookie = cookies.find(cookie => {
            const trimmedCookie = cookie.trim();
            return trimmedCookie.startsWith('safepocket_session=') || 
                   trimmedCookie.startsWith('laravel_session=') ||
                   trimmedCookie.startsWith('XSRF-TOKEN=');
        });
        
        // If we can't find a session cookie, but user is authenticated, assume session is stable
        if (!sessionCookie && page.props.auth?.user) {
            return true;
        }
        
        return !!sessionCookie;
    };
    
    const waitForAuthentication = () => {
        return new Promise((resolve) => {
            const checkAuth = () => {
                authCheckAttempts.value++;
                
                if (isFullyAuthenticated()) {
                    console.log('Authentication confirmed after', authCheckAttempts.value, 'attempts');
                    resolve(true);
                } else if (authCheckAttempts.value >= maxAuthCheckAttempts) {
                    console.log('Max auth check attempts reached, stopping');
                    resolve(false);
                } else {
                    // Wait 200ms before next check
                    setTimeout(checkAuth, 200);
                }
            };
            
            checkAuth();
        });
    };
    
    const startPolling = async () => {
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
        const isOAuthFlow = urlParams.has('code') || urlParams.has('state') || urlParams.has('error');
        
        if (isOAuthFlow) {
            console.log('Notification polling stopped: OAuth flow detected', { 
                hasCode: urlParams.has('code'),
                hasState: urlParams.has('state'),
                hasError: urlParams.has('error')
            });
            return;
        }
        
        // Only check for recent login indicators if we're in an OAuth flow
        if (isOAuthFlow) {
            const recentLoginIndicators = ['verified=1', 'login=success', 'oauth=success'];
            if (recentLoginIndicators.some(indicator => window.location.search.includes(indicator))) {
                console.log('Notification polling stopped: recent login detected during OAuth flow');
                return;
            }
        }
        
        // Only check for direct access if we're in the middle of an OAuth flow
        if (isOAuthFlow && currentPath === '/dashboard' && !document.referrer) {
            console.log('Notification polling stopped: OAuth redirect to dashboard detected');
            return;
        }
        

        
        // Wait for authentication to be fully established
        console.log('Waiting for authentication to be fully established...');
        const isAuthenticated = await waitForAuthentication();
        
        if (!isAuthenticated) {
            console.log('Authentication not fully established, not starting polling');
            return;
        }
        
        // Check if session is stable (but be lenient)
        if (!isSessionStable()) {
            console.log('Session stability check failed, but continuing anyway');
            // Don't return, just log the warning
        }
        
        console.log('Notification polling started');
        isPolling.value = true;
        authCheckAttempts.value = 0; // Reset for next time
        
        pollingInterval.value = setInterval(async () => {
            // Check again if user is still authenticated
            if (!isFullyAuthenticated()) {
                console.log('User no longer authenticated, stopping polling');
                stopPolling();
                return;
            }
            
            // Stop polling if we're on auth pages
            const authPages = ['/login', '/register', '/signup', '/auth/google', '/auth/facebook'];
            const currentPath = window.location.pathname;
            if (authPages.some(page => currentPath.startsWith(page))) {
                console.log('Stopping polling: on auth page');
                stopPolling();
                return;
            }
            
            // Stop polling on OAuth callback pages
            if (currentPath.includes('/callback')) {
                console.log('Stopping polling: on callback page');
                stopPolling();
                return;
            }
            
            // Stop polling if we're in the middle of an OAuth flow
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('code') || urlParams.has('state') || urlParams.has('error')) {
                console.log('Stopping polling: OAuth flow detected');
                stopPolling();
                return;
            }
            
            // Only stop polling for recent login indicators if we're in an OAuth flow
            const currentUrlParams = new URLSearchParams(window.location.search);
            const currentIsOAuthFlow = currentUrlParams.has('code') || currentUrlParams.has('state') || currentUrlParams.has('error');
            
            if (currentIsOAuthFlow) {
                const recentLoginIndicators = ['verified=1', 'login=success', 'oauth=success'];
                if (recentLoginIndicators.some(indicator => window.location.search.includes(indicator))) {
                    console.log('Stopping polling: recent login detected during OAuth flow');
                    stopPolling();
                    return;
                }
            }
            
            try {
                // Check if CSRF token is available
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (!csrfToken) {
                    console.log('No CSRF token available, stopping polling');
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
                    console.log('Response is a redirect, stopping polling');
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
                            console.log('Notifications response is a redirect, stopping polling');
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
                } else if (response.status === 401 || response.status === 403) {
                    console.log('Authentication error, stopping polling');
                    stopPolling();
                }
            } catch (error) {
                // If we get an authentication error or redirect, stop polling
                if (error.message && (error.message.includes('401') || error.message.includes('redirect'))) {
                    console.log('Error during polling, stopping:', error.message);
                    stopPolling();
                }
                // Also stop polling if we get a network error during auth flow
                if (error.name === 'TypeError' && error.message.includes('fetch')) {
                    console.log('Network error during polling, stopping');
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
        authCheckAttempts.value = 0; // Reset attempts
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