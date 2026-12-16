
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use Illuminate\Support\Facades\Storage;

class TicketAttachmentController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'attachments' => 'required|array|max:5',
            'attachments.*' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        $ticket = Ticket::findOrFail($id);
        $user = auth()->user();

        // Check ticket access
        if ($user->role === 'customer' &&
            $ticket->customer_id != $user->id) {
            abort(403);
        }

        if ($user->role === 'agent' &&
            $ticket->assigned_to != $user->id) {
            abort(403);
        }

        foreach ($request->file('attachments') as $file) {

            $path = $file->store('ticket-attachments');

            TicketAttachment::create([
                'ticket_id' => $ticket->id,
                'user_id' => $user->id,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        return back()->with('success', 'Attachments uploaded successfully!');
    }
}
