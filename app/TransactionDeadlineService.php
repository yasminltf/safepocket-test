<?php

namespace App;

use App\Models\Transaction;
use App\Models\TransactionDeadline;
use Carbon\Carbon;

class TransactionDeadlineService
{
    /**
     * Create deadlines for a transaction
     */
    public static function createDeadlines(Transaction $transaction, array $deadlineData): void
    {
        // Create confirmation deadline
        if (isset($deadlineData['confirmation'])) {
            self::createDeadline($transaction, 'confirmation', $deadlineData['confirmation']);
        }

        // Create payment deadline
        if (isset($deadlineData['payment'])) {
            self::createDeadline($transaction, 'payment', $deadlineData['payment']);
        }

        // Create delivery deadline
        if (isset($deadlineData['delivery'])) {
            self::createDeadline($transaction, 'delivery', $deadlineData['delivery']);
        }

        // Create shipping deadline
        if (isset($deadlineData['shipping'])) {
            self::createDeadline($transaction, 'shipping', $deadlineData['shipping']);
        }
    }

    /**
     * Create a single deadline
     */
    public static function createDeadline(Transaction $transaction, string $type, string $timeValue): TransactionDeadline
    {
        $hours = self::convertTimeToHours($timeValue);
        $deadline = now()->addHours($hours);

        return TransactionDeadline::create([
            'transaction_id' => $transaction->id,
            'type' => $type,
            'deadline' => $deadline,
            'time_value' => $timeValue,
            'hours' => $hours,
            'is_expired' => false,
        ]);
    }

    /**
     * Convert time string to hours
     */
    public static function convertTimeToHours(string $timeValue): int
    {
        $timeValue = strtolower(trim($timeValue));
        
        if (str_ends_with($timeValue, 'h')) {
            return (int) str_replace('h', '', $timeValue);
        }
        
        if (str_ends_with($timeValue, 'd')) {
            return (int) str_replace('d', '', $timeValue) * 24;
        }
        
        if (str_ends_with($timeValue, 'w')) {
            return (int) str_replace('w', '', $timeValue) * 24 * 7;
        }
        
        if (str_ends_with($timeValue, 'm')) {
            return (int) str_replace('m', '', $timeValue) * 24 * 30;
        }
        
        // Default to hours if no unit specified
        return (int) $timeValue;
    }

    /**
     * Check and update expired deadlines
     */
    public static function checkExpiredDeadlines(): void
    {
        TransactionDeadline::expired()
            ->where('is_expired', false)
            ->get()
            ->each(function ($deadline) {
                $deadline->markAsExpired();
            });
    }

    /**
     * Get deadline status for a transaction
     */
    public static function getDeadlineStatus(Transaction $transaction): array
    {
        $status = [];
        
        foreach (['confirmation', 'payment', 'delivery', 'shipping'] as $type) {
            $deadline = $transaction->deadline($type);
            if ($deadline) {
                $status[$type] = [
                    'deadline' => $deadline->deadline,
                    'time_value' => $deadline->time_value,
                    'is_expired' => $deadline->is_expired,
                    'remaining_time' => $deadline->remaining_time,
                    'remaining_hours' => $deadline->remaining_hours,
                ];
            }
        }
        
        return $status;
    }

    /**
     * Extend a deadline
     */
    public static function extendDeadline(TransactionDeadline $deadline, string $additionalTime): void
    {
        $additionalHours = self::convertTimeToHours($additionalTime);
        $newDeadline = $deadline->deadline->addHours($additionalHours);
        
        $deadline->update([
            'deadline' => $newDeadline,
            'time_value' => $deadline->time_value . ' + ' . $additionalTime,
            'hours' => $deadline->hours + $additionalHours,
            'is_expired' => false,
            'expired_at' => null,
        ]);
    }
}
