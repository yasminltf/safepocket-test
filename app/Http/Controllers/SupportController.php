<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SupportController extends Controller
{
    public function index()
    {
        $tickets = auth()->user()->supportTickets()
            ->with(['messages.user'])
            ->latest()
            ->get();

        return Inertia::render('Support/Index', [
            'tickets' => $tickets
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'priority' => 'required|in:Low,Medium,High'
        ]);

        $ticket = auth()->user()->supportTickets()->create([
            'title' => $validated['title'],
            'priority' => $validated['priority'],
            'status' => 'pending'
        ]);

        $ticket->messages()->create([
            'content' => $validated['content'],
            'user_id' => auth()->id()
        ]);

        return back();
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
            'user_id' => auth()->id()
        ]);

        return back();
    }
} 