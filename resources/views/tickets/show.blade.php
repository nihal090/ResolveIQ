
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ticket Conversation - ResolveIQ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f5fa;
            font-family: Arial, sans-serif;
        }

        .chat-container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .07);
        }

        .chat-header {
            background: #172554;
            color: white;
            padding: 22px;
        }

        .chat-body {
            padding: 25px;
            min-height: 350px;
            max-height: 600px;
            overflow-y: auto;
        }

        .message {
            padding: 13px 17px;
            border-radius: 12px;
            margin-bottom: 18px;
            max-width: 75%;
            overflow-wrap: anywhere;
        }

        .my-message {
            background: #dbeafe;
            margin-left: auto;
        }

        .other-message {
            background: #f1f5f9;
            margin-right: auto;
        }

        .message small {
            display: block;
            margin-top: 7px;
            color: #64748b;
        }

        .chat-footer {
            padding: 20px;
            border-top: 1px solid #eee;
        }

        .attachment-card {
            background: #f8fafc;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <div class="chat-container">

        <!-- Header -->
        <div class="chat-header">
            <h4 class="mb-1">ResolveIQ Support Conversation</h4>

            <p class="mb-0">
                Ticket #{{ $ticket->id }} - {{ $ticket->subject }}
            </p>
        </div>

        <!-- Ticket Information -->
        <div class="p-3 bg-light">

            <strong>Customer:</strong>
            {{ $ticket->customer->name }}

            <span class="mx-3"></span>

            <strong>Agent:</strong>
            {{ $ticket->agent->name ?? 'Not Assigned' }}

            <br>

            <strong>Status:</strong>
            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}

            <span class="mx-3"></span>

            <strong>Priority:</strong>
            {{ ucfirst($ticket->priority) }}

        </div>

        <!-- Chat Body -->
        <div class="chat-body">

            <!-- Original Description -->
            <div class="mb-4">

                <strong>Original Ticket Description:</strong>

                <p class="mt-2">
                    {{ $ticket->description }}
                </p>

            </div>

            <hr>

            <!-- Conversation Messages -->
            @forelse($ticket->replies as $reply)

                <div class="message {{ $reply->user_id == auth()->id() ? 'my-message' : 'other-message' }}">

                    <strong>{{ $reply->user->name }}</strong>

                    <p class="mb-0 mt-2">
                        {{ $reply->message }}
                    </p>

                    <small>
                        {{ $reply->created_at->format('d M Y, h:i A') }}
                    </small>

                </div>

            @empty

                <div class="text-center text-muted py-5">
                    No replies yet. Start the conversation!
                </div>

            @endforelse

            <hr>

            <!-- Uploaded Attachments -->
            <div class="card mt-4 p-3 shadow-sm">

                <h5 class="mb-3">Ticket Attachments</h5>

                @forelse($ticket->attachments as $attachment)

                    <div class="attachment-card border p-3 mb-2">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <div>

                                <strong>
                                    {{ $attachment->original_name }}
                                </strong>

                                <br>

                                <small class="text-muted">
                                    Uploaded by:
                                    {{ $attachment->user->name ?? 'Unknown' }}
                                </small>

                                <br>

                                <small class="text-muted">
                                    {{ number_format(($attachment->file_size ?? 0) / 1024, 2) }} KB
                                </small>

                            </div>

                            <a href="{{ route('tickets.attachments.download', $attachment->id) }}"
                               class="btn btn-outline-primary btn-sm">
                                Download
                            </a>

                        </div>

                    </div>

                @empty

                    <p class="text-muted mb-0">
                        No attachments uploaded yet.
                    </p>

                @endforelse

            </div>

            <!-- Upload Attachment Form -->
            @if($ticket->status !== 'resolved')

                <div class="card mt-3 p-3 shadow-sm">

                    <h5 class="mb-3">Upload Attachments</h5>

                    <form action="{{ route('tickets.attachments.store', $ticket->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Select Files
                            </label>

                            <input type="file"
                                   name="attachments[]"
                                   class="form-control"
                                   multiple
                                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                                   required>

                            <small class="text-muted">
                                Maximum 5 files, each up to 5 MB.
                                Allowed: JPG, PNG, PDF, DOC, DOCX.
                            </small>

                        </div>

                        <button type="submit" class="btn btn-primary">
                            Upload Files
                        </button>

                    </form>

                </div>

            @endif

        </div>

        <!-- Chat Footer -->
        <div class="chat-footer">

            <!-- Success Message -->
            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif

            <!-- Validation Errors -->
            @if($errors->any())

                <div class="alert alert-danger">

                    @foreach($errors->all() as $error)

                        <div>{{ $error }}</div>

                    @endforeach

                </div>

            @endif

            <!-- Agent Status Update -->
            @if(auth()->user()->role === 'agent' && $ticket->status !== 'resolved')

                <div class="p-3 border rounded mb-3">

                    <h5>Update Ticket Status</h5>

                    <form action="{{ route('agent.tickets.updateStatus', $ticket->id) }}"
                          method="POST">

                        @csrf

                        <select name="status" class="form-select mb-3" required>

                            <option value="in_progress"
                                {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>
                                In Progress
                            </option>

                            <option value="resolved">
                                Resolved
                            </option>

                        </select>

                        <button type="submit" class="btn btn-success">
                            Update Status
                        </button>

                    </form>

                </div>

            @endif

            <!-- Reply Form -->
            @if($ticket->status !== 'resolved' &&
                in_array(auth()->user()->role, ['customer', 'agent']))

                <form action="{{ route('tickets.reply', $ticket->id) }}"
                      method="POST">

                    @csrf

                    <label class="form-label fw-bold">
                        Write Your Reply
                    </label>

                    <div class="input-group">

                        <textarea name="message"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Type your message..."
                                  required>{{ old('message') }}</textarea>

                        <button type="submit" class="btn btn-primary px-4">
                            Send
                        </button>

                    </div>

                </form>

            @elseif($ticket->status === 'resolved')

                <div class="alert alert-success">
                    This ticket has been resolved. Replies are closed.
                </div>

            @endif

            <!-- Back Button -->
            <div class="mt-4">

                @if(auth()->user()->role === 'admin')

                    <a href="{{ route('admin.tickets') }}"
                       class="btn btn-secondary">
                        Back to Manage Tickets
                    </a>

                @elseif(auth()->user()->role === 'agent')

                    <a href="{{ route('agent.tickets') }}"
                       class="btn btn-secondary">
                        Back to My Assigned Tickets
                    </a>

                @elseif(auth()->user()->role === 'customer')

                    <a href="{{ route('customer.tickets') }}"
                       class="btn btn-secondary">
                        Back to My Tickets
                    </a>

                @endif

            </div>

        </div>

    </div>

</body>
</html>
