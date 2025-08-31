import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useI18n } from 'vue-i18n';

export function useCountdown(deadline, originalDuration = null) {
    const { t } = useI18n();
    
    const currentTime = ref(Date.now());
    let interval = null;

    // Update current time every second
    const startTimer = () => {
        interval = setInterval(() => {
            currentTime.value = Date.now();
        }, 1000);
    };

    const stopTimer = () => {
        if (interval) {
            clearInterval(interval);
            interval = null;
        }
    };

    // Computed properties for countdown
    const isExpired = computed(() => {
        if (!deadline.value) return false;
        const deadlineTime = new Date(deadline.value).getTime();
        return currentTime.value >= deadlineTime;
    });

    const remainingMs = computed(() => {
        if (!deadline.value || isExpired.value) return 0;
        const deadlineTime = new Date(deadline.value).getTime();
        return deadlineTime - currentTime.value;
    });

    const remainingPercentage = computed(() => {
        if (!originalDuration || !deadline.value) return 100;
        
        const deadlineTime = new Date(deadline.value).getTime();
        const startTime = deadlineTime - (originalDuration * 1000); // originalDuration in seconds
        const totalDuration = originalDuration * 1000;
        const elapsed = currentTime.value - startTime;
        
        if (elapsed <= 0) return 100;
        if (elapsed >= totalDuration) return 0;
        
        return Math.max(0, ((totalDuration - elapsed) / totalDuration) * 100);
    });

    const isUrgent = computed(() => {
        return remainingPercentage.value <= 10 && remainingPercentage.value > 0;
    });

    const formattedCountdown = computed(() => {
        if (isExpired.value) {
            return t('transaction.deadlines.expired');
        }

        if (remainingMs.value <= 0) {
            return t('transaction.deadlines.expired');
        }

        const seconds = Math.floor(remainingMs.value / 1000);
        const minutes = Math.floor(seconds / 60);
        const hours = Math.floor(minutes / 60);
        const days = Math.floor(hours / 24);

        const displaySeconds = seconds % 60;
        const displayMinutes = minutes % 60;
        const displayHours = hours % 24;

        if (days > 0) {
            return `${days} day${days > 1 ? 's' : ''}, ${displayHours.toString().padStart(2, '0')}:${displayMinutes.toString().padStart(2, '0')}:${displaySeconds.toString().padStart(2, '0')}`;
        } else if (hours > 0) {
            return `${displayHours.toString().padStart(2, '0')}:${displayMinutes.toString().padStart(2, '0')}:${displaySeconds.toString().padStart(2, '0')}`;
        } else {
            return `${displayMinutes.toString().padStart(2, '0')}:${displaySeconds.toString().padStart(2, '0')}`;
        }
    });

    const countdownClass = computed(() => {
        if (isExpired.value) {
            return 'text-ex-error dark:text-dark-ex-error';
        } else if (isUrgent.value) {
            return 'text-ex-error dark:text-dark-ex-error font-bold animate-pulse';
        } else {
            return 'text-ex-warning dark:text-dark-ex-warning';
        }
    });

    onMounted(() => {
        startTimer();
    });

    onUnmounted(() => {
        stopTimer();
    });

    return {
        isExpired,
        remainingMs,
        remainingPercentage,
        isUrgent,
        formattedCountdown,
        countdownClass,
        startTimer,
        stopTimer
    };
}
