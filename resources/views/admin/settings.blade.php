<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Settings - ResolveIQ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .header {
            background: #172554;
            color: white;
            padding: 25px 30px;
        }

        .settings-card {
            background: white;
            border: none;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        .form-label {
            font-weight: 600;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            padding: 11px 25px;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>ResolveIQ - Admin Settings</h2>
        <p class="mb-0">Manage your account information and password</p>
    </div>

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3>Account Settings</h3>
                <p class="text-muted">Update your personal information.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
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

        <div class="settings-card">

            <h5 class="mb-4">Update Profile</h5>

            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', auth()->user()->name) }}"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Email Address</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', auth()->user()->email) }}"
                           required>
                </div>

                <hr class="my-4">

                <h5 class="mb-3">Change Password</h5>

                <p class="text-muted">
                    Leave these fields empty if you do not want to change your password.
                </p>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Enter new password">
                </div>

                <div class="mb-4">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Confirm new password">
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>

            </form>

        </div>

    </div>

</body>
</html>
