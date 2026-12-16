
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - ResolveIQ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .password-card {
            max-width: 550px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .btn-update {
            background: #304ffe;
            color: white;
            border: none;
            padding: 10px 25px;
        }

        .btn-update:hover {
            background: #203bd0;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="password-card">

        <h3 class="text-primary fw-bold text-center mb-2">
            Change Password
        </h3>

        <p class="text-muted text-center mb-4">
            Update your account password securely.
        </p>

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

        <form action="{{ route('customer.password.update') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input type="password"
                       name="current_password"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       minlength="8"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm New Password</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       minlength="8"
                       required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('customer.dashboard') }}"
                   class="btn btn-secondary">
                    Back
                </a>

                <button type="submit" class="btn btn-update">
                    Update Password
                </button>
            </div>

        </form>

    </div>

</div>

</body>
</html>
