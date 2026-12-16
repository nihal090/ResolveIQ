<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assigned Tickets - ResolveIQ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fc;
            font-family: Arial, sans-serif;
        }

        .header {
            background: #102a56;
            color: white;
            padding: 22px 30px;
        }

        .main-content {
            padding: 30px;
        }

        .ticket-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
            margin-bottom: 20px;
        }

        .ticket-id {
            color: #64748b;
            font-size: 13px;
        }

        .description {
            color: #64748b;
        }

        .status-open {
            background: #fff3cd;
            color: #856404;
        }

        .status-in_progress {
            background: #cfe2ff;
            color: #084298;
        }

        .status-resolved {
            background: #d1e7dd;
            color: #0f5132;
        }
    </style>
</head>

<body>

    <div class="header">
        <h3 class="mb-1">ResolveIQ - Agent Panel</h3>
        <p class="mb-0">Manage your assigned support tickets</p>
    </div>

    <div class="container-fluid main-content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3>My Assigned Tickets</h3>
                <p class="text-muted">
                    Welcome {{ auth()->user()->name }}
                </p>
            </div>

            <a href="{{ route('agent.dashboard') }}" class="btn btn-outline-primary">
                Back to Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @forelse($tickets as $ticket)

            <div class="card ticket-card">
                <div class="card-body p-4">

                    <div class="row align-items-start">

                        <div class="col-md-8">

                            <span class="ticket-id">
                                Ticket #{{ $ticket->id }}
                            </span>

                            <h5 class="mt-2">
                                {{ $ticket->subject }}
                            </h5>

                            <p class="description">
                                {{ $ticket->description }}
                            </p>

                            <p class="mb-2">
                                <strong>Customer:</strong>
                                {{ $ticket->customer->name ?? 'Customer not found' }}
                            </p>

                            <p class="mb-2">
                                <strong>Email:</strong>
                                {{ $ticket->customer->email ?? 'N/A' }}
                            </p>

                            <p class="mb-2">
                                <strong>Priority:</strong>
                                {{ ucfirst($ticket->priority) }}
                            </p>

                            <p class="mb-3">
                                <strong>Created:</strong>
                                {{ $ticket->created_at->format('d M Y') }}
                            </p>

                            <!-- View Conversation Button -->
                            <a href="{{ route('tickets.conversation', $ticket->id) }}" class="btn btn-primary btn-sm">
                                View Conversation
                            </a>

                        </div>

                        <div class="col-md-4 mt-3 mt-md-0">

                            <p>
                                <strong>Current Status:</strong><br>

                                <span class="badge status-{{ $ticket->status }} p-2">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                            </p>

                            @if($ticket->status !== 'resolved')

                                <form method="POST" action="{{ route('agent.tickets.updateStatus', $ticket->id) }}">

                                    @csrf

                                    <label class="form-label">
                                        Update Ticket Status
                                    </label>

                                    <select name="status" class="form-select mb-3" required>
                                        <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>
                                            In Progress
                                        </option>

                                        <option value="resolved">
                                            Resolved
                                        </option>
                                    </select>

                                    <button type="submit" class="btn btn-primary w-100">
                                        Update Status
                                    </button>

                                </form>

                            @else

                                <div class="alert alert-success">
                                    This ticket has been resolved.
                                </div>

                            @endif

                        </div>

                    </div>

                </div>
            </div>

        @empty

            <div class="card ticket-card">
                <div class="card-body text-center py-5">
                    <h5>No Assigned Tickets</h5>
                    <p class="text-muted mb-0">
                        Admin has not assigned any tickets to you yet.
                    </p>
                </div>
            </div>

        @endforelse

        <div class="mt-4">
            {{ $tickets->links('pagination::bootstrap-5') }}
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-danger">
                Logout
            </button>
        </form>

    </div>

</body>

</html>