
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ResolveIQ | Manage Users</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #172554;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar i {
            width: 28px;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar, .content-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .content-card {
            margin-top: 25px;
        }

        .table th {
            color: #64748b;
            font-size: 13px;
            text-transform: uppercase;
        }

        .table td {
            padding: 16px 10px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .sidebar .menu-text,
            .sidebar .brand span {
                display: none;
            }

            .sidebar a {
                text-align: center;
            }

            .sidebar i {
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
        <span>ResolveIQ</span>
    </div>

    <a href="{{ route('admin.dashboard') }}">
        <i class="fa-solid fa-house"></i>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="{{ route('admin.users') }}" class="active">
        <i class="fa-solid fa-users"></i>
        <span class="menu-text">Manage Users</span>
    </a>

    <a href="#">
        <i class="fa-solid fa-headset"></i>
        <span class="menu-text">Manage Agents</span>
    </a>

    <a href="#">
        <i class="fa-solid fa-ticket"></i>
        <span class="menu-text">Manage Tickets</span>
    </a>

    <a href="#">
        <i class="fa-solid fa-chart-line"></i>
        <span class="menu-text">Reports</span>
    </a>

    <hr>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-danger w-100">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span class="menu-text">Logout</span>
        </button>
    </form>

</div>


<!-- Main Content -->
<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center">

        <div>
            <h4 class="mb-1">Manage Customers</h4>
            <small class="text-muted">Manage all registered customers</small>
        </div>

        <div>
            <strong>{{ auth()->user()->name }}</strong>
            <div class="text-success small">Administrator</div>
        </div>

    </div>


    <!-- Statistics -->
    <div class="content-card">

        <div class="d-flex align-items-center gap-3">

            <div class="bg-primary-subtle text-primary rounded p-3">
                <i class="fa-solid fa-users fa-xl"></i>
            </div>

            <div>
                <h3 class="mb-0">{{ $totalUsers }}</h3>
                <small class="text-muted">Total Customers</small>
            </div>

        </div>

    </div>


    <!-- Customer Table -->
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <h5 class="mb-0">Customer List</h5>

            <form method="GET" action="{{ route('admin.users') }}"
                  class="d-flex gap-2">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search name or email..."
                       value="{{ request('search') }}">

                <button class="btn btn-primary">
                    <i class="fa-solid fa-search"></i> Search
                </button>

            </form>

        </div>


        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif


        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Registered</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>

                            <td>{{ $user->id }}</td>

                            <td>
                                <strong>{{ $user->name }}</strong>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="badge bg-info">
                                    {{ $user->role }}
                                </span>
                            </td>

                            <td>
                                @if($user->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No customers found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $users->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

</body>
</html>
