<?php

namespace App\Http\Controllers;

use App\Models\SupportCategory;
use App\Models\SupportPriority;
use App\Models\SupportTicket;
use App\Traits\MessageHelper;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SupportController extends Controller
{
    use AuthorizesRequests, MessageHelper;

    public function index()
    {
        $tickets = Auth::user()->supportTickets()
            ->with(['user', 'category', 'priority'])
            ->withCount(['messages as unread_messages_count' => function ($query) {
                $query->where('is_read', false)->where('user_id', '!=', Auth::id());
            }])
            ->with(['messages' => function ($query) {
                $query->latest()->with('user');
            }])
            ->latest()
            ->get()
            ->map(function ($ticket) {
                $ticket->latest_message = $ticket->messages->first();
                unset($ticket->messages);
                return $ticket;
            });

        return Inertia::render('Support/Index', [
            'tickets' => $tickets,
            'categories' => SupportCategory::all(),
            'priorities' => SupportPriority::all(),
        ]);
    }

    public function create(Request $request)
    {
        $chatData = null;
        
        if ($request->has('chat_id')) {
            $chatId = $request->get('chat_id');
            $user = Auth::user();
            
            // Get the transaction/chat data
            $transaction = \App\Models\Transaction::with([
                'buyer.phoneVerification',
                'seller.phoneVerification',
                'product.category'
            ])->find($chatId);
            
            if ($transaction && ($transaction->buyer_id == $user->id || $transaction->seller_id == $user->id)) {
                $otherParty = $transaction->getOtherParty($user->id);
                
                $chatData = [
                    'transaction_id' => $transaction->id,
                    'other_party_name' => $otherParty->name(),
                    'other_party_phone' => $otherParty->phoneVerification?->phone_number ?? 'N/A',
                    'product_name' => $transaction->product->name ?? 'N/A',
                    'product_price' => $transaction->product->price ?? '0.00',
                    'transaction_status' => $transaction->status,
                    'user_role' => $transaction->buyer_id == $user->id ? 'Buyer' : 'Seller',
                ];
            }
        }

        return Inertia::render('Support/Show', [
            'categories' => SupportCategory::all(),
            'priorities' => SupportPriority::all(),
            'chatData' => $chatData,
        ]);
    }

    public function show(SupportTicket $ticket)
    {
        $this->authorize('view', $ticket);

        $ticket->messages()->where('user_id', '!=', Auth::id())->update(['is_read' => true]);

        $ticket->load(['category', 'priority', 'messages.user']);

        $ticket->messages->each(function ($message) {
            $message->is_mine = $message->user_id === Auth::id();
        });

        return Inertia::render('Support/Show', [
            'ticket' => $ticket,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', SupportTicket::class);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'support_category_id' => 'required|exists:support_categories,id',
            'support_priority_id' => 'required|exists:support_priorities,id'
        ]);

        $ticket = Auth::user()->supportTickets()->create([
            'title' => $validated['title'],
            'support_category_id' => $validated['support_category_id'],
            'support_priority_id' => $validated['support_priority_id'],
            'status' => 'Pending'
        ]);

        $ticket->messages()->create([
            'content' => $validated['content'],
            'user_id' => Auth::id()
        ]);

        // Return JSON response for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $this->getMessage(Auth::user(), 'supportTicketCreated'),
                'ticket_id' => $ticket->id
            ]);
        }

        // Return redirect for regular form submissions
        return redirect()->route('support.show', $ticket);
    }

    public function update(Request $request, SupportTicket $ticket)
    {
        $this->authorize('update', $ticket);
        
        $validated = $request->validate([
            'status' => 'required|in:pending,completed,closed'
        ]);

        $ticket->update($validated);

        return back();
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $this->authorize('view', $ticket);
        
        $validated = $request->validate([
            'content' => 'required|string'
        ]);

        $ticket->messages()->create([
            'content' => $validated['content'],
            'user_id' => Auth::id()
        ]);

        return back();
    }

    /**
     * Get messages for a support ticket (API endpoint for polling)
     */
    public function getMessages(SupportTicket $ticket)
    {
        $this->authorize('view', $ticket);

        // Mark messages as read for the current user
        $ticket->messages()
            ->where('user_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Load messages with user data
        $ticket->load(['messages.user']);

        // Format messages for frontend
        $messages = $ticket->messages->map(function ($message) {
            return [
                'id' => $message->id,
                'content' => $message->content,
                'user_id' => $message->user_id,
                'user' => [
                    'id' => $message->user->id,
                    'name' => $message->user->name,
                    'avatar' => $message->user->avatar,
                ],
                'created_at' => $message->created_at->toISOString(),
                'is_mine' => $message->user_id === Auth::id(),
            ];
        });

        return response()->json([
            'messages' => $messages,
            'ticket' => [
                'id' => $ticket->id,
                'title' => $ticket->title,
                'status' => $ticket->status,
                'category' => $ticket->category,
                'priority' => $ticket->priority,
            ]
        ]);
    }
} 