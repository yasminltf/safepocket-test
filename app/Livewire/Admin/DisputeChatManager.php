<?php

namespace App\Livewire\Admin;

use App\Traits\NotificationService;
use Livewire\Component;
use App\Models\Dispute;
use App\Models\Transaction;
use App\Models\Message;
use App\Models\User;
use App\Models\Notification;
use App\Models\WalletTransaction;
use App\TransactionStatus;
use App\Services\TransactionHistoryService;
use App\Services\CommissionService;
use App\Mail\AdminJoinedDisputeMail;
use App\Mail\DisputeClosedMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;

class DisputeChatManager extends Component
{
    use NotificationService;

    public Dispute $dispute;
    public Transaction $transaction;
    public $messages = [];

    #[Validate('required|string|max:1000')]
    public $newMessage = '';

    public $showTransactionActions = false;
    public $adminNotes = '';

    // Modal states
    public $showCancelModal = false;
    public $showRefundModal = false;
    public $showCompleteModal = false;
    public $showCloseDisputeModal = false;

    // Modal form data
    public $cancelReason = '';
    public $refundAmount = '';
    public $refundReason = '';
    public $completionNotes = '';
    public $closeDisputeReason = '';

    // Payment status
    public $buyerHasPaid = false;
    public $buyerPaymentAmount = 0;

    public function mount($disputeId)
    {
        $this->dispute = Dispute::with([
            'transaction.product',
            'transaction.buyer',
            'transaction.seller',
            'transaction.creator',
            'initiatedBy',
            'assignedAdmin'
        ])->findOrFail($disputeId);

        $this->transaction = $this->dispute->transaction;
        $this->adminNotes = $this->dispute->admin_notes ?? '';
        $this->checkBuyerPaymentStatus();
        $this->loadMessages();
        $this->assignToCurrentAdmin();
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
        $this->messages = Message::where('dispute_id', $this->dispute->id)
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

    public function assignToCurrentAdmin()
    {
        $admin = Auth::user();
        if (!$this->dispute->assigned_admin_id) {
            $this->dispute->update(['assigned_admin_id' => $admin->id]);
            $this->dispute->refresh();

            // Send system message
            $this->createSystemMessage("SafePocket Agent has joined the chat to assist with dispute resolution.");

            // Send email notifications to both parties
            $this->sendAdminJoinedEmails($admin);

            // Send app notifications to both parties
            $this->sendAdminJoinedNotifications($admin);
        }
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
                'dispute_id' => $this->dispute->id,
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
        $this->dispute->update(['admin_notes' => $this->adminNotes]);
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

                // Update dispute
                $this->dispute->update([
                    'status' => 'resolved',
                    'resolution' => 'Transaction cancelled by admin: ' . $this->cancelReason,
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

                // Update dispute status
                $this->dispute->update([
                    'status' => 'resolved',
                    'resolution' => "Refund processed by admin: €{$refundAmount}. Reason: {$this->refundReason}",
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

                // Update dispute status
                $this->dispute->update([
                    'status' => 'resolved',
                    'resolution' => 'Transaction marked as complete by admin. ' . ($this->completionNotes ? "Notes: {$this->completionNotes}" : ''),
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

    public function openCloseDisputeModal()
    {
        $this->showCloseDisputeModal = true;
        $this->closeDisputeReason = '';
    }

    public function closeDispute()
    {
        $this->validate(['closeDisputeReason' => 'required|string|max:1000']);

        try {
            DB::transaction(function () {
                // Update dispute status
                $this->dispute->update([
                    'status' => 'resolved',
                    'resolution' => 'Dispute closed by admin: ' . $this->closeDisputeReason,
                ]);

                // Restore transaction to its previous status before dispute
                if ($this->dispute->previous_status !== null) {
                    $this->transaction->update([
                        'status' => $this->dispute->previous_status
                    ]);
                }

                // Record in transaction history as dispute resolved (admin)
                TransactionHistoryService::recordDisputeResolved(
                    $this->transaction,
                    'Dispute closed by admin: ' . $this->closeDisputeReason,
                    Auth::user(),
                    request()
                );

                // Send system message
                $this->createSystemMessage("Dispute has been closed by admin. Reason: {$this->closeDisputeReason}");
            });

            // Send notifications to both parties
            $this->sendDisputeClosedNotifications();

            $this->showCloseDisputeModal = false;
            session()->flash('message', 'Dispute closed successfully.');
            $this->loadMessages();
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to close dispute: ' . $e->getMessage());
        }
    }

    protected function createSystemMessage($content)
    {
        Message::create([
            'transaction_id' => $this->transaction->id,
            'dispute_id' => $this->dispute->id,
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

        // Debug: Log recipient count to ensure both parties are included
        Log::info("Sending admin message notifications to {$recipients->count()} recipients", [
            'dispute_id' => $this->dispute->id,
            'recipients' => $recipients->pluck('id')->toArray()
        ]);

        foreach ($recipients as $user) {
            // Create in-app notification with action button
            Notification::create([
                'user_id' => $user->id,
                'type' => 'dispute_admin_message',
                'title' => $this->getNotificationTranslation($user, 'disputeAdminMessage.title'),
                'message' => $this->getNotificationTranslation($user,'disputeAdminMessage.message', [
                    'adminName' => $admin->name(),
                    'disputeId' => $this->dispute->id
                ]),
                'icon' => 'warning-2',
                'action_buttons' => [
                    [
                        'text' => 'View Dispute',
                        'action' => 'navigate',
                        'route' => 'dispute.show',
                        'params' => ['transactionId' => $this->transaction->id],
                        'style' => 'primary'
                    ]
                ],
                'metadata' => [
                    'dispute_id' => $this->dispute->id,
                    'transaction_id' => $this->transaction->id,
                    'admin_name' => $admin->name(),
                    'message_preview' => substr($message->content, 0, 100),
                    'is_dispute' => true,
                ],
                'read_at' => null,
            ]);
        }
    }

    protected function sendAdminJoinedEmails($admin)
    {
        $recipients = collect([$this->transaction->buyer, $this->transaction->seller])
            ->filter() // Remove null values
            ->unique('id'); // Ensure no duplicates

        foreach ($recipients as $user) {
            try {
                Mail::to($user->email)->send(new AdminJoinedDisputeMail(
                    $user,
                    $this->dispute,
                    $this->transaction,
                    $admin
                ));
            } catch (\Exception $e) {
                Log::error('Failed to send admin joined email: ' . $e->getMessage());
            }
        }
    }

    protected function sendAdminJoinedNotifications($admin)
    {
        $recipients = collect([$this->transaction->buyer, $this->transaction->seller])
            ->filter() // Remove null values
            ->unique('id'); // Ensure no duplicates

        // Debug: Log recipient count to ensure both parties are included for admin joined notifications
        Log::info("Sending admin joined notifications to {$recipients->count()} recipients", [
            'dispute_id' => $this->dispute->id,
            'recipients' => $recipients->pluck('id')->toArray()
        ]);

        foreach ($recipients as $user) {
            // Create in-app notification
            Notification::create([
                'user_id' => $user->id,
                'type' => 'dispute_admin_joined',
                'title' => $this->getNotificationTranslation($user,'disputeAdminJoined.title'),
                'message' => $this->getNotificationTranslation($user,'disputeAdminJoined.message', [
                    'disputeId' => $this->dispute->id
                ]),
                'data' => [
                    'dispute_id' => $this->dispute->id,
                    'transaction_id' => $this->transaction->id,
                    'admin_name' => $admin->name(),
                ],
                'read' => false,
            ]);
        }
    }

    protected function sendDisputeClosedNotifications()
    {
        $admin = Auth::user();
        $recipients = collect([$this->transaction->buyer, $this->transaction->seller])
            ->filter() // Remove null values
            ->unique('id'); // Ensure no duplicates

        // Debug: Log recipient count to ensure both parties are included for dispute closed notifications
        Log::info("Sending dispute closed notifications to {$recipients->count()} recipients", [
            'dispute_id' => $this->dispute->id,
            'recipients' => $recipients->pluck('id')->toArray()
        ]);

        foreach ($recipients as $user) {
            // Create in-app notification
            Notification::create([
                'user_id' => $user->id,
                'type' => 'dispute_closed_by_admin',
                'title' => $this->getNotificationTranslation($user, 'disputeClosedByAdmin.title'),
                'message' => $this->getNotificationTranslation($user, 'disputeClosedByAdmin.message', [
                    'disputeId' => $this->dispute->id,
                    'adminName' => $admin->name()
                ]),
                'data' => [
                    'dispute_id' => $this->dispute->id,
                    'transaction_id' => $this->transaction->id,
                    'admin_name' => $admin->name(),
                    'reason' => $this->closeDisputeReason,
                ],
                'read' => false,
            ]);

            // Send email notification
            try {
                Mail::to($user->email)->send(new DisputeClosedMail(
                    $user,
                    $this->dispute,
                    $this->transaction,
                    $admin,
                    $this->closeDisputeReason
                ));
                Log::info('Dispute closed email sent successfully', [
                    'recipient_id' => $user->id,
                    'dispute_id' => $this->dispute->id,
                    'transaction_id' => $this->transaction->id
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send dispute closed email', [
                    'recipient_id' => $user->id,
                    'dispute_id' => $this->dispute->id,
                    'transaction_id' => $this->transaction->id,
                    'error' => $e->getMessage()
                ]);
            }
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
            'title' => $this->getNotificationTranslation($buyer, 'refundProcessed.title'),
            'message' => $this->getNotificationTranslation($buyer, 'refundProcessed.message', [
                'refundAmount' => number_format($refundAmount, 2),
                'referenceCode' => $this->transaction->reference_code
            ]),
            'data' => [
                'transaction_id' => $this->transaction->id,
                'dispute_id' => $this->dispute->id,
                'refund_amount' => $refundAmount,
                'admin_name' => $admin->name(),
                'reason' => $this->refundReason,
            ],
            'read' => false,
        ]);

        // Send email notification to buyer
        try {
            Mail::to($buyer->email)->send(new \App\Mail\TransactionRefundMail(
                $this->transaction,
                $buyer,
                $admin,
                $refundAmount,
                $this->refundReason
            ));
        } catch (\Exception $e) {
            Log::error('Failed to send refund email', [
                'buyer_id' => $buyer->id,
                'transaction_id' => $this->transaction->id,
                'error' => $e->getMessage()
            ]);
        }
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
            'message' => $this->getNotificationTranslation($seller, 'transactionCompletedByAdmin.message', [
                'referenceCode' => $this->transaction->reference_code,
                'payoutAmount' => number_format($sellerAmount, 2)
            ]),
            'data' => [
                'transaction_id' => $this->transaction->id,
                'dispute_id' => $this->dispute->id,
                'payout_amount' => $sellerAmount,
                'admin_name' => $admin->name(),
                'notes' => $this->completionNotes,
            ],
            'read' => false,
        ]);

        // Send email notification to seller
        try {
            Mail::to($seller->email)->send(new \App\Mail\TransactionCompletedByAdminMail(
                $this->transaction,
                $seller,
                $admin,
                $sellerAmount,
                $this->completionNotes
            ));
        } catch (\Exception $e) {
            Log::error('Failed to send transaction completion email', [
                'seller_id' => $seller->id,
                'transaction_id' => $this->transaction->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function getTransactionSteps()
    {
        // If dispute is open, show transaction status from before the dispute was opened
        // If dispute is resolved/closed, show the real current transaction status
        if ($this->dispute->isOpen()) {
            $status = $this->dispute->previous_status;
        } else {
            $status = $this->transaction->status;
        }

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
        return view('livewire.admin.dispute-chat-manager', [
            'transactionSteps' => $this->getTransactionSteps(),
        ]);
    }
}
