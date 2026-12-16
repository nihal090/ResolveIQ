<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;

class CustomerController extends Controller
{
    // Show ticket form and customer's tickets
    public function tickets()
    {
        $tickets = Ticket::where('customer_id', auth()->id())
                         ->latest()
                         ->paginate(10);

        return view('customer.tickets', compact('tickets'));
    }

    // Save new ticket
    public function storeTicket(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'priority' => 'required|in:low,medium,high',
        ]);

        Ticket::create([
            'customer_id' => auth()->id(),
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'open',
        ]);

        return redirect()->route('customer.tickets')
                         ->with('success', 'Your ticket has been submitted successfully!');
    }
}