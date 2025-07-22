<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Notification;
use App\Models\Transaction;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get all notifications with action buttons
        $notifications = Notification::whereNotNull('action_buttons')->get();
        
        foreach ($notifications as $notification) {
            $actionButtons = $notification->action_buttons;
            $updated = false;
            
            foreach ($actionButtons as &$button) {
                // Check if this is a navigate action without route/params
                if (isset($button['action']) && $button['action'] === 'navigate' && !isset($button['route'])) {
                    // This is likely a transaction-related notification that needs updating
                    if (isset($button['text']) && str_contains(strtolower($button['text']), 'transaction')) {
                        // Try to find the transaction from metadata
                        $transactionId = null;
                        if (isset($notification->metadata['transaction_id'])) {
                            $transactionId = $notification->metadata['transaction_id'];
                        } elseif (isset($button['transaction_id'])) {
                            $transactionId = $button['transaction_id'];
                        }
                        
                        if ($transactionId) {
                            // Find the transaction to get the reference code
                            $transaction = Transaction::find($transactionId);
                            if ($transaction && $transaction->reference_code) {
                                $button['route'] = 'transaction.show';
                                $button['params'] = ['referenceCode' => $transaction->reference_code];
                                $updated = true;
                                
                                // Remove the old transaction_id if it exists
                                unset($button['transaction_id']);
                            }
                        }
                    }
                }
            }
            
            // Update the notification if changes were made
            if ($updated) {
                $notification->action_buttons = $actionButtons;
                $notification->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration updates existing data, so we can't easily reverse it
        // The old notifications would need to be recreated with the old structure
    }
};
