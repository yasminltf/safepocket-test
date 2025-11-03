<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\Message;
use App\Models\User;
use App\Models\Notification;
use App\Models\WalletTransaction;
use App\TransactionStatus;
use App\Services\TransactionHistoryService;
use App\Services\CommissionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;

class TransactionChatManager extends Component
{
    public Transaction $transaction;
    public $messages = [];
    
    #[Validate('required|string|max:1000')]
    public $newMessage = '';
    
    public $adminNotes = '';

    // Modal states
    public $showCancelModal = false;
    public $showRefundModal = false;
    public $showCompleteModal = false;

    // Modal form data
    public $cancelReason = '';
    public $refundAmount = '';
    public $refundReason = '';
    public $completionNotes = '';

    // Payment status
    public $buyerHasPaid = false;
    public $buyerPaymentAmount = 0;

    public function mount($transactionId)
    {
        $this->transaction = Transaction::with([
            'product',
            'buyer',
            'seller',
            'creator'
        ])->findOrFail($transactionId);
        
        $this->adminNotes = $this->transaction->admin_notes ?? '';
        $this->checkBuyerPaymentStatus();
        $this->loadMessages();
    }

    protected function checkBuyerPaymentStatus()
    {
        // Check if the transaction has been paid by checking payment_completed_at or wallet transactions
        $this->buyerHasPaid = $this->transaction->payment_completed_at !== null;
        
        if ($this->buyerHasPaid) {
            // Get the payment amount from wallet transactions
            $buyerPayment = WalletTransaction::where('related_transaction_id', $this->transaction->id)
                ->where('user_id', $this->transaction->buyer_id)
                ->where('type', 'transaction_payment')
                ->where('status', 'completed')
                ->first();
            
            $this->buyerPaymentAmount = $buyerPayment ? abs($buyerPayment->amount) : 0;
        } else {
            $this->buyerPaymentAmount = 0;
        }
    }

    public function loadMessages()
    {
        $this->messages = Message::where('transaction_id', $this->transaction->id)
            ->whereNull('dispute_id') // Only get regular transaction messages, not dispute messages
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($message) {
                $messageData = [
                    'id' => $message->id,
                    'content' => $message->content,
                    'type' => $message->type,
                    'sender_id' => $message->sender_id,
                    'sender_name' => $message->sender?->name() ?? 'System',
                    'is_admin_message' => $message->is_admin_message,
                    'created_at' => $message->created_at,
                    'time' => $message->created_at->format('H:i'),
                    'metadata' => $message->metadata,
                    'is_read' => (bool) ($message->is_read ?? false),
                ];

                // Parse files from metadata if this is a file message
                if ($message->type === 'files' && $message->metadata) {
                    try {
                        $files = is_string($message->metadata) 
                            ? json_decode($message->metadata, true) 
                            : $message->metadata;
                        
                        if (is_array($files)) {
                            $messageData['files'] = $files;
                        }
                    } catch (\Exception $e) {
                        // If parsing fails, set empty array
                        $messageData['files'] = [];
                    }
                }

                return $messageData;
            })
            ->toArray();
    }

    #[On('refresh-messages')]
    public function refreshMessages()
    {
        $this->loadMessages();
    }

    public function sendMessage()
    {
        $this->validate();

        try {
            $admin = Auth::user();
            
            $message = Message::create([
                'transaction_id' => $this->transaction->id,
                'sender_id' => $admin->id,
                'content' => $this->newMessage,
                'type' => 'message',
                'is_admin_message' => true,
            ]);

            $this->newMessage = '';
            $this->loadMessages();

            // Notify users about admin message
            $this->notifyUsers($message);

            session()->flash('message', 'Message sent successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to send message: ' . $e->getMessage());
        }
    }

    public function updateAdminNotes()
    {
        $this->transaction->update(['admin_notes' => $this->adminNotes]);
        session()->flash('message', 'Admin notes updated successfully.');
    }

    public function openCancelModal()
    {
        $this->showCancelModal = true;
        $this->cancelReason = '';
    }

    public function cancelTransaction()
    {
        $this->validate(['cancelReason' => 'required|string|max:1000']);

        try {
            DB::transaction(function () {
                // Update transaction status
                $this->transaction->update([
                    'status' => TransactionStatus::CANCELLED_BY_ADMIN->value
                ]);

                // Record in transaction history
                TransactionHistoryService::recordCancelled(
                    $this->transaction,
                    'Admin cancellation: ' . $this->cancelReason,
                    Auth::user(),
                    request()
                );

                // Send system message
                $this->createSystemMessage("Transaction has been cancelled by admin. Reason: {$this->cancelReason}");
            });

            $this->showCancelModal = false;
            session()->flash('message', 'Transaction cancelled successfully.');
            $this->loadMessages();
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to cancel transaction: ' . $e->getMessage());
        }
    }

    public function openRefundModal()
    {
        $this->showRefundModal = true;
        $this->refundAmount = $this->transaction->product?->price ?? '0';
        $this->refundReason = '';
    }

    public function processRefund()
    {
        // Check if buyer has paid
        if (!$this->buyerHasPaid) {
            session()->flash('error', 'Cannot process refund: Buyer has not made any payment for this transaction.');
            return;
        }

        $this->validate([
            'refundAmount' => 'required|numeric|min:0.01|max:' . $this->buyerPaymentAmount,
            'refundReason' => 'required|string|max:1000'
        ]);

        try {
            DB::transaction(function () {
                $buyer = $this->transaction->buyer;
                $refundAmount = (float) $this->refundAmount;

                // Credit buyer's wallet
                $buyerBalanceBefore = $buyer->balance ?? 0;
                $buyerBalanceAfter = $buyerBalanceBefore + $refundAmount;
                $buyer->balance = $buyerBalanceAfter;
                $buyer->save();

                // Create wallet transaction record for buyer refund
                $refundWalletTransaction = WalletTransaction::create([
                    'user_id' => $buyer->id,
                    'type' => 'transaction_refund',
                    'amount' => $refundAmount, // Positive for buyer (addition)
                    'balance_before' => $buyerBalanceBefore,
                    'balance_after' => $buyerBalanceAfter,
                    'status' => 'completed',
                    'description' => 'Refund for transaction #' . $this->transaction->reference_code . ' - ' . $this->transaction->product->title,
                    'related_transaction_id' => $this->transaction->id,
                    'metadata' => [
                        'refund_reason' => $this->refundReason,
                        'admin_id' => Auth::id(),
                        'admin_name' => Auth::user()->name(),
                        'original_payment_amount' => $this->buyerPaymentAmount
                    ],
                    'processed_at' => now()
                ]);

                // Update transaction status
                $this->transaction->update([
                    'status' => TransactionStatus::REFUNDED->value
                ]);

                // Record in transaction history
                TransactionHistoryService::recordRefunded(
                    $this->transaction,
                    "Admin refund: €{$refundAmount}. Reason: {$this->refundReason}",
                    Auth::user(),
                    request()
                );

                // Send system message
                $this->createSystemMessage("Refund of €{$refundAmount} has been processed by admin. Reason: {$this->refundReason}");
            });

            // Send notifications and email to buyer
            $this->sendRefundNotifications();

            $this->showRefundModal = false;
            session()->flash('message', 'Refund processed successfully.');
            $this->loadMessages();
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to process refund: ' . $e->getMessage());
        }
    }

    public function openCompleteModal()
    {
        $this->showCompleteModal = true;
        $this->completionNotes = '';
    }

    public function markComplete()
    {
        // Check if buyer has paid
        if (!$this->buyerHasPaid) {
            session()->flash('error', 'Cannot mark transaction as complete: Buyer has not made any payment for this transaction.');
            return;
        }

        $this->validate(['completionNotes' => 'nullable|string|max:1000']);

        try {
            DB::transaction(function () {
                $seller = $this->transaction->seller;
                
                // Calculate seller payout using the same service as normal completion
                $sellerPayout = CommissionService::calculateSellerPayout($this->transaction);
                $sellerAmount = $sellerPayout['sellerReceives'];
                
                // Credit seller's wallet
                $sellerBalanceBefore = $seller->balance ?? 0;
                $sellerBalanceAfter = $sellerBalanceBefore + $sellerAmount;
                $seller->balance = $sellerBalanceAfter;
                $seller->save();

                // Create wallet transaction record for seller
                $sellerWalletTransaction = WalletTransaction::create([
                    'user_id' => $seller->id,
                    'type' => 'payment_received',
                    'amount' => $sellerAmount, // Positive for seller (addition)
                    'balance_before' => $sellerBalanceBefore,
                    'balance_after' => $sellerBalanceAfter,
                    'status' => 'completed',
                    'description' => 'Payment received for transaction #' . $this->transaction->reference_code . ' - ' . $this->transaction->product->title . ' (Completed by admin)',
                    'related_transaction_id' => $this->transaction->id,
                    'metadata' => [
                        'seller_payout' => $sellerPayout,
                        'admin_completion' => true,
                        'admin_id' => Auth::id(),
                        'admin_name' => Auth::user()->name(),
                        'admin_notes' => $this->completionNotes
                    ],
                    'processed_at' => now()
                ]);

                // Update transaction status to delivered (final status)
                $this->transaction->update([
                    'status' => TransactionStatus::DELIVERED->value
                ]);

                // Record in transaction history
                TransactionHistoryService::record(
                    $this->transaction,
                    'completed_by_admin',
                    'Transaction marked complete by admin: ' . ($this->completionNotes ?: 'No additional notes'),
                    ['admin_notes' => $this->completionNotes, 'seller_payout' => $sellerAmount],
                    Auth::user(),
                    request()
                );

                // Send system message
                $message = "Transaction has been marked as complete by admin. Seller has been paid €{$sellerAmount}.";
                if ($this->completionNotes) {
                    $message .= " Notes: {$this->completionNotes}";
                }
                $this->createSystemMessage($message);
            });

            // Send notifications to seller
            $this->sendCompletionNotifications();

            $this->showCompleteModal = false;
            session()->flash('message', 'Transaction marked as complete successfully.');
            $this->loadMessages();
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to mark transaction as complete: ' . $e->getMessage());
        }
    }

    protected function createSystemMessage($content)
    {
        Message::create([
            'transaction_id' => $this->transaction->id,
            'sender_id' => Auth::id(), // Use admin's ID for system messages
            'content' => $content,
            'type' => 'system',
            'is_admin_message' => true,
        ]);
    }

    protected function notifyUsers($message)
    {
        $admin = Auth::user();
        
        // Send notifications to both buyer and seller
        $recipients = collect([$this->transaction->buyer, $this->transaction->seller])
            ->filter() // Remove null values
            ->unique('id'); // Ensure no duplicates
            
        foreach ($recipients as $user) {
            // Create in-app notification with action button
            Notification::create([
                'user_id' => $user->id,
                'type' => 'admin_message',
                'title' => 'New Admin Message in Transaction',
                'message' => "Admin {$admin->name()} sent a message in transaction #{$this->transaction->reference_code}",
                'icon' => 'warning-2',
                'action_buttons' => [
                    [
                        'text' => 'View Chat',
                        'action' => 'navigate',
                        'route' => 'chat.show',
                        'params' => ['transactionId' => $this->transaction->id],
                        'style' => 'primary'
                    ]
                ],
                'target_link' => route('chat.show', ['transactionId' => $this->transaction->id]),
                'metadata' => [
                    'transaction_id' => $this->transaction->id,
                    'admin_name' => $admin->name(),
                    'message_preview' => substr($message->content, 0, 100),
                    'is_transaction' => true,
                ],
                'read_at' => null,
            ]);
        }
    }
    
    protected function sendRefundNotifications()
    {
        $admin = Auth::user();
        $buyer = $this->transaction->buyer;
        $refundAmount = (float) $this->refundAmount;
        
        // Create in-app notification for buyer
        Notification::create([
            'user_id' => $buyer->id,
            'type' => 'refund_processed',
            'title' => 'Refund Processed',
            'message' => "Your refund of €{$refundAmount} for transaction #{$this->transaction->reference_code} has been processed by admin.",
            'data' => [
                'transaction_id' => $this->transaction->id,
                'refund_amount' => $refundAmount,
                'admin_name' => $admin->name(),
                'reason' => $this->refundReason,
            ],
            'read' => false,
        ]);
    }

    protected function sendCompletionNotifications()
    {
        $admin = Auth::user();
        $seller = $this->transaction->seller;
        $sellerPayout = CommissionService::calculateSellerPayout($this->transaction);
        $sellerAmount = $sellerPayout['sellerReceives'];
        
        // Create in-app notification for seller
        Notification::create([
            'user_id' => $seller->id,
            'type' => 'transaction_completed_by_admin',
            'title' => 'Transaction Completed by Admin',
            'message' => "Your transaction #{$this->transaction->reference_code} has been marked as complete by admin. You have received €{$sellerAmount}.",
            'data' => [
                'transaction_id' => $this->transaction->id,
                'payout_amount' => $sellerAmount,
                'admin_name' => $admin->name(),
                'notes' => $this->completionNotes,
            ],
            'read' => false,
        ]);
    }

    public function getTransactionSteps()
    {
        $status = $this->transaction->status;
        
        // Check if this is a service transaction
        $isServiceTransaction = $this->transaction->transaction_type === 'service';
        
        if ($isServiceTransaction) {
            // Service transaction steps
            return [
                [
                    'name' => 'Service Created',
                    'description' => 'Service transaction was created and is waiting for confirmation',
                    'completed' => in_array($status, [1, 2, 3, 4, 5, 9]),
                    'pending' => $status == 0,
                    'icon' => 'plus-circle'
                ],
                [
                    'name' => 'Both Parties Confirmed',
                    'description' => 'Both client and service provider have confirmed the service',
                    'completed' => in_array($status, [2, 3, 4, 5, 9]),
                    'pending' => $status == 1,
                    'icon' => 'check-circle'
                ],
                [
                    'name' => 'Payment Completed',
                    'description' => 'Client has made the payment',
                    'completed' => in_array($status, [3, 4, 5, 9]),
                    'pending' => $status == 2,
                    'icon' => 'credit-card'
                ],
                [
                    'name' => 'Service In Progress',
                    'description' => 'Service provider is working on the service',
                    'completed' => in_array($status, [4, 5, 9]),
                    'pending' => $status == 3,
                    'icon' => 'cog'
                ],
                [
                    'name' => 'Service Completed',
                    'description' => 'Service provider has completed the service',
                    'completed' => in_array($status, [5, 9]),
                    'pending' => $status == 4,
                    'icon' => 'check-circle'
                ],
                [
                    'name' => 'Service Delivered',
                    'description' => 'Client confirmed service delivery and provider is paid',
                    'completed' => $status == 5,
                    'pending' => false,
                    'icon' => 'flag'
                ],
                [
                    'name' => 'Service Refunded',
                    'description' => 'Service has been refunded to client',
                    'completed' => $status == 10,
                    'pending' => false,
                    'icon' => 'arrow-left-circle'
                ]
            ];
        } else {
            // Product transaction steps
            return [
                [
                    'name' => 'Transaction Created',
                    'description' => 'Transaction was created and is waiting for confirmation',
                    'completed' => in_array($status, [1, 2, 5, 6, 7, 9]),
                    'pending' => $status == 0,
                    'icon' => 'plus-circle'
                ],
                [
                    'name' => 'Both Parties Confirmed',
                    'description' => 'Both buyer and seller have confirmed the transaction',
                    'completed' => in_array($status, [2, 5, 6, 7, 9]),
                    'pending' => $status == 1,
                    'icon' => 'check-circle'
                ],
                [
                    'name' => 'Payment Completed',
                    'description' => 'Buyer has made the payment',
                    'completed' => in_array($status, [5, 6, 7, 9]),
                    'pending' => $status == 2,
                    'icon' => 'credit-card'
                ],
                [
                    'name' => 'Product Shipped',
                    'description' => 'Seller has shipped the product',
                    'completed' => in_array($status, [6, 7, 9]),
                    'pending' => $status == 5,
                    'icon' => 'truck'
                ],
                [
                    'name' => 'Product Delivered',
                    'description' => 'Product has been delivered to buyer',
                    'completed' => in_array($status, [7]),
                    'pending' => $status == 6,
                    'icon' => 'package'
                ],
                [
                    'name' => 'Transaction Complete',
                    'description' => 'Buyer confirmed receipt and seller is paid',
                    'completed' => $status == 7,
                    'pending' => false,
                    'icon' => 'flag'
                ],
                [
                    'name' => 'Transaction Refunded',
                    'description' => 'Transaction has been refunded to buyer',
                    'completed' => $status == 10,
                    'pending' => false,
                    'icon' => 'arrow-left-circle'
                ]
            ];
        }
    }

    public function closeModal($modalName)
    {
        $this->{$modalName} = false;
    }

    public function render()
    {
        return view('livewire.admin.transaction-chat-manager', [
            'transactionSteps' => $this->getTransactionSteps(),
        ]);
    }
}
