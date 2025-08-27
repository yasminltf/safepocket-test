<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Dispute;
use App\Models\Transaction;
use App\Models\Message;
use App\Models\User;
use App\Models\Notification;
use App\TransactionStatus;
use App\Services\TransactionHistoryService;
use App\Mail\AdminJoinedDisputeMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;

class DisputeChatManager extends Component
{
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
        $this->loadMessages();
        $this->assignToCurrentAdmin();
    }

    public function loadMessages()
    {
        $this->messages = Message::where('dispute_id', $this->dispute->id)
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'content' => $message->content,
                    'type' => $message->type,
                    'sender_id' => $message->sender_id,
                    'sender_name' => $message->sender?->name() ?? 'System',
                    'is_admin_message' => $message->is_admin_message,
                    'created_at' => $message->created_at,
                    'time' => $message->created_at->format('H:i'),
                    'metadata' => $message->metadata,
                ];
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
            $this->createSystemMessage("Admin {$admin->name()} has joined the dispute chat.");
            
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
        $this->validate([
            'refundAmount' => 'required|numeric|min:0',
            'refundReason' => 'required|string|max:1000'
        ]);

        try {
            DB::transaction(function () {
                // Update transaction status
                $this->transaction->update([
                    'status' => TransactionStatus::REFUNDED->value
                ]);

                // Update dispute
                $this->dispute->update([
                    'status' => 'resolved',
                    'resolution' => "Refund processed by admin. Amount: €{$this->refundAmount}. Reason: {$this->refundReason}",
                ]);

                // Record in transaction history
                TransactionHistoryService::recordRefunded(
                    $this->transaction,
                    "Admin refund: €{$this->refundAmount}. Reason: {$this->refundReason}",
                    Auth::user(),
                    request()
                );

                // Send system message
                $this->createSystemMessage("Refund of €{$this->refundAmount} has been processed by admin. Reason: {$this->refundReason}");
            });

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
        $this->validate(['completionNotes' => 'nullable|string|max:1000']);

        try {
            DB::transaction(function () {
                // Update transaction status to delivered (final status)
                $this->transaction->update([
                    'status' => TransactionStatus::DELIVERED->value
                ]);

                // Update dispute
                $this->dispute->update([
                    'status' => 'resolved',
                    'resolution' => 'Transaction marked as complete by admin. ' . ($this->completionNotes ? "Notes: {$this->completionNotes}" : ''),
                ]);

                // Record in transaction history
                TransactionHistoryService::record(
                    $this->transaction,
                    'completed_by_admin',
                    'Transaction marked complete by admin: ' . ($this->completionNotes ?: 'No additional notes'),
                    ['admin_notes' => $this->completionNotes],
                    Auth::user(),
                    request()
                );

                // Send system message
                $message = "Transaction has been marked as complete by admin.";
                if ($this->completionNotes) {
                    $message .= " Notes: {$this->completionNotes}";
                }
                $this->createSystemMessage($message);
            });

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

                // Record in transaction history
                TransactionHistoryService::record(
                    $this->transaction,
                    'dispute_closed_by_admin',
                    'Dispute closed by admin: ' . $this->closeDisputeReason,
                    ['admin_reason' => $this->closeDisputeReason],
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
            // Create in-app notification
            Notification::create([
                'user_id' => $user->id,
                'type' => 'dispute_admin_message',
                'title' => 'New Admin Message in Dispute',
                'message' => "Admin {$admin->name()} sent a message in dispute #{$this->dispute->id}",
                'data' => [
                    'dispute_id' => $this->dispute->id,
                    'transaction_id' => $this->transaction->id,
                    'admin_name' => $admin->name(),
                    'message_preview' => substr($message->content, 0, 100),
                ],
                'read' => false,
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
                'title' => 'Admin Joined Your Dispute',
                'message' => "Admin {$admin->name()} has joined dispute #{$this->dispute->id} and will help resolve the issue",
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
                'title' => 'Dispute Closed by Admin',
                'message' => "Your dispute #{$this->dispute->id} has been closed by admin {$admin->name()}",
                'data' => [
                    'dispute_id' => $this->dispute->id,
                    'transaction_id' => $this->transaction->id,
                    'admin_name' => $admin->name(),
                    'reason' => $this->closeDisputeReason,
                ],
                'read' => false,
            ]);
        }
    }

    public function getTransactionSteps()
    {
        $status = $this->transaction->status;
        
        return [
            [
                'name' => 'Transaction Created',
                'description' => 'Transaction was created and is waiting for confirmation',
                'completed' => in_array($status, [1, 2, 5, 6, 7, 9, 10]),
                'pending' => $status == 0,
                'icon' => 'plus-circle'
            ],
            [
                'name' => 'Both Parties Confirmed',
                'description' => 'Both buyer and seller have confirmed the transaction',
                'completed' => in_array($status, [2, 5, 6, 7, 9, 10]),
                'pending' => $status == 1,
                'icon' => 'check-circle'
            ],
            [
                'name' => 'Payment Completed',
                'description' => 'Buyer has made the payment',
                'completed' => in_array($status, [5, 6, 7, 9, 10]),
                'pending' => $status == 2,
                'icon' => 'credit-card'
            ],
            [
                'name' => 'Product Shipped',
                'description' => 'Seller has shipped the product',
                'completed' => in_array($status, [6, 7, 9, 10]),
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
            ]
        ];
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
