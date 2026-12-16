<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;

class AgentController extends Controller
{
    // Show assigned tickets
    public function tickets()
    {
        $tickets = Ticket::with('customer')
            ->where('assigned_to', auth()->id())
            ->latest()
            ->paginate(10);

        return view('agent.tickets', compact('tickets'));
    }

    // Update ticket status
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:in_progress,resolved',
        ]);

        $ticket = Ticket::where('id', $id)
            ->where('assigned_to', auth()->id())
            ->firstOrFail();

        $ticket->status = $request->status;
        $ticket->save();

        return back()->with(
            'success',
            'Ticket status updated successfully!'
        );
    }
}
