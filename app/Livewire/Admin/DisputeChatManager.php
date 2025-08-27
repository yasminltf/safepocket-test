<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Dispute;
use App\Models\Transaction;
use App\Models\Message;
use App\Models\User;
use App\TransactionStatus;
use App\Services\TransactionHistoryService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
    public $showEditModal = false;

    // Modal form data
    public $cancelReason = '';
    public $refundAmount = '';
    public $refundReason = '';
    public $completionNotes = '';
    public $editData = [];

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

    public function openEditModal()
    {
        $this->showEditModal = true;
        $this->editData = [
            'buyer_id' => $this->transaction->buyer_id,
            'seller_id' => $this->transaction->seller_id,
            'delivery_address' => $this->transaction->delivery_address,
            'shipping_company_id' => $this->transaction->shipping_company_id,
            'shipping_cost_on' => $this->transaction->shipping_cost_on,
            'tracking_number' => $this->transaction->tracking_number,
        ];
    }

    public function updateTransaction()
    {
        $this->validate([
            'editData.buyer_id' => 'required|exists:users,id',
            'editData.seller_id' => 'required|exists:users,id|different:editData.buyer_id',
            'editData.delivery_address' => 'nullable|string',
            'editData.shipping_company_id' => 'nullable|exists:shipping_companies,id',
            'editData.shipping_cost_on' => 'nullable|in:buyer,seller',
            'editData.tracking_number' => 'nullable|string|max:255',
        ]);

        try {
            $changes = [];
            $originalData = $this->transaction->toArray();

            $this->transaction->update($this->editData);

            // Track what changed
            foreach ($this->editData as $key => $newValue) {
                $oldValue = $originalData[$key] ?? null;
                if ($oldValue != $newValue) {
                    $changes[] = ucfirst(str_replace('_', ' ', $key)) . ": {$oldValue} → {$newValue}";
                }
            }

            if (!empty($changes)) {
                // Record in transaction history
                TransactionHistoryService::recordEdited(
                    $this->transaction,
                    $changes,
                    Auth::user(),
                    request()
                );

                // Send system message
                $this->createSystemMessage("Transaction details updated by admin. Changes: " . implode(', ', $changes));
            }

            $this->showEditModal = false;
            session()->flash('message', 'Transaction updated successfully.');
            $this->loadMessages();
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update transaction: ' . $e->getMessage());
        }
    }

    protected function createSystemMessage($content)
    {
        Message::create([
            'transaction_id' => $this->transaction->id,
            'dispute_id' => $this->dispute->id,
            'sender_id' => null, // System message
            'content' => $content,
            'type' => 'system',
            'is_admin_message' => true,
        ]);
    }

    protected function notifyUsers($message)
    {
        // Here you would implement notifications to the buyer and seller
        // This could be email notifications, push notifications, etc.
        // For now, we'll just create a simple notification in the system
    }

    public function closeModal($modalName)
    {
        $this->{$modalName} = false;
    }

    public function render()
    {
        return view('livewire.admin.dispute-chat-manager', [
            'users' => User::select('id', 'first_name', 'last_name', 'email')->get(),
            'shippingCompanies' => \App\Models\ShippingCompany::all(),
        ]);
    }
}
