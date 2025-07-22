import { ref, onMounted, onUnmounted } from 'vue';

const pollingInterval = ref(null);
const lastNotificationId = ref(null);
const showPopup = ref(false);
const currentNotification = ref(null);
const isPolling = ref(false);

export function useNotificationPolling() {
    const startPolling = () => {
        if (isPolling.value) return;
        
        isPolling.value = true;
        pollingInterval.value = setInterval(async () => {
            try {
                const response = await fetch('/api/notifications/unread-count', {
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    
                    // If we have unread notifications, get the latest one
                    if (data.unread_count > 0) {
                        const notificationsResponse = await fetch('/api/notifications?per_page=1', {
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        });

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
                                } else {
                                    
                                }
                            }
                        }
                    }
                }
            } catch (error) {
                
            }
        }, 10000); // Poll every 10 seconds
    };

    const stopPolling = () => {
        if (pollingInterval.value) {
            clearInterval(pollingInterval.value);
            pollingInterval.value = null;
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