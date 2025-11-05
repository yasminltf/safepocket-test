<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Dispute;
use App\Models\Message;
use App\Models\User;
use App\Models\DisputeMessage;
use App\TransactionStatus;
use App\Traits\NotificationService;
use App\Traits\MessageHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use App\Models\Notification;
use App\Services\TransactionHistoryService;
use App\Services\TransactionHistoryMessageService;
use App\Mail\DisputeOpenedMail;
use Illuminate\Support\Facades\Mail;

class DisputeController extends Controller
{
    use NotificationService, MessageHelper;
    /**
     * Show the dispute chat page
     */
    public function show($transactionId)
    {
        $transaction = Transaction::with([
            'product',
            'buyer',
            'seller',
            'creator',
            'dispute.initiatedBy',
            'dispute.assignedAdmin'
        ])->findOrFail($transactionId);

        // Check if user is part of this transaction or is an admin
        $user = Auth::user();
        $isPartOfTransaction = $transaction->buyer_id === $user->id || $transaction->seller_id === $user->id;
        $isAdmin = in_array($user->email, ['skhammari@safepocket.eu', 'admin@safepocket.eu']); // Check admin emails

        if (!$isPartOfTransaction && !$isAdmin) {
            return redirect()->route('transaction.index')->with('error', 'Unauthorized access to dispute');
        }

        // Get dispute
        $dispute = $transaction->dispute;
        if (!$dispute) {
            return redirect()->route('transaction.show', $transaction->reference_code)->with('error', 'No dispute found for this transaction');
        }

        // Mark incoming messages as read for the current user (dispute context)
        Message::where(function($query) use ($transaction, $dispute, $user) {
            $query->where('transaction_id', $transaction->id)
                  ->where('dispute_id', $dispute->id)
                  ->where('sender_id', '!=', $user->id)
                  ->where(function ($q) {
                      $q->whereNull('is_read')->orWhere('is_read', false);
                  });
        })->update(['is_read' => true]);

        // Get dispute messages
        $messages = Message::where(function($query) use ($transaction, $dispute) {
            $query->where('transaction_id', $transaction->id)
                  ->where('dispute_id', $dispute->id);
        })
        ->with('sender')
        ->orderBy('created_at', 'asc')
        ->get()
        ->map(function ($message) use ($user) {
            $messageData = [
                'id' => $message->id,
                'content' => $message->content,
                'type' => $message->type,
                'sender_id' => $message->sender_id,
                'is_mine' => $message->sender_id === $user->id,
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
        });

        // Add transaction history as system messages
        $historyService = new TransactionHistoryMessageService();
        $historyMessages = $historyService->convertHistoryToSystemMessages($transaction, $user);

        // Merge and sort all messages by creation time
        $allMessages = collect($messages)->concat($historyMessages)
            ->sortBy('created_at')
            ->values()
            ->toArray();

        // Prepare chat data
        $otherParty = $transaction->buyer_id === $user->id ? $transaction->seller : $transaction->buyer;

        $chat = [
            'id' => $transaction->id,
            'transaction_id' => $transaction->id,
            'name' => $otherParty->name ?? 'Other Party',
            'role' => $transaction->buyer_id === $user->id ? 'Seller' : 'Buyer',
            'phone' => $otherParty->phone ?? 'N/A',
            'avatar' => $otherParty->avatar ?? 'https://i.pravatar.cc/150?img=1',
            'product' => $transaction->product->name,
            'price' => $transaction->product->price ?? $transaction->price,
            'status' => $transaction->status
        ];

        return Inertia::render('Chat/DisputeConversation', [
            'chat' => $chat,
            'messages' => $allMessages,
            'transaction' => $this->formatTransactionForFrontend($transaction),
            'dispute' => [
                'id' => $dispute->id,
                'reason' => $dispute->reason,
                'status' => $dispute->status,
                'initiated_by' => $dispute->initiatedBy->name,
                'initiated_by_id' => $dispute->initiated_by,
                'created_at' => $dispute->created_at->format('Y-m-d H:i:s'),
                'assigned_admin' => $dispute->assignedAdmin ? [
                    'id' => $dispute->assignedAdmin->id,
                    'name' => $dispute->assignedAdmin->name,
                ] : null,
            ],
            'isAdmin' => $isAdmin,
            'canCancelDispute' => $user->id === $dispute->initiated_by && $dispute->status === 'open',
        ]);
    }

    /**
     * Open a dispute for a transaction
     */
    public function open(Request $request, $referenceCode)
    {
        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $transaction = Transaction::where('reference_code', $referenceCode)->firstOrFail();
        $user = Auth::user();

        // Check if user is part of this transaction
        if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
            return $this->jsonMessage(Auth::user(), 'unauthorizedDisputeAccess', [], 403, false);
        }

        // Check if transaction is in a state where disputes can be opened
        $canOpenDispute = false;

        if ($transaction->transaction_type === 'service') {
            // For service transactions, can open dispute after both parties confirm until before client confirms service delivery
            $canOpenDispute = in_array($transaction->status, [
                \App\ServiceTransactionStatus::ACCEPTED->value,      // Maps to 'waiting_payment' (after both parties confirm)
                \App\ServiceTransactionStatus::IN_PROGRESS->value,   // Maps to 'in_progress' (service work in progress)
                \App\ServiceTransactionStatus::COMPLETED->value,     // Maps to 'service_completed' (service completed, waiting client confirmation)
            ]);
        } else {
            // For product transactions, can open dispute after both parties confirm until before buyer confirms receipt
            $canOpenDispute = in_array($transaction->status, [
                TransactionStatus::ACCEPTED->value,   // Maps to 'waiting_payment' (after both parties confirm)
                TransactionStatus::COMPLETED->value,  // Maps to 'waiting_shipping' (after payment confirmed)
                TransactionStatus::SHIPPED->value,    // Maps to 'shipped' (after shipping)
                TransactionStatus::DELIVERED->value,  // Maps to 'delivered' (after delivery but before buyer confirms receipt)
            ]);
        }

        if (!$canOpenDispute) {
            $messageKey = $transaction->transaction_type === 'service'
                ? 'disputesCanOnlyBeOpenedService'
                : 'disputesCanOnlyBeOpenedProduct';

            return $this->jsonMessage(Auth::user(), $messageKey, [], 400, false);
        }

        // Check if dispute already exists and is active (not cancelled)
        if ($transaction->dispute && ($transaction->dispute->status !== 'cancelled' && $transaction->dispute->status !== 'resolved')) {
            return $this->jsonMessage(Auth::user(), 'disputeAlreadyExists', [], 400, false);
        }

        try {
            DB::beginTransaction();

            // If there's a cancelled dispute, update it; otherwise create a new one
            if ($transaction->dispute && ($transaction->dispute->status === 'cancelled' || $transaction->dispute->status === 'resolved')) {
                $dispute = $transaction->dispute;
                $dispute->update([
                    'initiated_by' => $user->id,
                    'reason' => $request->reason,
                    'status' => 'open',
                    'resolved' => false,
                    'previous_status' => $transaction->status, // Store the current status as previous
                ]);
            } else {
                // Create the dispute
                $dispute = Dispute::create([
                    'transaction_id' => $transaction->id,
                    'initiated_by' => $user->id,
                    'reason' => $request->reason,
                    'status' => 'open',
                    'previous_status' => $transaction->status, // Store the previous status
                ]);
            }

            // Update transaction status to dispute
            $disputeStatus = $transaction->transaction_type === 'service'
                ? \App\ServiceTransactionStatus::DISPUTE->value
                : TransactionStatus::DISPUTE->value;
            $transaction->update(['status' => $disputeStatus]);

            // Record dispute opened in transaction history
            TransactionHistoryService::recordDisputeOpened($transaction, $request->reason, $user, $request);

            // No manual system message here; transaction history will be converted to a system message

            // Send notification to the other party about the new dispute
            $this->sendDisputeOpenedNotification($transaction, $user, $dispute);

            // Send notification to the user who opened the dispute
            $this->createDisputeOpenerNotification($user, $transaction, $dispute);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $this->getMessage(Auth::user(), 'disputeOpenedSuccessfully'),
                'dispute_id' => $dispute->id,
                'chat_url' => route('dispute.show', $transaction->id),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error opening dispute: ' . $e->getMessage());

            return $this->jsonMessage(Auth::user(), 'disputeError', [], 500, false);
        }
    }

    /**
     * Cancel a dispute (only by the person who opened it)
     */
    public function cancel($transactionId)
    {
        $transaction = Transaction::with('dispute')->findOrFail($transactionId);
        $user = Auth::user();

        $dispute = $transaction->dispute;
        if (!$dispute) {
            return $this->jsonMessage(Auth::user(), 'noDisputeFound', [], 404, false);
        }

        // Check if user is the one who opened the dispute
        if ($dispute->initiated_by !== $user->id) {
            return $this->jsonMessage(Auth::user(), 'onlyDisputeOpenerCanCancel', [], 403, false);
        }

        // Check if dispute can be cancelled
        if ($dispute->status !== 'open') {
            return $this->jsonMessage(Auth::user(), 'onlyOpenDisputesCanBeCancelled', [], 400, false);
        }

        try {
            DB::beginTransaction();

            // Cancel the dispute
            $dispute->cancel();

            // Restore transaction to its previous state
            $previousStatus = $dispute->previous_status;
            $transaction->update(['status' => $previousStatus]);

            // Record dispute cancelled in transaction history (user cancelled)
            TransactionHistoryService::recordDisputeCancelled($transaction, 'Dispute cancelled by user', $user, null);

            // No manual system message here; transaction history will be converted to a system message

            // Send notification to the other party about the cancelled dispute
            $this->sendDisputeCancelledNotification($transaction, $user, $dispute);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $this->getMessage(Auth::user(), 'disputeCancelledSuccessfully'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error cancelling dispute: ' . $e->getMessage());

            return $this->jsonMessage(Auth::user(), 'disputeCancelError', [], 500, false);
        }
    }

    /**
     * Send a message in dispute chat
     */
    public function sendMessage(Request $request, $transactionId)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $transaction = Transaction::with('dispute')->findOrFail($transactionId);
        $user = Auth::user();

        // Check authorization
        $isPartOfTransaction = $transaction->buyer_id === $user->id || $transaction->seller_id === $user->id;
        $isAdmin = $user->is_admin;

        if (!$isPartOfTransaction && !$isAdmin) {
            return $this->jsonMessage(Auth::user(), 'unauthorizedDisputeChat', [], 403, false);
        }

        $dispute = $transaction->dispute;
        if (!$dispute) {
            return response()->json([
                'success' => false,
                'message' => 'No dispute found for this transaction.'
            ], 404);
        }

        try {
            // Check if this is the first admin message in this dispute
            $isFirstAdminMessage = false;
            if ($isAdmin) {
                $existingAdminMessages = Message::where('dispute_id', $dispute->id)
                    ->where('is_admin_message', true)
                    ->where('sender_id', $user->id)
                    ->count();

                if ($existingAdminMessages === 0) {
                    $isFirstAdminMessage = true;
                }
            }

            $message = Message::create([
                'transaction_id' => $transaction->id,
                'dispute_id' => $dispute->id,
                'sender_id' => $user->id,
                'content' => $request->content,
                'type' => 'message',
                'is_admin_message' => $isAdmin,
            ]);

            // If this is the first admin message, create a system message
            if ($isFirstAdminMessage) {
                Message::create([
                    'transaction_id' => $transaction->id,
                    'dispute_id' => $dispute->id,
                    'sender_id' => $user->id,
                    'content' => "dispute.adminJoined",
                    'type' => 'system',
                    'is_admin_message' => false,
                    'metadata' => json_encode([
                        'title' => 'dispute.adminJoined',
                        'event' => 'admin_joined',
                        'admin_id' => $user->id,
                        'admin_name' => $user->name,
                        'is_localized' => true
                    ]),
                ]);
            }

            // Send notification to the other party (not the sender)
            if (!$isAdmin) {
                $this->sendDisputeMessageNotification($transaction, $user, $message);
            }

            return response()->json([
                'success' => true,
                'message' => $message->load('sender'),
            ]);

        } catch (\Exception $e) {
            Log::error('Error sending dispute message: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while sending the message.'
            ], 500);
        }
    }

    /**
     * Send files in dispute chat
     */
    public function sendFiles(Request $request, $transactionId)
    {
        $transaction = Transaction::with('dispute')->findOrFail($transactionId);
        $user = Auth::user();

        // Check authorization
        $isPartOfTransaction = $transaction->buyer_id === $user->id || $transaction->seller_id === $user->id;
        $isAdmin = $user->is_admin;

        if (!$isPartOfTransaction && !$isAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to dispute chat.'
            ], 403);
        }

        $dispute = $transaction->dispute;
        if (!$dispute) {
            return response()->json([
                'success' => false,
                'message' => 'No dispute found for this transaction.'
            ], 404);
        }

        // Validate request
        $request->validate([
            'files.*' => 'required|file|max:5120|mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt'
        ]);

        try {
            DB::beginTransaction();

            $uploadedFiles = [];
            $filePaths = [];

            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    // Generate unique filename to prevent conflicts (same as regular chat)
                    $originalName = $file->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
                    $uniqueName = $nameWithoutExt . '_' . time() . '_' . uniqid() . '.' . $extension;

                    // Store file in unified chat directory (same as regular chat)
                    $transactionDirectory = 'chat-files/transaction-' . $transaction->id;
                    $path = $file->storeAs($transactionDirectory, $uniqueName, 'hetzner');

                    $uploadedFiles[] = [
                        'name' => $originalName, // Keep original name for display
                        'path' => $path,
                        'size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                    ];

                    $filePaths[] = $path;
                }
            }

            // Create message with files
            $filesData = json_encode($uploadedFiles);
            $fileCount = count($uploadedFiles);
            $filesList = implode(', ', array_column($uploadedFiles, 'name'));

            $message = Message::create([
                'transaction_id' => $transaction->id,
                'dispute_id' => $dispute->id,
                'sender_id' => $user->id,
                'content' => "Sent {$fileCount} file(s): {$filesList}",
                'type' => 'files',
                'is_admin_message' => $isAdmin,
                'metadata' => $filesData,
            ]);

            // Send notification to the other party
            if (!$isAdmin) {
                $this->sendDisputeMessageNotification($transaction, $user, $message);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id,
                    'content' => $message->content,
                    'type' => $message->type,
                    'sender_id' => $message->sender_id,
                    'is_mine' => true,
                    'is_admin_message' => $isAdmin,
                    'created_at' => $message->created_at,
                    'time' => $message->created_at->format('H:i'),
                    'metadata' => $uploadedFiles,
                    'files' => $uploadedFiles
                ],
                'files' => $uploadedFiles
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error sending dispute files: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while sending the files.'
            ], 500);
        }
    }

    /**
     * Get dispute messages
     */
    public function getMessages($transactionId)
    {
        $transaction = Transaction::with('dispute')->findOrFail($transactionId);
        $user = Auth::user();

        // Check authorization
        $isPartOfTransaction = $transaction->buyer_id === $user->id || $transaction->seller_id === $user->id;
        $isAdmin = $user->is_admin;

        if (!$isPartOfTransaction && !$isAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to dispute chat.'
            ], 403);
        }

        $dispute = $transaction->dispute;
        if (!$dispute) {
            return response()->json([
                'success' => false,
                'message' => 'No dispute found.'
            ], 404);
        }

        // Mark incoming messages as read for the current user on polling
        Message::where('dispute_id', $dispute->id)
            ->where('sender_id', '!=', $user->id)
            ->where(function ($q) {
                $q->whereNull('is_read')->orWhere('is_read', false);
            })
            ->update(['is_read' => true]);

        $messages = Message::where('dispute_id', $dispute->id)
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($message) use ($user) {
                $messageData = [
                    'id' => $message->id,
                    'content' => $message->content,
                    'type' => $message->type,
                    'sender_id' => $message->sender_id,
                    'is_mine' => $message->sender_id === $user->id,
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
            });

        // Add transaction history as system messages
        $historyService = new TransactionHistoryMessageService();
        $historyMessages = $historyService->convertHistoryToSystemMessages($transaction, $user);

        // Merge and sort all messages by creation time
        $allMessages = collect($messages)->concat($historyMessages)
            ->sortBy('created_at')
            ->values()
            ->toArray();

        return response()->json([
            'success' => true,
            'messages' => $allMessages,
        ]);
    }

    /**
     * Send notification for dispute message
     */
    private function sendDisputeMessageNotification(Transaction $transaction, User $sender, Message $message): void
    {
        // Get the recipient (the other party in the transaction)
        $recipient = $transaction->buyer_id === $sender->id ? $transaction->seller : $transaction->buyer;

        // Don't send notification if recipient is the same as sender (shouldn't happen, but safety check)
        if ($recipient->id === $sender->id) {
            return;
        }

        // Truncate message for notification
        $truncatedMessage = $this->truncateMessage($message->content, 50);

        // Create notification metadata
        $metadata = [
            'sender_id' => $sender->id,
            'sender_name' => $sender->name(),
            'sender_avatar' => $sender->avatar,
            'message' => $truncatedMessage,
            'full_message' => $message->content,
            'conversation_id' => $transaction->id,
            'transaction_id' => $transaction->id,
            'transaction_reference' => $transaction->reference_code,
            'product_name' => $transaction->product->title ?? 'Product',
            'message_id' => $message->id,
            'message_time' => $message->created_at->format('H:i'),
            'is_dispute' => true,
        ];

        // Create and send the notification
        $this->createDisputeMessageNotification($recipient, $metadata);
    }

    /**
     * Send notification for dispute opened
     */
    private function sendDisputeOpenedNotification(Transaction $transaction, User $sender, Dispute $dispute): void
    {
        // Get the recipient (the other party in the transaction)
        $recipient = $transaction->buyer_id === $sender->id ? $transaction->seller : $transaction->buyer;

        // Don't send notification if recipient is the same as sender (shouldn't happen, but safety check)
        if ($recipient->id === $sender->id) {
            return;
        }

        // Create notification metadata
        $metadata = [
            'sender_id' => $sender->id,
            'sender_name' => $sender->name(),
            'sender_avatar' => $sender->avatar,
            'reason' => $dispute->reason,
            'conversation_id' => $transaction->id,
            'transaction_id' => $transaction->id,
            'transaction_reference' => $transaction->reference_code,
            'product_name' => $transaction->product->title ?? 'Product',
            'dispute_id' => $dispute->id,
            'dispute_time' => $dispute->created_at->format('H:i'),
            'is_dispute' => true,
        ];

        // Create and send the in-app notification
        $this->createDisputeOpenedNotification($recipient, $metadata);

        // Send email notification
        try {
            Mail::to($recipient->email)->send(new DisputeOpenedMail($recipient, $dispute, $transaction, $sender));
            Log::info('Dispute opened email sent successfully', [
                'recipient_id' => $recipient->id,
                'dispute_id' => $dispute->id,
                'transaction_id' => $transaction->id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send dispute opened email', [
                'recipient_id' => $recipient->id,
                'dispute_id' => $dispute->id,
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send notification for dispute cancelled
     */
    private function sendDisputeCancelledNotification(Transaction $transaction, User $sender, Dispute $dispute): void
    {
        // Get the recipient (the other party in the transaction)
        $recipient = $transaction->buyer_id === $sender->id ? $transaction->seller : $transaction->buyer;

        // Don't send notification if recipient is the same as sender (shouldn't happen, but safety check)
        if ($recipient->id === $sender->id) {
            return;
        }

        // Create notification metadata
        $metadata = [
            'sender_id' => $sender->id,
            'sender_name' => $sender->name(),
            'sender_avatar' => $sender->avatar,
            'reason' => $dispute->reason,
            'conversation_id' => $transaction->id,
            'transaction_id' => $transaction->id,
            'transaction_reference' => $transaction->reference_code,
            'product_name' => $transaction->product->title ?? 'Product',
            'dispute_id' => $dispute->id,
            'dispute_time' => $dispute->created_at->format('H:i'),
            'is_dispute' => true,
        ];

        // Create and send the notification
        $this->createDisputeCancelledNotification($recipient, $metadata);
    }

    /**
     * Truncate message for notification
     */
    private function truncateMessage($message, $length = 35)
    {
        if (strlen($message) <= $length) {
            return $message;
        }

        return substr($message, 0, $length) . '...';
    }

    /**
     * Create a dispute message notification
     */
    private function createDisputeMessageNotification(User $user, array $metadata = []): void
    {
        $senderName = $metadata['sender_name'] ?? 'User';
        $message = $metadata['message'] ?? 'You have a new dispute message.';
        $productName = $metadata['product_name'] ?? 'Product';

        $this->createNotification($user, [
            'type' => Notification::TYPE_DISPUTE_MESSAGE,
            'title' => "New dispute message from {$senderName}",
            'message' => "{$message} - {$productName}",
            'icon' => 'warning-2',
            'action_buttons' => [
                [
                    'text' => 'View Dispute',
                    'action' => 'navigate',
                    'route' => 'dispute.show',
                    'params' => ['transactionId' => $metadata['conversation_id'] ?? null],
                    'style' => 'primary'
                ]
            ],
            'metadata' => $metadata
        ]);
    }

    /**
     * Create a dispute opened notification
     */
    private function createDisputeOpenedNotification(User $user, array $metadata = []): void
    {
        $senderName = $metadata['sender_name'] ?? 'User';
        $reason = $metadata['reason'] ?? 'No reason specified.';
        $productName = $metadata['product_name'] ?? 'Product';

        $this->createNotification($user, [
            'type' => Notification::TYPE_DISPUTE_OPENED,
            'title' => "New dispute opened by {$senderName}",
            'message' => "{$reason} - {$productName}",
            'icon' => 'warning-2',
            'action_buttons' => [
                [
                    'text' => 'View Dispute',
                    'action' => 'navigate',
                    'route' => 'dispute.show',
                    'params' => ['transactionId' => $metadata['conversation_id'] ?? null],
                    'style' => 'primary'
                ]
            ],
            'metadata' => $metadata
        ]);
    }

    /**
     * Create a dispute cancelled notification
     */
    private function createDisputeCancelledNotification(User $user, array $metadata = []): void
    {
        $senderName = $metadata['sender_name'] ?? 'User';
        $reason = $metadata['reason'] ?? 'No reason specified.';
        $productName = $metadata['product_name'] ?? 'Product';

        $this->createNotification($user, [
            'type' => Notification::TYPE_DISPUTE_CANCELLED,
            'title' => "Dispute cancelled by {$senderName}",
            'message' => "{$reason} - {$productName}",
            'icon' => 'warning-2',
            'action_buttons' => [
                [
                    'text' => 'View Dispute',
                    'action' => 'navigate',
                    'route' => 'dispute.show',
                    'params' => ['transactionId' => $metadata['conversation_id'] ?? null],
                    'style' => 'primary'
                ]
            ],
            'metadata' => $metadata
        ]);
    }

    /**
     * Format transaction data for frontend
     */
    private function formatTransactionForFrontend($transaction)
    {
        return [
            'id' => $transaction->id,
            'reference_code' => $transaction->reference_code,
            'status' => $this->mapTransactionStatus($transaction->status),
            'type' => $transaction->type,
            'buyer_id' => $transaction->buyer_id,
            'seller_id' => $transaction->seller_id,
            'created_by_user_id' => $transaction->created_by_user_id,
            'currentUserId' => Auth::id(),
            'buyer' => $transaction->buyer ? [
                'id' => $transaction->buyer->id,
                'name' => $transaction->buyer->name,
                'avatar' => $transaction->buyer->avatar,
                'phone' => $transaction->buyer->phone,
                'isMe' => $transaction->buyer_id === Auth::id(),
            ] : null,
            'seller' => $transaction->seller ? [
                'id' => $transaction->seller->id,
                'name' => $transaction->seller->name,
                'avatar' => $transaction->seller->avatar,
                'phone' => $transaction->seller->phone,
                'isMe' => $transaction->seller_id === Auth::id(),
            ] : null,
            'creator' => [
                'isMe' => $transaction->created_by_user_id === Auth::id(),
            ],
            'product' => [
                'name' => $transaction->product->name,
                'price' => $transaction->product->price ?? $transaction->price,
                'category' => $transaction->product->category->name ?? 'N/A',
                'condition' => $transaction->product->condition ?? 'N/A',
                'url' => $transaction->product->url ?? 'N/A',
                'description' => $transaction->product->description ?? '',
            ],
            'price' => $transaction->product->price ?? $transaction->price,
            'created_at' => $transaction->created_at->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Map transaction status from database value to frontend string
     */
    private function mapTransactionStatus($status)
    {
        switch ($status) {
            case TransactionStatus::PENDING->value:
                return 'pending_join';
            case TransactionStatus::WAITING_CONFIRMATION->value:
                return 'waiting_confirmation';
            case TransactionStatus::ACCEPTED->value:
                return 'waiting_payment';
            case TransactionStatus::COMPLETED->value:
                return 'waiting_shipping';
            case TransactionStatus::SHIPPED->value:
                return 'shipped';
            case TransactionStatus::DELIVERED->value:
                return 'delivered';
            case TransactionStatus::DISPUTE->value:
                return 'dispute';
            default:
                return 'pending_join';
        }
    }

    /**
     * Get dispute message templates for a specific transaction type and user role
     */
    public function getDisputeMessageTemplates(Request $request, $referenceCode)
    {
        $transaction = Transaction::where('reference_code', $referenceCode)->firstOrFail();
        $user = Auth::user();

        // Check if user is part of this transaction
        if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view dispute messages for this transaction.'
            ], 403);
        }

        // Determine transaction type
        $transactionType = $transaction->transaction_type === 'service' ||
            ($transaction->product && $transaction->product->type === 'service')
            ? 'service'
            : 'product';

        // Determine user role
        $userRole = $transaction->buyer_id === $user->id
            ? ($transactionType === 'service' ? 'client' : 'buyer')
            : ($transactionType === 'service' ? 'service_provider' : 'seller');

        // Get user's locale
        $userLocale = $user->locale ?? app()->getLocale();

        // Get messages for this transaction type and user role with translations
        $messages = DisputeMessage::getForTransactionAndRole($transactionType, $userRole)
            ->with(['translations' => function ($query) use ($userLocale) {
                $query->whereHas('language', function ($q) use ($userLocale) {
                    $q->where('key', $userLocale)->where('active', true);
                });
            }])
            ->get()
            ->map(function ($message) use ($userLocale) {
                // Get the translation for the user's locale, fallback to default title/content
                $translation = $message->translations->first();

                return [
                    'id' => $message->id,
                    'title' => $translation ? $translation->title : $message->title,
                    'content' => $translation ? $translation->content : $message->content,
                ];
            });

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }
}
