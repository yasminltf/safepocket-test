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
            'transactionHistory.created',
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
            'transactionHistory.buyerConfirmed',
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
            'transactionHistory.sellerConfirmed',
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
            'transactionHistory.paymentCompleted',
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
            'transactionHistory.shippingStarted',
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
            'transactionHistory.shippingCompleted',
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
            'transactionHistory.deliveryConfirmed',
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
            'transactionHistory.disputeOpened',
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
            'transactionHistory.disputeResolved',
            ['resolution' => $resolution],
            $user,
            $request
        );
    }

    /**
     * Record dispute cancelled by user
     */
    public static function recordDisputeCancelled(Transaction $transaction, string $reason, ?User $user = null, ?Request $request = null): TransactionHistory
    {
        return self::record(
            $transaction,
            'dispute_cancelled',
            'transactionHistory.disputeCancelled',
            ['reason' => $reason],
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
            'transactionHistory.cancelled',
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
            'transactionHistory.expired',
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
            'transactionHistory.refunded',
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
        return self::record(
            $transaction,
            'status_changed',
            'transactionHistory.statusChanged',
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
            'transactionHistory.edited',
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
            'transactionHistory.closed',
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
            'transactionHistory.reported',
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
            'transactionHistory.refused',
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
            'transactionHistory.serviceCompleted',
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
            'transactionHistory.serviceDeliveryConfirmed',
            [],
            $user,
            $request
        );
    }
} 