<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Transaction;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\TransactionStatus;

class ChatController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get all active transactions where user is either buyer or seller
        $transactions = Transaction::where(function ($query) use ($user) {
            $query->where('buyer_id', $user->id)
                  ->orWhere('seller_id', $user->id);
        })
        ->where('status', '!=', 'pending_join') // Exclude pending join transactions
        ->whereHas('messages') // Only include transactions that have messages
        ->with([
            'buyer.phoneVerification',
            'seller.phoneVerification',
            'product.category',
            'messages' => function ($query) {
                $query->latest()->limit(1);
            }
        ])
        ->orderBy('updated_at', 'desc')
        ->get();

        // Format chat data
        $chats = $transactions->map(function ($transaction) use ($user) {
            $otherParty = $transaction->getOtherParty($user->id);
            $lastMessage = $transaction->messages->first();
            
            return [
                'id' => $transaction->id,
                'transaction_id' => $transaction->id,
                'name' => $otherParty->name(),
                'role' => $transaction->buyer_id == $user->id ? 'Seller' : 'Buyer',
                'phone' => $otherParty->phoneVerification?->phone_number ?? 'N/A',
                'avatar' => $otherParty->avatar,
                'product' => $transaction->product->title ?? 'N/A',
                'price' => $transaction->product->price ?? '0.00',
                'message' => $lastMessage ? $this->truncateMessage($lastMessage->content) : 'No messages yet',
                'time' => $lastMessage ? $lastMessage->created_at->format('H:i') : '',
                'status' => $this->mapTransactionStatus($transaction->status),
                'unread_count' => $transaction->messages()->where('sender_id', '!=', $user->id)->unread()->count(),
                'is_active' => $transaction->isActive(),
            ];
        });

        return Inertia::render('Chat/Index', [
            'chats' => $chats
        ]);
    }

    public function show($transactionId)
    {
        $user = Auth::user();
        
        $transaction = Transaction::with([
            'buyer.phoneVerification',
            'seller.phoneVerification',
            'product.category',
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
            'name' => $otherParty->name(),
            'role' => $transaction->buyer_id == $user->id ? 'Seller' : 'Buyer',
            'phone' => $otherParty->phoneVerification?->phone_number ?? 'N/A',
            'avatar' => $otherParty->avatar,
            'product' => $transaction->product->title ?? 'N/A',
            'price' => $transaction->product->price ?? '0.00',
            'status' => $this->mapTransactionStatus($transaction->status),
            'is_active' => $transaction->isActive(),
        ];

        // Format messages
        $messages = $transaction->messages->map(function ($message) use ($user) {
            return [
                'id' => $message->id,
                'type' => $message->type,
                'content' => $message->content,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender->name(),
                'time' => $message->created_at->format('H:i'),
                'is_mine' => $message->sender_id == $user->id,
            ];
        });

        return Inertia::render('Chat/Conversation', [
            'chat' => $chat,
            'messages' => $messages,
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
            return response()->json(['error' => 'Cannot send messages to closed transactions'], 400);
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

        return response()->json([
            'message' => [
                'id' => $message->id,
                'type' => $message->type,
                'content' => $message->content,
                'sender_id' => $message->sender_id,
                'sender_name' => $user->name(),
                'time' => $message->created_at->format('H:i'),
                'is_mine' => true,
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
            return response()->json(['error' => 'Cannot chat on closed transactions'], 400);
        }

        // Redirect to the conversation
        return redirect()->route('chat.show', $transaction->id);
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
            'type' => $isBuyer ? 'buy' : 'sell',
            'status' => $this->mapTransactionStatus($transaction->status),
            'price' => number_format($transaction->product->price, 2),
            'created_at' => $transaction->created_at->format('Y-m-d H:i'),
            'createdBy' => $transaction->created_by_user_id,
            'currentUserId' => $user->id,
            'confirmation_deadline' => $transaction->confirmation_deadline?->format('H:i'),
            'confirmedUsers' => array_filter([
                $transaction->buyer_confirmed_at ? $transaction->buyer_id : null,
                $transaction->seller_confirmed_at ? $transaction->seller_id : null,
            ]),
            'buyer' => [
                'id' => $transaction->buyer_id,
                'name' => $transaction->buyer->name(),
                'phone' => $transaction->buyer->phoneVerification?->phone_number ?? 'N/A',
                'avatar' => $transaction->buyer->avatar ?? 'https://i.pravatar.cc/150?img=' . ($transaction->buyer->id % 10),
                'verified' => $transaction->buyer->verified ?? false,
                'isMe' => $transaction->buyer_id === $user->id
            ],
            'seller' => [
                'id' => $transaction->seller_id,
                'name' => $transaction->seller->name(),
                'phone' => $transaction->seller->phoneVerification?->phone_number ?? 'N/A',
                'avatar' => $transaction->seller->avatar ?? 'https://i.pravatar.cc/150?img=' . ($transaction->seller->id % 10),
                'verified' => $transaction->seller->verified ?? false,
                'isMe' => $transaction->seller_id === $user->id
            ],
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
                ] : null,
                'shipping_cost_on' => $transaction->deliveryDetails->shipping_cost_on,
                'shipping_time_hours' => $transaction->deliveryDetails->shipping_time_hours,
            ] : null,
            'shipping_company' => $transaction->shippingCompany ? [
                'id' => $transaction->shippingCompany->id,
                'name' => $transaction->shippingCompany->name,
                'image' => $transaction->shippingCompany->image,
                'price' => $transaction->shippingCompany->price,
                'phone' => $transaction->shippingCompany->phone,
                'email' => $transaction->shippingCompany->email,
                'website' => $transaction->shippingCompany->website,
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
    private function mapTransactionStatus($status)
    {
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
}