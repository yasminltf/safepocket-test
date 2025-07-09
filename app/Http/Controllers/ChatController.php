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
                'product' => $transaction->product->name ?? 'N/A',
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
            'product' => $transaction->product->name ?? 'N/A',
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
            'transaction' => $transaction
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

    public function createOrGetChat($transactionId)
    {
        $user = Auth::user();
        
        $transaction = Transaction::findOrFail($transactionId);

        // Check if user is part of this transaction
        if ($transaction->buyer_id != $user->id && $transaction->seller_id != $user->id) {
            abort(403, 'Unauthorized access to this conversation');
        }

        // Check if transaction is still active
        if (!$transaction->isActive()) {
            return response()->json(['error' => 'Cannot chat on closed transactions'], 400);
        }

        // Redirect to the conversation
        return redirect()->route('chat.show', $transactionId);
    }

    private function truncateMessage($message, $length = 35)
    {
        return strlen($message) > $length ? substr($message, 0, $length) . '...' : $message;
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
                return 'payment_confirmed';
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
}