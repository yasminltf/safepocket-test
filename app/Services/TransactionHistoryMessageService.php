<?php

namespace App\Services;

use App\Models\TransactionHistory;
use App\Models\Message;
use App\Models\Transaction;
use App\Models\User;

class TransactionHistoryMessageService
{
    /**
     * Convert transaction history records to system messages for chat display
     */
    public function convertHistoryToSystemMessages(Transaction $transaction): array
    {
        $historyRecords = $transaction->history()->orderBy('created_at', 'asc')->get();
        $systemMessages = [];

        foreach ($historyRecords as $record) {
            $messageData = $this->formatHistoryAsSystemMessage($record);
            if ($messageData) {
                $systemMessages[] = $messageData;
            }
        }

        return $systemMessages;
    }

    /**
     * Format a single history record as a system message
     */
    protected function formatHistoryAsSystemMessage(TransactionHistory $record): ?array
    {
        $action = $record->action;
        $user = $record->user;
        $userName = $user ? $user->name() : 'System';
        $timestamp = $record->created_at->format('H:i');
        $date = $record->created_at->format('M j, Y');
        $isoTimestamp = $record->created_at->toISOString();

        // Map actions to user-friendly messages
        $messageConfig = $this->getMessageConfigForAction($action, $record);
        
        if (!$messageConfig) {
            return null;
        }

        return [
            'id' => 'history_' . $record->id,
            'type' => 'system',
            'content' => $messageConfig['content'],
            'sender_id' => null,
            'sender_name' => 'System',
            'time' => $timestamp,
            'created_at' => $record->created_at->toISOString(),
            'is_mine' => false,
            'is_admin_message' => false,
            'metadata' => [
                'title' => $messageConfig['title'],
                'event' => 'transaction_history',
                'action' => $action,
                'user_name' => $userName,
                'user_id' => $user?->id,
                'date' => $date,
                'timestamp' => $isoTimestamp,
                'created_at' => $isoTimestamp,
                'previous_status' => $record->previous_status,
                'new_status' => $record->new_status,
                'description' => $record->description,
                'metadata' => $record->metadata,
            ]
        ];
    }

    /**
     * Get message configuration for specific actions
     */
    protected function getMessageConfigForAction(string $action, TransactionHistory $record): ?array
    {
        $userName = $record->user ? $record->user->name() : 'System';
        
        return match($action) {
            'created' => [
                'title' => 'Transaction Created',
                'content' => "Transaction was created by {$userName}"
            ],
            'buyer_confirmed' => [
                'title' => 'Buyer Confirmed',
                'content' => "Buyer confirmed the transaction"
            ],
            'seller_confirmed' => [
                'title' => 'Seller Confirmed',
                'content' => "Seller confirmed the transaction"
            ],
            'payment_completed' => [
                'title' => 'Payment Completed',
                'content' => "Payment has been completed and funds are held in escrow"
            ],
            'payment_released' => [
                'title' => 'Payment Released',
                'content' => "Payment has been released to the seller"
            ],
            'shipped' => [
                'title' => 'Product Shipped',
                'content' => "Product has been shipped" . (isset($record->metadata['tracking_number']) ? " with tracking number {$record->metadata['tracking_number']}" : '')
            ],
            'delivered' => [
                'title' => 'Product Delivered',
                'content' => "Product has been delivered"
            ],
            'completed' => [
                'title' => 'Transaction Completed',
                'content' => "Transaction has been completed successfully"
            ],
            'cancelled' => [
                'title' => 'Transaction Cancelled',
                'content' => "Transaction was cancelled" . ($record->description ? ": {$record->description}" : '')
            ],
            'disputed' => [
                'title' => 'Dispute Opened',
                'content' => "A dispute has been opened for this transaction"
            ],
            'dispute_resolved' => [
                'title' => 'Dispute Resolved',
                'content' => "The dispute has been resolved"
            ],
            'refunded' => [
                'title' => 'Refund Processed',
                'content' => "A refund has been processed"
            ],
            'deadline_extended' => [
                'title' => 'Deadline Extended',
                'content' => "Transaction deadline has been extended"
            ],
            'status_changed' => [
                'title' => 'Status Updated',
                'content' => "Transaction status changed from {$record->previous_status} to {$record->new_status}"
            ],
            default => [
                'title' => 'Transaction Update',
                'content' => $record->description ?: "Transaction was updated by {$userName}"
            ]
        };
    }

    /**
     * Create a system message from a transaction history record
     */
    public function createSystemMessageFromHistory(TransactionHistory $record): Message
    {
        $messageConfig = $this->getMessageConfigForAction($record->action, $record);
        
        return Message::create([
            'transaction_id' => $record->transaction_id,
            'sender_id' => null, // System message
            'content' => $messageConfig['content'],
            'type' => 'system',
            'is_admin_message' => false,
            'metadata' => [
                'title' => $messageConfig['title'],
                'event' => 'transaction_history',
                'action' => $record->action,
                'user_name' => $record->user?->name(),
                'user_id' => $record->user?->id,
                'previous_status' => $record->previous_status,
                'new_status' => $record->new_status,
                'description' => $record->description,
                'metadata' => $record->metadata,
                'created_at' => $record->created_at->toISOString(),
            ]
        ]);
    }

    /**
     * Sync existing transaction history to system messages
     */
    public function syncHistoryToMessages(Transaction $transaction): void
    {
        $historyRecords = $transaction->history()->orderBy('created_at', 'asc')->get();
        
        foreach ($historyRecords as $record) {
            // Check if a system message already exists for this history record
            $existingMessage = Message::where('transaction_id', $transaction->id)
                ->where('type', 'system')
                ->whereJsonContains('metadata->action', $record->action)
                ->whereJsonContains('metadata->event', 'transaction_history')
                ->first();

            if (!$existingMessage) {
                $this->createSystemMessageFromHistory($record);
            }
        }
    }
}
