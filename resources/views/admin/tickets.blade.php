<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Tickets - ResolveIQ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container-fluid py-5 px-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">Manage Tickets</h2>
                <p class="text-muted">View and assign customer support tickets.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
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

        <!-- Total Tickets -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">Total Tickets</p>
                        <h3 class="fw-bold">{{ $totalTickets }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">

                <form method="GET" action="{{ route('admin.tickets') }}">
                    <div class="row g-2">

                        <div class="col-md-6">
                            <input type="text" name="search" class="form-control"
                                placeholder="Search subject, customer name or email" value="{{ request('search') }}">
                        </div>

                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="open" @selected(request('status') == 'open')>Open</option>
                                <option value="in_progress" @selected(request('status') == 'in_progress')>In Progress
                                </option>
                                <option value="resolved" @selected(request('status') == 'resolved')>Resolved</option>
                                <option value="closed" @selected(request('status') == 'closed')>Closed</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <button class="btn btn-primary w-100">Search / Filter</button>
                        </div>

                    </div>
                </form>

            </div>
        </div>

        <!-- Tickets Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Subject</th>
                                <th>Conversation</th>
                                <th>Customer</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Assigned Agent</th>
                                <th>Assign Agent</th>
                                <th>Date</th>

                            </tr>
                        </thead>

                        <tbody>

                            @forelse($tickets as $ticket)

                                <tr>
                                    <td>
                                        <a href="{{ route('tickets.conversation', $ticket->id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fa-solid fa-comments"></i>
                                            View Conversation
                                        </a>
                                    </td>
                                    <td>{{ $ticket->id }}</td>

                                    <td>{{ $ticket->subject }}</td>

                                    <td>
                                        {{ $ticket->customer?->name ?? 'Unknown' }}
                                        <br>
                                        <small class="text-muted">
                                            {{ $ticket->customer?->email ?? '' }}
                                        </small>
                                    </td>

                                    <td>
                                        @if($ticket->priority == 'high')
                                            <span class="badge bg-danger">High</span>
                                        @elseif($ticket->priority == 'low')
                                            <span class="badge bg-secondary">Low</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Medium</span>
                                        @endif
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
                                        {{ $ticket->agent?->name ?? 'Not Assigned' }}
                                    </td>

                                    <td>
                                        @if(in_array($ticket->status, ['open', 'in_progress']))
                                            <form method="POST" action="{{ route('admin.tickets.assign', $ticket->id) }}">
                                                @csrf

                                                <select name="assigned_to" class="form-select form-select-sm mb-2" required>
                                                    <option value="">Select Agent</option>

                                                    @foreach($agents as $agent)
                                                        <option value="{{ $agent->id }}"
                                                            @selected($ticket->assigned_to == $agent->id)>
                                                            {{ $agent->name }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <button type="submit" class="btn btn-sm btn-primary">
                                                    Assign
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">Ticket closed/resolved</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $ticket->created_at?->format('d M Y') }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        No tickets found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

                {{ $tickets->appends(request()->query())->links('pagination::bootstrap-5') }}

            </div>
        </div>

    </div>

</body>

</html>