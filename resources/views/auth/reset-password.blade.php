
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - ResolveIQ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f4fa;
            font-family: Arial, sans-serif;
        }
        .reset-box {
            max-width: 450px;
            margin: 100px auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,.08);
        }
        .brand {
            color: #192957;
            font-weight: bold;
        }
        .btn-primary {
            background: #192957;
            border: none;
        }
    </style>
</head>
<body>

<div class="reset-box">
    <h2 class="brand text-center">ResolveIQ</h2>
    <h4 class="text-center mt-4">Create New Password</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $email) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="password"
                   class="form-control" required minlength="8">
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm New Password</label>
            <input type="password" name="password_confirmation"
                   class="form-control" required minlength="8">
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Reset Password
        </button>
    </form>
</div>

</body>
</html>
