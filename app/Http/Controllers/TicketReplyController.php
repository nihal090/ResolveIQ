<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\TicketReply;

class TicketReplyController extends Controller
{
    // Show Ticket Conversation
    public function show($id)
    {
        $ticket = Ticket::with([
            'customer',
            'agent',
            'replies.user',
            'attachments.user'
        ])->findOrFail($id);

        $user = auth()->user();

        // Customer can view only their own ticket
        if (
            $user->role === 'customer' &&
            $ticket->customer_id != $user->id
        ) {
            abort(403);
        }

        // Agent can view only assigned tickets
        if (
            $user->role === 'agent' &&
            $ticket->assigned_to != $user->id
        ) {
            abort(403);
        }

        // Only admin, customer and agent allowed
        if (!in_array($user->role, ['admin', 'customer', 'agent'])) {
            abort(403);
        }

        return view('tickets.show', compact('ticket'));
    }

    // Store Ticket Reply
    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $ticket = Ticket::findOrFail($id);
        $user = auth()->user();

        // Customer access check
        if (
            $user->role === 'customer' &&
            $ticket->customer_id != $user->id
        ) {
            abort(403);
        }

        // Agent access check
        if (
            $user->role === 'agent' &&
            $ticket->assigned_to != $user->id
        ) {
            abort(403);
        }

        // Only admin, customer and agent can reply
        if (!in_array($user->role, ['admin', 'customer', 'agent'])) {
            abort(403);
        }

        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'message' => $validated['message'],
        ]);

        return back()->with(
            'success',
            'Reply sent successfully!'
        );
    }
}
