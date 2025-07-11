<?php

namespace App\Http\Controllers;

use App\Models\SupportCategory;
use App\Models\SupportPriority;
use App\Models\SupportTicket;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SupportController extends Controller
{
    use AuthorizesRequests;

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

    public function create()
    {
        return Inertia::render('Support/Show', [
            'categories' => SupportCategory::all(),
            'priorities' => SupportPriority::all(),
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

        return redirect()->route('support.show', $ticket);
    }

    public function update(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,completed,closed'
        ]);

        $ticket->update($validated);

        return back();
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'content' => 'required|string'
        ]);

        $ticket->messages()->create([
            'content' => $validated['content'],
            'user_id' => Auth::id()
        ]);

        return back();
    }
} 