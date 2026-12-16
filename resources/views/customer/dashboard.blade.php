<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ResolveIQ Customer Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fc;
            font-family: Arial, sans-serif;
        }

        .dashboard-card {
            border-radius: 15px;
            border: none;
        }

        .feature-card {
            border: none;
            border-radius: 12px;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <!-- Welcome Section -->
        <div class="card dashboard-card shadow-sm p-4 mb-4">

            <h2 class="text-primary fw-bold">
                ResolveIQ Customer Dashboard
            </h2>

            <h4 class="mt-3">
                Welcome {{ auth()->user()->name }}!
            </h4>

            <p class="text-muted mb-2">
                Your account is successfully logged in.
            </p>

            <p>
                <strong>Email:</strong>
                {{ auth()->user()->email }}
            </p>

            <p>
                <strong>Role:</strong>
                {{ auth()->user()->role }}
            </p>

        </div>

        <!-- Dashboard Features -->
        <h4 class="mb-3">My Services</h4>

        <div class="row g-4">

            <!-- Support Tickets -->
            <div class="col-md-4">
                <div class="card feature-card shadow-sm p-4 h-100">

                    <h5 class="text-primary">My Support Tickets</h5>

                    <p class="text-muted">
                        Create a new support ticket and track your existing problems.
                    </p>

                    <a href="{{ route('customer.tickets') }}" class="btn btn-outline-primary mt-auto">
                        My Support Tickets
                    </a>

                </div>
            </div>

            <!-- Profile -->
            <div class="col-md-4">
                <div class="card feature-card shadow-sm p-4 h-100">

                    <h5 class="text-success">My Profile</h5>

                    <p class="text-muted">
                        View and update your personal account information.
                    </p>

                    <a href="{{ route('customer.profile') }}" class="btn btn-outline-success mt-auto">
                        View My Profile
                    </a>

                </div>
                <!-- Change Password -->
                <div class="col-md-4">
                    <div class="card feature-card shadow-sm p-4 h-100">

                        <h5 class="text-danger">Change Password</h5>

                        <p class="text-muted">
                            Update your password to keep your account secure.
                        </p>

                        <a href="{{ route('customer.password') }}" class="btn btn-outline-danger mt-auto">
                            Change Password
                        </a>

                    </div>
                </div>
            </div>

            <!-- Support -->
            <div class="col-md-4">
                <div class="card feature-card shadow-sm p-4 h-100">

                    <h5 class="text-warning">Help & Support</h5>

                    <p class="text-muted">
                        Get help with your account and support requests.
                    </p>

                    <button class="btn btn-outline-warning mt-auto" disabled>
                        Coming Soon
                    </button>

                </div>
            </div>

        </div>

        <!-- Logout -->
        <div class="mt-4">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn btn-danger">
                    Logout
                </button>
            </form>

        </div>

    </div>

</body>

</html>