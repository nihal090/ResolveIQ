<h1>ResolveIQ Agent Dashboard</h1>
<p>Welcome {{ auth()->user()->name }}</p>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ResolveIQ - Agent Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            margin: 0;
            background: #f4f7fc;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #102a56;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: #dce6f7;
            text-decoration: none;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #24549a;
            color: white;
        }

        .sidebar i {
            width: 25px;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 20px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .welcome-card {
            background: linear-gradient(120deg, #164a91, #2874c8);
            color: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 30px;
        }

        .feature-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            height: 100%;
        }

        .feature-icon {
            font-size: 28px;
            color: #1764b1;
            margin-bottom: 15px;
        }

        .feature-card h5 {
            font-weight: bold;
        }

        .logout-btn {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .logout-btn {
                position: static;
                margin-top: 20px;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <div class="brand">
            <i class="fa-solid fa-headset"></i> ResolveIQ
        </div>

        <p class="text-uppercase small text-secondary">
            Agent Menu
        </p>

        <a href="{{ route('agent.dashboard') }}" class="active">
            <i class="fa-solid fa-gauge"></i>
            Dashboard
        </a>

        <a href="{{ route('agent.tickets') }}">
            <i class="fa-solid fa-ticket"></i>
            My Assigned Tickets
        </a>

        <a href="{{ route('agent.tickets') }}">
            <i class="fa-solid fa-list-check"></i>
            Manage Tickets
        </a>

        <div class="logout-btn">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger w-100">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </button>
            </form>
        </div>

    </div>


    <!-- Main Content -->
    <div class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h4 class="mb-1">Agent Dashboard</h4>
                <small class="text-muted">
                    ResolveIQ Support Management System
                </small>
            </div>

            <div class="text-end">
                <strong>
                    {{ auth()->user()->name }}
                </strong>
                <br>
                <small class="text-success">
                    <i class="fa-solid fa-circle-check"></i>
                    Agent Account
                </small>
            </div>

        </div>


        <!-- Welcome Section -->
        <div class="welcome-card">

            <h2>
                Welcome, {{ auth()->user()->name }}!
            </h2>

            <p class="mb-0">
                Manage your assigned support tickets and help customers
                resolve their problems.
            </p>

        </div>


        <!-- Features -->
        <h4 class="mb-4">My Workspace</h4>

        <div class="row g-4">

            <!-- Assigned Tickets -->
            <div class="col-md-6 col-lg-4">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fa-solid fa-ticket"></i>
                    </div>

                    <h5>My Assigned Tickets</h5>

                    <p class="text-muted">
                        View all support tickets assigned to you by Admin.
                    </p>

                    <a href="{{ route('agent.tickets') }}"
                       class="btn btn-primary w-100">
                        View Tickets
                    </a>

                </div>

            </div>


            <!-- Manage Tickets -->
            <div class="col-md-6 col-lg-4">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fa-solid fa-list-check"></i>
                    </div>

                    <h5>Manage Tickets</h5>

                    <p class="text-muted">
                        Update ticket progress and resolve customer issues.
                    </p>

                    <a href="{{ route('agent.tickets') }}"
                       class="btn btn-outline-primary w-100">
                        Manage Tickets
                    </a>

                </div>

            </div>


            <!-- Profile -->
            <div class="col-md-6 col-lg-4">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <h5>My Profile</h5>

                    <p class="text-muted">
                        View your account information.
                    </p>

                    <button class="btn btn-outline-secondary w-100"
                            disabled>
                        Coming Soon
                    </button>

                </div>

            </div>

        </div>


        <!-- Account Information -->
        <div class="feature-card mt-4">

            <h5 class="mb-3">
                <i class="fa-solid fa-user-circle text-primary"></i>
                Account Information
            </h5>

            <p>
                <strong>Name:</strong>
                {{ auth()->user()->name }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ auth()->user()->email }}
            </p>

            <p class="mb-0">
                <strong>Role:</strong>
                {{ ucfirst(auth()->user()->role) }}
            </p>

        </div>

    </div>

</body>
</html>
