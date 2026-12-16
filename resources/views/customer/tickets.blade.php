<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Tickets - ResolveIQ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">My Support Tickets</h2>
                <p class="text-muted">Submit and track your support requests.</p>
            </div>

            <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">Dashboard</a>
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

        <!-- Create Ticket Form -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="mb-3">Create New Ticket</h5>

                <form action="{{ route('customer.tickets.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Problem Subject</label>
                        <input type="text" name="subject" class="form-control" value="{{ old('subject') }}"
                            placeholder="Example: Unable to login" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Problem Description</label>
                        <textarea name="description" class="form-control" rows="4"
                            placeholder="Explain your problem in detail..." required>{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Priority</label>

                        <select name="priority" class="form-select" required>
                            <option value="low" @selected(old('priority') == 'low')>Low</option>
                            <option value="medium" @selected(old('priority', 'medium') == 'medium')>Medium</option>
                            <option value="high" @selected(old('priority') == 'high')>High</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Submit Ticket
                    </button>

                </form>
            </div>
        </div>

        <!-- Customer Ticket History -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <h5 class="mb-3">My Ticket History</h5>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>Ticket ID</th>
                                <th>Subject</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Created Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($tickets as $ticket)
                                <tr>
                                    <td>#{{ $ticket->id }}</td>

                                    <td>{{ $ticket->subject }}</td>

                                    <td>
                                        {{ ucfirst($ticket->priority) }}
                                    </td>

                                    <td>
                                        @if($ticket->status == 'open')
                                            <span class="badge bg-primary">Open</span>
                                        @elseif($ticket->status == 'in_progress')
                                            <span class="badge bg-warning text-dark">In Progress</span>
                                        @elseif($ticket->status == 'resolved')
                                            <span class="badge bg-success">Resolved</span>
                                        @else
                                            <span class="badge bg-secondary">Closed</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $ticket->created_at?->format('d M Y') }}
                                    </td>

                                    <!-- View Conversation Button -->
                                    <td>
                                        <a href="{{ route('tickets.conversation', $ticket->id) }}"
                                            class="btn btn-primary btn-sm">
                                            View Conversation
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        You have not submitted any tickets yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{ $tickets->links('pagination::bootstrap-5') }}

            </div>
        </div>

    </div>

</body>

</html>