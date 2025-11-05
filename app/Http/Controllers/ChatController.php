<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Transaction;
use App\Models\Message;
use App\Models\User;
use App\Models\Dispute;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\TransactionStatus;
use App\Traits\NotificationService;
use App\Traits\MessageHelper;
use App\Services\TransactionHistoryMessageService;

class ChatController extends Controller
{
    use NotificationService, MessageHelper;
    public function index()
    {
        $user = Auth::user();
        
        // Get all active transactions where user is either buyer or seller
        $transactions = Transaction::where(function ($query) use ($user) {
            $query->where('buyer_id', $user->id)
                  ->orWhere('seller_id', $user->id);
        })
        ->where('status', '!=', 'pending_join') // Exclude pending join transactions
        ->where(function ($query) {
            $query->whereHas('messages') // Regular transactions with messages
                  ->orWhereHas('dispute'); // Or transactions with disputes
        })
        ->with([
            'buyer.phoneVerification',
            'seller.phoneVerification',
            'product.category',
            'dispute',
            'messages' => function ($query) {
                $query->latest()->limit(1);
            },
            'dispute.messages' => function ($query) {
                $query->latest()->limit(1);
            }
        ])
        ->orderBy('updated_at', 'desc')
        ->get();

        // Format chat data
        $chats = $transactions->map(function ($transaction) use ($user) {
            $otherParty = $transaction->getOtherParty($user->id);
            $lastMessage = $transaction->messages->first();
            $lastDisputeMessage = $transaction->dispute ? $transaction->dispute->messages->first() : null;
            
            // Determine if this is a dispute chat
            $isDispute = $transaction->status === TransactionStatus::DISPUTE->value;
            
            // Use dispute message if available and this is a dispute
            $displayMessage = $isDispute && $lastDisputeMessage 
                ? $this->truncateMessage($lastDisputeMessage->content) 
                : ($lastMessage ? $this->truncateMessage($lastMessage->content) : 'No messages yet');
            
            $displayTime = $isDispute && $lastDisputeMessage 
                ? $lastDisputeMessage->created_at->format('H:i')
                : ($lastMessage ? $lastMessage->created_at->format('H:i') : '');
            
            $displayCreatedAt = $isDispute && $lastDisputeMessage 
                ? $lastDisputeMessage->created_at->toISOString()
                : ($lastMessage ? $lastMessage->created_at->toISOString() : null);
            
            return [
                'id' => $transaction->id,
                'transaction_id' => $transaction->id,
                'name' => $otherParty?->name() ?? 'Deleted User',
                'role' => $transaction->buyer_id == $user->id ? 'Seller' : 'Buyer',
                'phone' => $otherParty?->phoneVerification?->phone_number ?? 'N/A',
                'avatar' => $otherParty?->avatar ?? 'https://upload.wikimedia.org/wikipedia/commons/8/89/Portrait_Placeholder.png',
                'product' => $transaction->product->title ?? 'N/A',
                'price' => $transaction->product->price ?? '0.00',
                'message' => $displayMessage,
                'time' => $displayTime,
                'created_at' => $displayCreatedAt,
                'updated_at' => $transaction->updated_at->toISOString(),
                'status' => $this->mapTransactionStatus($transaction->status, $transaction->transaction_type ?? 'product'),
                'unread_count' => $transaction->messages()->where('sender_id', '!=', $user->id)->unread()->count(),
                'is_active' => $transaction->isActive(),
                'is_dispute' => $isDispute,
                'dispute_id' => $transaction->dispute ? $transaction->dispute->id : null,
                'dispute_status' => $transaction->dispute ? $transaction->dispute->status : null,
                'dispute_reason' => $transaction->dispute ? $transaction->dispute->reason : null,
                'createdBy' => $transaction->created_by_user_id,
                'currentUserId' => $user->id,
            ];
        });

        return Inertia::render('Chat/Index', [
            'chats' => $chats,
            'totalCount' => $chats->count()
        ]);
    }

    /**
     * API endpoint to get chats with search and filter support
     */
    public function apiIndex(Request $request)
    {
        $user = Auth::user();
        
        $query = Transaction::where(function ($q) use ($user) {
            $q->where('buyer_id', $user->id)
              ->orWhere('seller_id', $user->id);
        })
        ->where('status', '!=', 'pending_join') // Exclude pending join transactions
        ->where(function ($query) {
            $query->whereHas('messages') // Regular transactions with messages
                  ->orWhereHas('dispute'); // Or transactions with disputes
        })
        ->with([
            'buyer.phoneVerification',
            'seller.phoneVerification',
            'product.category',
            'dispute',
            'messages' => function ($query) {
                $query->latest()->limit(1);
            },
            'dispute.messages' => function ($query) {
                $query->latest()->limit(1);
            }
        ]);

        // Apply search
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('product', function($productQuery) use ($search) {
                    $productQuery->where('title', 'like', "%{$search}%");
                })
                ->orWhereHas('buyer', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('seller', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhere('id', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if ($request->filled('status')) {
            $statusValue = $this->reverseMapTransactionStatus($request->get('status'));
            if ($statusValue !== null) {
                $query->where('status', $statusValue);
            }
        }

        // Apply role filter
        if ($request->filled('role')) {
            $role = $request->get('role');
            if ($role === 'buyer') {
                $query->where('buyer_id', $user->id);
            } elseif ($role === 'seller') {
                $query->where('seller_id', $user->id);
            }
        }

        // Apply date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        // Order by latest first
        $query->orderBy('updated_at', 'desc');

        // Paginate
        $perPage = $request->get('per_page', 10);
        $transactions = $query->paginate($perPage);

        // Format chat data
        $chats = $transactions->getCollection()->map(function ($transaction) use ($user) {
            $otherParty = $transaction->getOtherParty($user->id);
            $lastMessage = $transaction->messages->first();
            $lastDisputeMessage = $transaction->dispute ? $transaction->dispute->messages->first() : null;
            
            // Determine if this is a dispute chat
            $isDispute = $transaction->status === TransactionStatus::DISPUTE->value;
            
            // Use dispute message if available and this is a dispute
            $displayMessage = $isDispute && $lastDisputeMessage 
                ? $this->truncateMessage($lastDisputeMessage->content) 
                : ($lastMessage ? $this->truncateMessage($lastMessage->content) : 'No messages yet');
            
            $displayTime = $isDispute && $lastDisputeMessage 
                ? $lastDisputeMessage->created_at->format('H:i')
                : ($lastMessage ? $lastMessage->created_at->format('H:i') : '');
            
            $displayCreatedAt = $isDispute && $lastDisputeMessage 
                ? $lastDisputeMessage->created_at->toISOString()
                : ($lastMessage ? $lastMessage->created_at->toISOString() : null);
            
            return [
                'id' => $transaction->id,
                'transaction_id' => $transaction->id,
                'name' => $otherParty?->name() ?? 'Deleted User',
                'role' => $transaction->buyer_id == $user->id ? 'Seller' : 'Buyer',
                'phone' => $otherParty?->phoneVerification?->phone_number ?? 'N/A',
                'avatar' => $otherParty?->avatar ?? 'https://upload.wikimedia.org/wikipedia/commons/8/89/Portrait_Placeholder.png',
                'product' => $transaction->product->title ?? 'N/A',
                'price' => $transaction->product->price ?? '0.00',
                'message' => $displayMessage,
                'time' => $displayTime,
                'created_at' => $displayCreatedAt,
                'updated_at' => $transaction->updated_at->toISOString(),
                'status' => $this->mapTransactionStatus($transaction->status, $transaction->transaction_type ?? 'product'),
                'unread_count' => $transaction->messages()->where('sender_id', '!=', $user->id)->unread()->count(),
                'is_active' => $transaction->isActive(),
                'is_dispute' => $isDispute,
                'dispute_id' => $transaction->dispute ? $transaction->dispute->id : null,
                'dispute_status' => $transaction->dispute ? $transaction->dispute->status : null,
                'dispute_reason' => $transaction->dispute ? $transaction->dispute->reason : null,
                'createdBy' => $transaction->created_by_user_id,
                'currentUserId' => $user->id,
            ];
        });

        return response()->json([
            'data' => $chats,
            'current_page' => $transactions->currentPage(),
            'last_page' => $transactions->lastPage(),
            'per_page' => $transactions->perPage(),
            'total' => $transactions->total(),
            'from' => $transactions->firstItem(),
            'to' => $transactions->lastItem(),
        ]);
    }

    public function show($transactionId)
    {
        $user = Auth::user();
        
        $transaction = Transaction::with([
            'buyer.phoneVerification',
            'seller.phoneVerification',
            'product.category',
            'parcelMachine',
            'buyerCountry',
            'deliveryDetails.shippingCompany',
            'shippingCompany',
            'shipping',
            'messages.sender'
        ])->findOrFail($transactionId);

        // Check if user is part of this transaction
        if ($transaction->buyer_id != $user->id && $transaction->seller_id != $user->id) {
            abort(403, 'Unauthorized access to this conversation');
        }

        // Mark messages as read for the current user
        $transaction->messages()
            ->where('sender_id', '!=', $user->id)
            ->unread()
            ->update(['is_read' => true]);

        $otherParty = $transaction->getOtherParty($user->id);
        
        // Format chat data
        $chat = [
            'id' => $transaction->id,
            'transaction_id' => $transaction->id,
            'name' => $otherParty?->name() ?? 'Deleted User',
            'role' => $transaction->buyer_id == $user->id ? 'Seller' : 'Buyer',
            'phone' => $otherParty?->phoneVerification?->phone_number ?? 'N/A',
            'avatar' => $otherParty?->avatar,
            'product' => $transaction->product->title ?? 'N/A',
            'price' => $transaction->product->price ?? '0.00',
            'status' => $this->mapTransactionStatus($transaction->status, $transaction->transaction_type ?? 'product'),
            'is_active' => $transaction->isActive(),
        ];

        // Format messages
        $messages = $transaction->messages->map(function ($message) use ($user, $transaction) {
            $messageData = [
                'id' => $message->id,
                'type' => $message->type,
                'content' => $message->content,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender?->name() ?? 'Deleted User',
                'time' => $message->created_at->format('H:i'),
                'created_at' => $message->created_at->toISOString(),
                'is_mine' => $message->sender_id == $user->id,
                'is_admin_message' => $message->is_admin_message ?? false,
                'is_read' => (bool) ($message->is_read ?? false),
            ];

            // For regular (non-dispute) two-party chat, treat is_read as seen by the other party.
            // Expose a convenient flag for the sender's perspective.
            $isMine = $messageData['is_mine'];
            $messageData['seen'] = $isMine ? (bool) ($message->is_read ?? false) : false;

            // Add metadata for file messages or system messages
            if (($message->type === 'files' || $message->type === 'system') && $message->metadata) {
                $messageData['metadata'] = $message->metadata;
                if ($message->type === 'files') {
                    $messageData['files'] = is_string($message->metadata) ? json_decode($message->metadata, true) : $message->metadata;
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

        return Inertia::render('Chat/Conversation', [
            'chat' => $chat,
            'messages' => $allMessages,
            'transaction' => $this->formatTransactionForFrontend($transaction, $user),
        ]);
    }

    public function sendMessage(Request $request, $transactionId)
    {
        $user = Auth::user();
        
        $transaction = Transaction::findOrFail($transactionId);

        // Check if user is part of this transaction
        if ($transaction->buyer_id != $user->id && $transaction->seller_id != $user->id) {
            abort(403, 'Unauthorized access to this conversation');
        }

        // Check if transaction is still active
        if (!$transaction->isActive()) {
            return $this->jsonMessage(Auth::user(), 'cannotSendMessagesToClosed', [], 400, false);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000'
        ]);

        $message = $transaction->messages()->create([
            'sender_id' => $user->id,
            'content' => $validated['content'],
            'type' => 'message'
        ]);

        // Update transaction's updated_at to move it to top of chat list
        $transaction->touch();

        // Send notification to the other party
        $this->sendChatMessageNotification($transaction, $user, $message);

        $messageData = [
            'id' => $message->id,
            'type' => $message->type,
            'content' => $message->content,
            'sender_id' => $message->sender_id,
            'sender_name' => $user->name(),
            'time' => $message->created_at->format('H:i'),
            'created_at' => $message->created_at->toISOString(),
            'is_mine' => true,
            'is_admin_message' => false,
            'is_read' => false,
            'seen' => false,
        ];

        // Add metadata for file messages
        if ($message->type === 'files' && $message->metadata) {
            $messageData['metadata'] = $message->metadata;
            $messageData['files'] = is_string($message->metadata) ? json_decode($message->metadata, true) : $message->metadata;
        }

        return response()->json([
            'message' => $messageData
        ]);
    }

    public function sendFiles(Request $request, $transactionId)
    {
        $user = Auth::user();
        
        $transaction = Transaction::findOrFail($transactionId);

        // Check if user is part of this transaction
        if ($transaction->buyer_id != $user->id && $transaction->seller_id != $user->id) {
            abort(403, 'Unauthorized access to this conversation');
        }

        // Check if transaction is still active
        if (!$transaction->isActive()) {
            return $this->jsonMessage(Auth::user(), 'cannotSendFilesToClosed', [], 400, false);
        }

        $validated = $request->validate([
            'files.*' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120' // 5MB max per file
        ]);

        // Store uploaded files in transaction-specific directory
        $uploadedFiles = [];
        if ($request->hasFile('files')) {
            $transactionDirectory = 'chat-files/transaction-' . $transaction->id;
            
            foreach ($request->file('files') as $file) {
                // Generate unique filename to prevent conflicts
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
                $uniqueName = $nameWithoutExt . '_' . time() . '_' . uniqid() . '.' . $extension;
                
                $path = $file->storeAs($transactionDirectory, $uniqueName, 'hetzner');
                
                \Log::info('Chat file uploaded', [
                    'transaction_id' => $transaction->id,
                    'original_name' => $originalName,
                    'stored_path' => $path,
                    'user_id' => $user->id
                ]);
                
                $uploadedFiles[] = [
                    'name' => $originalName, // Keep original name for display
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                ];
            }
        }

        // Create message with file metadata
        $filesData = json_encode($uploadedFiles);
        $fileCount = count($uploadedFiles);
        $filesList = implode(', ', array_column($uploadedFiles, 'name'));
        
        $message = $transaction->messages()->create([
            'sender_id' => $user->id,
            'content' => "Sent {$fileCount} file(s): {$filesList}",
            'type' => 'files',
            'metadata' => $filesData
        ]);

        // Update transaction's updated_at to move it to top of chat list
        $transaction->touch();

        // Send notification to the other party
        $this->sendChatMessageNotification($transaction, $user, $message);

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'type' => $message->type,
                'content' => $message->content,
                'sender_id' => $message->sender_id,
                'sender_name' => $user->name(),
                'time' => $message->created_at->format('H:i'),
                'created_at' => $message->created_at->toISOString(),
                'is_mine' => true,
                'is_admin_message' => $message->is_admin_message ?? false,
                'files' => $uploadedFiles
            ]
        ]);
    }

    public function createOrGetChat($referenceCode)
    {
        $user = Auth::user();
        
        $transaction = Transaction::where('reference_code', $referenceCode)->firstOrFail();

        // Check if user is part of this transaction
        if ($transaction->buyer_id != $user->id && $transaction->seller_id != $user->id) {
            abort(403, 'Unauthorized access to this conversation');
        }

        // Check if transaction is still active
        if (!$transaction->isActive()) {
            return $this->jsonMessage(Auth::user(), 'cannotChatOnClosed', [], 400, false);
        }

        // Redirect to the conversation
        return redirect()->route('chat.show', $transaction->id);
    }

    /**
     * API endpoint to fetch messages for a specific transaction
     */
    public function getMessages($transactionId)
    {
        $user = Auth::user();
        
        $transaction = Transaction::with([
            'messages.sender',
            'parcelMachine',
            'deliveryDetails.shippingCompany',
            'shippingCompany',
            'shipping'
        ])->findOrFail($transactionId);

        // Check if user is part of this transaction
        if ($transaction->buyer_id != $user->id && $transaction->seller_id != $user->id) {
            abort(403, 'Unauthorized access to this conversation');
        }

        // Mark messages as read for the current user
        $transaction->messages()
            ->where('sender_id', '!=', $user->id)
            ->unread()
            ->update(['is_read' => true]);

        // Format messages
        $messages = $transaction->messages->map(function ($message) use ($user) {
            $messageData = [
                'id' => $message->id,
                'type' => $message->type,
                'content' => $message->content,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender?->name() ?? 'Deleted User',
                'time' => $message->created_at->format('H:i'),
                'created_at' => $message->created_at->toISOString(),
                'is_mine' => $message->sender_id == $user->id,
                'is_admin_message' => $message->is_admin_message ?? false,
                'is_read' => (bool) ($message->is_read ?? false),
            ];

            // For two-party chat, expose seen for sender's outgoing messages
            $isMine = $messageData['is_mine'];
            $messageData['seen'] = $isMine ? (bool) ($message->is_read ?? false) : false;

            // Add metadata for file messages or system messages
            if (($message->type === 'files' || $message->type === 'system') && $message->metadata) {
                $messageData['metadata'] = $message->metadata;
                if ($message->type === 'files') {
                    $messageData['files'] = is_string($message->metadata) ? json_decode($message->metadata, true) : $message->metadata;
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
            'messages' => $allMessages,
            'transaction' => $this->formatTransactionForFrontend($transaction, $user)
        ]);
    }

    private function truncateMessage($message, $length = 35)
    {
        return strlen($message) > $length ? substr($message, 0, $length) . '...' : $message;
    }

    /**
     * Format transaction data for frontend
     */
    private function formatTransactionForFrontend($transaction, $user)
    {
        $isBuyer = $transaction->buyer_id === $user->id;
        
        return [
            'id' => $transaction->id,
            'reference_code' => $transaction->reference_code,
            'buyer_id' => $transaction->buyer_id,
            'seller_id' => $transaction->seller_id,
            'type' => $transaction->type === 'public' ? 'public' : ($isBuyer ? 'buy' : 'sell'),
            'transaction_type' => $transaction->transaction_type ?? 'product', // Add transaction type
            'status' => $this->mapTransactionStatus($transaction->status, $transaction->transaction_type ?? 'product'),
            'price' => number_format($transaction->product->price, 2),
            'created_at' => $transaction->created_at->format('Y-m-d H:i'),
            'createdBy' => $transaction->created_by_user_id,
            'currentUserId' => $user->id,
            'confirmation_deadline' => $transaction->confirmation_deadline?->format('H:i'),
            'payment_deadline' => $transaction->payment_deadline?->format('Y-m-d H:i:s'),
            'buyer_confirmed_at' => $transaction->buyer_confirmed_at?->format('Y-m-d H:i:s'),
            'seller_confirmed_at' => $transaction->seller_confirmed_at?->format('Y-m-d H:i:s'),
            'payment_completed_at' => $transaction->payment_completed_at?->format('Y-m-d H:i:s'),
            'service_executed_at' => $transaction->service_executed_at?->format('Y-m-d H:i:s'),
            'service_confirmed_at' => $transaction->service_confirmed_at?->format('Y-m-d H:i:s'),
            'confirmedUsers' => array_filter([
                $transaction->buyer_confirmed_at ? $transaction->buyer_id : null,
                $transaction->seller_confirmed_at ? $transaction->seller_id : null,
            ]),
            'buyer' => $transaction->buyer ? [
                'id' => $transaction->buyer_id,
                'name' => $transaction->buyer?->name() ?? 'Deleted User',
                'phone' => $transaction->buyer->phoneVerification?->phone_number ?? 'N/A',
                'avatar' => $transaction->buyer->avatar ?? 'https://upload.wikimedia.org/wikipedia/commons/8/89/Portrait_Placeholder.png',
                'verified' => $transaction->buyer->verified ?? false,
                'isMe' => $transaction->buyer_id === $user->id
            ] : null,
            'seller' => $transaction->seller ? [
                'id' => $transaction->seller_id,
                'name' => $transaction->seller?->name() ?? 'Deleted User',
                'phone' => $transaction->seller->phoneVerification?->phone_number ?? 'N/A',
                'avatar' => $transaction->seller->avatar ?? 'https://upload.wikimedia.org/wikipedia/commons/8/89/Portrait_Placeholder.png',
                'verified' => $transaction->seller->verified ?? false,
                'isMe' => $transaction->seller_id === $user->id
            ] : null,
            'product' => [
                'name' => $transaction->product->title,
                'category' => $transaction->product->category->name,
                'url' => $transaction->product->link ? $this->shortenUrl($transaction->product->link) : 'N/A',
                'fullUrl' => $transaction->product->link,
                'condition' => $transaction->product->condition
            ],
            'delivery_address' => $transaction->delivery_address,
            'delivery_details' => $transaction->deliveryDetails ? [
                'recipient_name' => $transaction->deliveryDetails->recipient_name,
                'recipient_phone' => $transaction->deliveryDetails->recipient_phone,
                'address_title' => $transaction->deliveryDetails->address_title,
                'street_line' => $transaction->deliveryDetails->street_line,
                'city' => $transaction->deliveryDetails->city,
                'state' => $transaction->deliveryDetails->state,
                'zip_code' => $transaction->deliveryDetails->zip_code,
                'country' => $transaction->deliveryDetails->country,
                'formatted_address' => $transaction->deliveryDetails->formatted_address,
                'shipping_company' => $transaction->deliveryDetails->shippingCompany ? [
                    'id' => $transaction->deliveryDetails->shippingCompany->id,
                    'name' => $transaction->deliveryDetails->shippingCompany->name,
                    'image' => $transaction->deliveryDetails->shippingCompany->image,
                    'price' => $transaction->deliveryDetails->shippingCompany->price,
                    'phone' => $transaction->deliveryDetails->shippingCompany->phone,
                    'email' => $transaction->deliveryDetails->shippingCompany->email,
                    'website' => $transaction->deliveryDetails->shippingCompany->website,
                    'requires_address' => $transaction->deliveryDetails->shippingCompany->requires_address,
                ] : null,
                'shipping_cost_on' => $transaction->deliveryDetails->shipping_cost_on,
                'shipping_time_hours' => $transaction->deliveryDetails->shipping_time_hours,
            ] : null,
            'parcel_machine' => $transaction->parcelMachine ? [
                'id' => $transaction->parcelMachine->id,
                'name' => $transaction->parcelMachine->name,
                'address' => $transaction->parcelMachine->address,
                'city' => $transaction->parcelMachine->city,
                'zip' => $transaction->parcelMachine->zip,
                'x_coordinate' => $transaction->parcelMachine->x_coordinate,
                'y_coordinate' => $transaction->parcelMachine->y_coordinate,
            ] : null,
            'shipping_company' => $transaction->shippingCompany ? [
                'id' => $transaction->shippingCompany->id,
                'name' => $transaction->shippingCompany->name,
                'image' => $transaction->shippingCompany->image,
                'price' => $transaction->shippingCompany->price,
                'phone' => $transaction->shippingCompany->phone,
                'email' => $transaction->shippingCompany->email,
                'website' => $transaction->shippingCompany->website,
                'requires_address' => $transaction->shippingCompany->requires_address,
            ] : null,
            'shipping' => $transaction->shipping ? [
                'tracking_code' => $transaction->shipping->tracking_code,
                'website' => $transaction->shipping->website,
                'description' => $transaction->shipping->description,
                'receipt_path' => $transaction->shipping->receipt_path,
                'shipped_at' => $transaction->shipping->shipped_at?->format('Y-m-d H:i'),
            ] : null,
        ];
    }

    /**
     * Map transaction status from enum to frontend status
     */
    private function mapTransactionStatus($status, $transactionType = 'product')
    {
        // Handle service transactions differently
        if ($transactionType === 'service') {
            switch ($status) {
                case \App\ServiceTransactionStatus::PENDING->value:
                    return 'pending_join';
                case \App\ServiceTransactionStatus::WAITING_CONFIRMATION->value:
                    return 'waiting_confirmation';
                case \App\ServiceTransactionStatus::ACCEPTED->value:
                    return 'waiting_payment'; // Transaction accepted, waiting for payment
                case \App\ServiceTransactionStatus::IN_PROGRESS->value:
                    return 'accepted'; // Payment completed, ready for service execution (service provider can start)
                case \App\ServiceTransactionStatus::COMPLETED->value:
                    return 'service_completed'; // Service completed by provider, waiting client confirmation
                case \App\ServiceTransactionStatus::SUCCESSFUL->value:
                    return 'successful'; // Client confirmed service delivery
                case \App\ServiceTransactionStatus::CANCELLED->value:
                case \App\ServiceTransactionStatus::CANCELLED_BY_CLIENT->value:
                case \App\ServiceTransactionStatus::CANCELLED_BY_PROVIDER->value:
                case \App\ServiceTransactionStatus::CANCELLED_BY_ADMIN->value:
                case \App\ServiceTransactionStatus::CANCELLED_BY_SYSTEM->value:
                    return 'canceled';
                case \App\ServiceTransactionStatus::EXPIRED->value:
                    return 'expired';
                case \App\ServiceTransactionStatus::DISPUTE->value:
                    return 'dispute';
                case \App\ServiceTransactionStatus::REFUNDED->value:
                    return 'refunded';
                case \App\ServiceTransactionStatus::REJECTED->value:
                    return 'canceled';
                default:
                    return 'pending_join';
            }
        }
        
        // Product transactions
        switch ($status) {
            case \App\TransactionStatus::PENDING->value:
                return 'pending_join';
            case \App\TransactionStatus::WAITING_CONFIRMATION->value:
                return 'waiting_confirmation';
            case \App\TransactionStatus::ACCEPTED->value:
                return 'waiting_payment';
            case \App\TransactionStatus::COMPLETED->value:
                return 'waiting_shipping';
            case \App\TransactionStatus::CANCELLED->value:
            case \App\TransactionStatus::CANCELLED_BY_BUYER->value:
            case \App\TransactionStatus::CANCELLED_BY_SELLER->value:
            case \App\TransactionStatus::CANCELLED_BY_ADMIN->value:
            case \App\TransactionStatus::CANCELLED_BY_SYSTEM->value:
                return 'canceled';
            case \App\TransactionStatus::SHIPPED->value:
                return 'shipped';
            case \App\TransactionStatus::DELIVERED->value:
                return 'delivered';
            case \App\TransactionStatus::EXPIRED->value:
                return 'expired';
            case \App\TransactionStatus::DISPUTE->value:
                return 'dispute';
            case \App\TransactionStatus::REFUNDED->value:
                return 'refunded';
            case \App\TransactionStatus::REJECTED->value:
                return 'canceled';
            default:
                return 'pending_join';
        }
    }

    /**
     * Reverse map transaction status from frontend string to database value
     */
    private function reverseMapTransactionStatus($status)
    {
        switch ($status) {
            case 'pending_join':
                return \App\TransactionStatus::PENDING->value;
            case 'waiting_confirmation':
                return \App\TransactionStatus::WAITING_CONFIRMATION->value;
            case 'waiting_payment':
                return \App\TransactionStatus::ACCEPTED->value;
            case 'waiting_shipping':
                return \App\TransactionStatus::COMPLETED->value;
            case 'shipped':
                return \App\TransactionStatus::SHIPPED->value;
            case 'delivered':
                return \App\TransactionStatus::DELIVERED->value;
            case 'canceled':
                return \App\TransactionStatus::CANCELLED->value;
            case 'expired':
                return \App\TransactionStatus::EXPIRED->value;
            case 'dispute':
                return \App\TransactionStatus::DISPUTE->value;
            case 'refunded':
                return \App\TransactionStatus::REFUNDED->value;
            default:
                return null;
        }
    }

    /**
     * Send chat message notification to the other party
     */
    private function sendChatMessageNotification(Transaction $transaction, User $sender, Message $message): void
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
        ];

        // Create and send the notification
        $this->createChatMessageNotification($recipient, $metadata);
    }

    /**
     * Shorten URL for display
     */
    private function shortenUrl($url, $maxLength = 40)
    {
        if (strlen($url) <= $maxLength) {
            return $url;
        }
        
        $parsed = parse_url($url);
        $domain = $parsed['host'] ?? '';
        $path = $parsed['path'] ?? '';
        
        // Remove www. prefix for cleaner display
        $domain = preg_replace('/^www\./', '', $domain);
        
        // If domain alone is too long, truncate it
        if (strlen($domain) > $maxLength) {
            return substr($domain, 0, $maxLength - 3) . '...';
        }
        
        // Try to include some path if there's room
        $availableSpace = $maxLength - strlen($domain);
        if ($availableSpace > 5 && !empty($path)) { // Need at least 5 chars for meaningful path
            $shortenedPath = strlen($path) > $availableSpace - 3 
                ? substr($path, 0, $availableSpace - 3) . '...' 
                : $path;
            return $domain . $shortenedPath;
        }
        
        return $domain;
    }

    /**
     * Serve chat file for download/preview
     */
    public function getChatFile($filePath)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Authentication required');
        }

        // Decode the file path
        $decodedPath = urldecode($filePath);

        // Security check: ensure the path is within chat-files directory
        if (!str_starts_with($decodedPath, 'chat-files/')) {
            abort(403, 'Access denied');
        }

        // Extract transaction ID from path if it follows the new structure
        $transactionId = null;
        if (preg_match('/^chat-files\/transaction-(\d+)\//', $decodedPath, $matches)) {
            $transactionId = (int) $matches[1];
        }

        // Check if file exists - determine disk based on path
        $disk = $this->getDiskForPath($decodedPath);
        if (!Storage::disk($disk)->exists($decodedPath)) {
            Log::warning('File not found in storage', [
                'path' => $decodedPath,
                'disk' => $disk,
                'user_id' => $user->id
            ]);
            abort(404, 'File not found');
        }

        // Check if user has access to this file
        $hasAccess = false;
        $isAdmin = $user->is_admin ?? false;
        
        Log::debug('Checking file access', [
            'path' => $decodedPath,
            'user_id' => $user->id,
            'is_admin' => $isAdmin,
            'transaction_id' => $transactionId ?? null
        ]);

        if ($transactionId) {
            // For new transaction-specific directories, check if user is part of that transaction
            $transaction = Transaction::with('dispute')->find($transactionId);
            if ($transaction) {
                // Check if user is part of the transaction
                if ($transaction->buyer_id === $user->id || $transaction->seller_id === $user->id) {
                    $hasAccess = true;
                }
                
                // Check if user is admin and transaction has a dispute
                if (!$hasAccess && $isAdmin && $transaction->dispute) {
                    // Admin can access dispute files
                    $hasAccess = true;
                }
                
                // Check if user is assigned admin to the dispute
                if (!$hasAccess && $transaction->dispute && $transaction->dispute->assigned_admin_id === $user->id) {
                    $hasAccess = true;
                }
            }
        }

        // Fallback: check by message metadata for older files or additional verification
        if (!$hasAccess) {
            // Check regular transaction messages and dispute messages
            $messagesQuery = Message::where('type', 'files')
                ->where(function($query) use ($user, $isAdmin) {
                    // Check transaction messages
                    $query->whereHas('transaction', function($q) use ($user) {
                        $q->where(function($subQ) use ($user) {
                            $subQ->where('buyer_id', $user->id)
                                 ->orWhere('seller_id', $user->id);
                        });
                    })
                    // Also check dispute messages
                    ->orWhere(function($q) use ($user, $isAdmin) {
                        $q->whereNotNull('dispute_id')
                          ->where(function($subQ) use ($user, $isAdmin) {
                              // User is part of transaction with dispute
                              $subQ->whereHas('transaction', function($tQ) use ($user) {
                                  $tQ->where(function($tSubQ) use ($user) {
                                      $tSubQ->where('buyer_id', $user->id)
                                            ->orWhere('seller_id', $user->id);
                                  });
                              });
                              // Or user is admin (check admin messages)
                              if ($isAdmin) {
                                  $subQ->orWhere('is_admin_message', true);
                              }
                              // Or user is assigned admin to dispute
                              $subQ->orWhereHas('dispute', function($dQ) use ($user) {
                                  $dQ->where('assigned_admin_id', $user->id);
                              });
                          });
                    });
                });

            $messages = $messagesQuery->get();

            foreach ($messages as $message) {
                if ($message->metadata) {
                    try {
                        $files = json_decode($message->metadata, true);
                        if (is_array($files)) {
                            foreach ($files as $file) {
                                if (isset($file['path']) && $file['path'] === $decodedPath) {
                                    $hasAccess = true;
                                    break 2;
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                }
            }
        }

        if (!$hasAccess) {
            Log::warning('Access denied to file', [
                'path' => $decodedPath,
                'user_id' => $user->id,
                'is_admin' => $isAdmin,
                'transaction_id' => $transactionId ?? null
            ]);
            abort(403, 'Access denied');
        }
        
        Log::debug('File access granted', [
            'path' => $decodedPath,
            'user_id' => $user->id
        ]);

        // For S3 disks, we need to handle file serving differently
        if ($disk === 'hetzner') {
            try {
                // Get file info from S3
                $mimeType = Storage::disk($disk)->mimeType($decodedPath);
                $fileName = basename($decodedPath);
                
                // Check if this is a download request
                $isDownload = request()->has('download') && request()->get('download') === '1';
                
                // For downloads, try to generate a temporary URL first
                if ($isDownload || !str_starts_with($mimeType, 'image/')) {
                    try {
                        // Generate a temporary URL that expires in 1 hour for downloads
                        $tempUrl = Storage::disk($disk)->temporaryUrl($decodedPath, now()->addHour());
                        return redirect($tempUrl);
                    } catch (\Exception $e) {
                        Log::warning('Failed to generate temporary URL for file', [
                            'path' => $decodedPath,
                            'error' => $e->getMessage()
                        ]);
                        // If temporary URL generation fails, fall back to streaming
                        $fileStream = Storage::disk($disk)->readStream($decodedPath);
                        return response()->stream(function () use ($fileStream) {
                            fpassthru($fileStream);
                            fclose($fileStream);
                        }, 200, [
                            'Content-Type' => $mimeType,
                            'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
                        ]);
                    }
                }
                
                // For image display, stream the file content directly from S3
                if (str_starts_with($mimeType, 'image/')) {
                    $fileStream = Storage::disk($disk)->readStream($decodedPath);
                    return response()->stream(function () use ($fileStream) {
                        fpassthru($fileStream);
                        fclose($fileStream);
                    }, 200, [
                        'Content-Type' => $mimeType,
                        'Cache-Control' => 'public, max-age=3600'
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Error serving file from S3', [
                    'path' => $decodedPath,
                    'disk' => $disk,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                abort(500, 'Error serving file');
            }
        } else {
            // For local disks, use the original method
            $fullPath = Storage::disk($disk)->path($decodedPath);
            $mimeType = mime_content_type($fullPath);
            
            // For images, return as image response with caching
            if (str_starts_with($mimeType, 'image/')) {
                return response()->file($fullPath, [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=3600'
                ]);
            }
            
            // For other files, return as download
            return response()->download($fullPath);
        }
    }

    /**
     * Serve chat file image for display in img tags
     * This method generates temporary URLs for S3 files or serves local files directly
     */
    public function getChatFileImage($filePath)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Authentication required');
        }

        // Decode the file path
        $decodedPath = urldecode($filePath);

        // Security check: ensure the path is within chat-files directory
        if (!str_starts_with($decodedPath, 'chat-files/')) {
            abort(403, 'Access denied');
        }

        // Extract transaction ID from path if it follows the new structure
        $transactionId = null;
        if (preg_match('/^chat-files\/transaction-(\d+)\//', $decodedPath, $matches)) {
            $transactionId = (int) $matches[1];
        }

        // Check if file exists - determine disk based on path
        $disk = $this->getDiskForPath($decodedPath);
        if (!Storage::disk($disk)->exists($decodedPath)) {
            abort(404, 'File not found');
        }

        // Check if user has access to this file
        $hasAccess = false;

        if ($transactionId) {
            // For new transaction-specific directories, check if user is part of that transaction
            $transaction = Transaction::find($transactionId);
            if ($transaction && ($transaction->buyer_id === $user->id || $transaction->seller_id === $user->id)) {
                $hasAccess = true;
            }
        }

        // Fallback: check by message metadata for older files or additional verification
        if (!$hasAccess) {
            $messages = Message::where('type', 'files')
                ->whereHas('transaction', function($query) use ($user) {
                    $query->where(function($q) use ($user) {
                        $q->where('buyer_id', $user->id)
                          ->orWhere('seller_id', $user->id);
                    });
                })
                ->get();

            foreach ($messages as $message) {
                if ($message->metadata) {
                    try {
                        $files = json_decode($message->metadata, true);
                        if (is_array($files)) {
                            foreach ($files as $file) {
                                if (isset($file['path']) && $file['path'] === $decodedPath) {
                                    $hasAccess = true;
                                    break 2;
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                }
            }
        }

        if (!$hasAccess) {
            abort(403, 'Access denied');
        }

        // For S3 disks, generate a temporary URL for the image
        if ($disk === 'hetzner') {
            try {
                // Generate a temporary URL that expires in 1 hour
                $tempUrl = Storage::disk($disk)->temporaryUrl($decodedPath, now()->addHour());
                return redirect($tempUrl);
            } catch (\Exception $e) {
                // If temporary URL generation fails, fall back to streaming
                $mimeType = Storage::disk($disk)->mimeType($decodedPath);
                $fileStream = Storage::disk($disk)->readStream($decodedPath);
                return response($fileStream, 200, [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=3600'
                ]);
            }
        } else {
            // For local disks, serve the file directly
            $fullPath = Storage::disk($disk)->path($decodedPath);
            $mimeType = mime_content_type($fullPath);
            return response()->file($fullPath, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'public, max-age=3600'
            ]);
        }
    }

    /**
     * Clean up chat files for a specific transaction
     * This method can be called when a transaction is deleted or archived
     */
    public function cleanupTransactionFiles($transactionId)
    {
        try {
            $transactionDirectory = 'chat-files/transaction-' . $transactionId;
            
            if (Storage::disk('hetzner')->exists($transactionDirectory)) {
                // Get all files in the transaction directory
                $files = Storage::disk('hetzner')->allFiles($transactionDirectory);
                
                // Delete all files
                Storage::disk('hetzner')->delete($files);
                
                // Delete the directory itself
                Storage::disk('hetzner')->deleteDirectory($transactionDirectory);
                
                \Log::info('Chat files cleaned up for transaction', [
                    'transaction_id' => $transactionId,
                    'files_deleted' => count($files)
                ]);
                
                return true;
            }
            
            return false;
        } catch (\Exception $e) {
            \Log::error('Failed to cleanup chat files for transaction', [
                'transaction_id' => $transactionId,
                'error' => $e->getMessage()
            ]);
            
            return false;
        }
    }

    /**
     * Determine the appropriate storage disk based on file path
     */
    private function getDiskForPath($path)
    {
        if (str_starts_with($path, 'transaction-files/') || 
            str_starts_with($path, 'chat-files/') || 
            str_starts_with($path, 'delivery-images/') ||
            str_starts_with($path, 'shipping-receipts/')) {
            return 'hetzner';
        }
        
        // Default to local private disk for other files
        return 'private';
    }
}