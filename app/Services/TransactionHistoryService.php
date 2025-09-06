<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionHistory;
use App\Models\User;
use Illuminate\Http\Request;

class TransactionHistoryService
{
    /**
     * Record a transaction event
     */
    public static function record(
        Transaction $transaction,
        string $action,
        string $description = null,
        array $metadata = [],
        ?User $user = null,
        ?Request $request = null
    ): TransactionHistory {
        return TransactionHistory::record($transaction, $action, $description, $metadata, $user, $request);
    }

    /**
     * Record transaction creation
     */
    public static function recordCreated(Transaction $transaction, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'created',
            'Transaction was created',
            ['type' => $transaction->type],
            $user,
            $request
        );
    }

    /**
     * Record buyer confirmation
     */
    public static function recordBuyerConfirmed(Transaction $transaction, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'buyer_confirmed',
            'Buyer confirmed the transaction',
            [],
            $user,
            $request
        );
    }

    /**
     * Record seller confirmation
     */
    public static function recordSellerConfirmed(Transaction $transaction, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'seller_confirmed',
            'Seller confirmed the transaction',
            [],
            $user,
            $request
        );
    }

    /**
     * Record payment completion
     */
    public static function recordPaymentCompleted(Transaction $transaction, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'payment_completed',
            'Payment was completed successfully',
            ['amount' => $transaction->price],
            $user,
            $request
        );
    }

    /**
     * Record shipping started
     */
    public static function recordShippingStarted(Transaction $transaction, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'shipping_started',
            'Seller started shipping the product',
            ['tracking_number' => $transaction->tracking_number],
            $user,
            $request
        );
    }

    /**
     * Record shipping completed
     */
    public static function recordShippingCompleted(Transaction $transaction, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'shipping_completed',
            'Product was shipped successfully',
            ['tracking_number' => $transaction->tracking_number],
            $user,
            $request
        );
    }

    /**
     * Record delivery confirmation
     */
    public static function recordDeliveryConfirmed(Transaction $transaction, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'delivery_confirmed',
            'Buyer confirmed delivery of the product',
            [],
            $user,
            $request
        );
    }

    /**
     * Record dispute opened
     */
    public static function recordDisputeOpened(Transaction $transaction, string $reason, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'dispute_opened',
            'Dispute was opened',
            ['reason' => $reason],
            $user,
            $request
        );
    }

    /**
     * Record dispute resolved
     */
    public static function recordDisputeResolved(Transaction $transaction, string $resolution, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'dispute_resolved',
            'Dispute was resolved',
            ['resolution' => $resolution],
            $user,
            $request
        );
    }

    /**
     * Record transaction cancellation
     */
    public static function recordCancelled(Transaction $transaction, string $reason, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'cancelled',
            'Transaction was cancelled',
            ['reason' => $reason],
            $user,
            $request
        );
    }

    /**
     * Record transaction expiration
     */
    public static function recordExpired(Transaction $transaction, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'expired',
            'Transaction expired due to inactivity',
            [],
            $user,
            $request
        );
    }

    /**
     * Record transaction refund
     */
    public static function recordRefunded(Transaction $transaction, string $reason, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'refunded',
            'Transaction was refunded',
            ['reason' => $reason],
            $user,
            $request
        );
    }

    /**
     * Record status change
     */
    public static function recordStatusChanged(Transaction $transaction, int $oldStatus, int $newStatus, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        $statusNames = [
            0 => 'Pending',
            1 => 'Waiting Confirmation',
            2 => 'Accepted',
            3 => 'Rejected',
            4 => 'Cancelled',
            5 => 'Completed',
            6 => 'Shipped',
            7 => 'Delivered',
            8 => 'Expired',
            9 => 'Dispute',
            10 => 'Refunded',
            11 => 'Cancelled by Seller',
            12 => 'Cancelled by Buyer',
            13 => 'Cancelled by Admin',
            14 => 'Cancelled by System',
        ];

        return self::record(
            $transaction,
            'status_changed',
            "Status changed from {$statusNames[$oldStatus]} to {$statusNames[$newStatus]}",
            ['old_status' => $oldStatus, 'new_status' => $newStatus],
            $user,
            $request
        );
    }

    /**
     * Record transaction edit
     */
    public static function recordEdited(Transaction $transaction, array $changes, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'edited',
            'Transaction details were updated',
            ['changes' => $changes],
            $user,
            $request
        );
    }

    /**
     * Record transaction closed
     */
    public static function recordClosed(Transaction $transaction, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'closed',
            'Transaction was closed by creator',
            [],
            $user,
            $request
        );
    }

    /**
     * Record transaction reported
     */
    public static function recordReported(Transaction $transaction, string $reason, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'reported',
            'Transaction was reported to support team',
            ['reason' => $reason],
            $user,
            $request
        );
    }

    /**
     * Record transaction refused
     */
    public static function recordRefused(Transaction $transaction, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'refused',
            'Transaction was refused by user',
            [],
            $user,
            $request
        );
    }

    /**
     * Record service completed by provider
     */
    public static function recordServiceCompleted(Transaction $transaction, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'service_completed',
            'Service provider marked the service as completed',
            [
                'service_start_date' => $transaction->service_start_date,
                'service_deadline' => $transaction->service_deadline
            ],
            $user,
            $request
        );
    }

    /**
     * Record service delivery confirmed by client
     */
    public static function recordServiceDeliveryConfirmed(Transaction $transaction, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'service_delivery_confirmed',
            'Client confirmed service delivery and approved payment release',
            [],
            $user,
            $request
        );
    }
} 