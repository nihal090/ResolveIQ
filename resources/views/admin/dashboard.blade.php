<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ResolveIQ | Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #172554;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            color: white;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
            transition: .3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar a i {
            width: 28px;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px 30px;
        }

        .topbar {
            background: white;
            padding: 18px 22px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .04);
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-card h3 {
            font-size: 28px;
            font-weight: bold;
            margin-top: 18px;
        }

        .stat-card p {
            color: #64748b;
            margin-bottom: 0;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            margin-top: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
        }

        .logout-btn {
            border: none;
            background: #dc3545;
            color: white;
            padding: 10px 17px;
            border-radius: 7px;
        }

        .logout-btn:hover {
            background: #bb2d3b;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .sidebar .brand,
            .sidebar .menu-text {
                display: none;
            }

            .sidebar a {
                text-align: center;
                padding: 14px 5px;
            }

            .sidebar a i {
                width: auto;
            }

            .main-content {
                margin-left: 70px;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <div class="brand">
            <i class="fa-solid fa-headset"></i>
            <span class="menu-text">ResolveIQ</span>
        </div>

        <p class="text-uppercase text-secondary small px-3">
            Main Menu
        </p>

        <a href="{{ route('admin.dashboard') }}" class="active">
            <i class="fa-solid fa-house"></i>
            <span class="menu-text">Dashboard</span>
        </a>

        <a href="{{ route('admin.users') }}">
            <i class="fa-solid fa-users"></i>
            <span class="menu-text">Manage Users</span>
        </a>

        <a href="{{ route('admin.agents') }}">
            <i class="fa-solid fa-headset"></i>
            <span class="menu-text">Manage Agents</span>
        </a>

        <a href="{{ route('admin.tickets') }}">
            <i class="fa-solid fa-ticket"></i>
            <span class="menu-text">Manage Tickets</span>
        </a>

        <a href="{{ route('admin.reports') }}">
            <i class="fa-solid fa-chart-line"></i>
            <span class="menu-text">Reports</span>
        </a>

        <a href="{{ route('admin.settings') }}">
            <i class="fa-solid fa-gear"></i>
            <span class="menu-text">Settings</span>
        </a>

        <hr class="border-secondary">

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="logout-btn w-100">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span class="menu-text">Logout</span>
            </button>
        </form>

    </div>


    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar">

            <div>
                <h4 class="mb-1">Admin Dashboard</h4>
                <small class="text-muted">Welcome to ResolveIQ Management System</small>
            </div>

            <div class="text-end">
                <strong>{{ auth()->user()->name }}</strong>
                <div>
                    <small class="text-success">Administrator</small>
                </div>
            </div>

        </div>


        <!-- Welcome -->
        <div class="mb-4">
            <h3>Hello, {{ auth()->user()->name }} 👋</h3>
            <p class="text-muted">
                Here's what's happening with your support platform.
            </p>
        </div>


        <!-- Statistics Cards -->
        <div class="row g-4">

            <div class="col-md-6 col-xl-4">
                <div class="stat-card">
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3>{{ $totalCustomers }}</h3>
                    <p>Total Customers</p>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="stat-card">
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <h3>{{ $totalAgents }}</h3>
                    <p>Total Agents</p>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="stat-card">
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="fa-solid fa-ticket"></i>
                    </div>
                    <h3>{{ $totalTickets }}</h3>
                    <p>Total Tickets</p>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="stat-card">
                    <div class="stat-icon bg-danger-subtle text-danger">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <h3>{{ $openTickets }}</h3>
                    <p>Open Tickets</p>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="stat-card">
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="fa-solid fa-spinner"></i>
                    </div>
                    <h3>{{ $inProgressTickets }}</h3>
                    <p>In Progress Tickets</p>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="stat-card">
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <h3>{{ $resolvedTickets }}</h3>
                    <p>Resolved Tickets</p>
                </div>
            </div>

        </div>


        <!-- Recent Tickets -->
        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Recent Tickets</h5>

                <a href="{{ route('admin.tickets') }}" class="btn btn-primary btn-sm">
                    View All Tickets
                </a>
            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Ticket ID</th>
                            <th>Customer</th>
                            <th>Subject</th>
                            <th>Agent</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentTickets as $ticket)

                            <tr>
                                <td>#{{ $ticket->id }}</td>

                                <td>
                                    {{ $ticket->customer->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $ticket->subject }}
                                </td>

                                <td>
                                    {{ $ticket->agent->name ?? 'Not Assigned' }}
                                </td>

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
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($ticket->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $ticket->created_at->format('d M Y') }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No tickets available.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>