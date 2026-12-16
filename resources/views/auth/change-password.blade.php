<!DOCTYPE html>
<html>
<head>
    <title>Change Password - ResolveIQ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow mx-auto p-4" style="max-width:450px;">
        <h3 class="text-center">Create New Password</h3>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.change') }}">
            @csrf

            <label>New Password</label>
            <input type="password" name="password"
                   class="form-control mb-3"
                   placeholder="Enter new password" required>

            <label>Confirm Password</label>
            <input type="password" name="password_confirmation"
                   class="form-control mb-3"
                   placeholder="Confirm new password" required>

            <button class="btn btn-success w-100">
                Change Password
            </button>
        </form>
    </div>
</div>

</body>
</html>
