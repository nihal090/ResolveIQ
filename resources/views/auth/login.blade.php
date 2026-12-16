<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ResolveIQ - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f1f4fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .auth-card {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(20, 35, 70, .10);
        }

        .brand {
            color: #273c75;
            font-weight: 800;
        }

        .btn-primary {
            background: #273c75;
            border: none;
            padding: 12px;
        }

        .form-control {
            padding: 11px;
        }
    </style>
</head>

<body>

    <div class="auth-card">

        <h2 class="brand text-center">ResolveIQ</h2>
        <h4 class="text-center mt-3">Welcome Back!</h4>
        <p class="text-center text-muted">Login to your account</p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.authenticate') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                    placeholder="Enter email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>
            <div class="text-end mb-3">
                <a href="{{ route('password.request') }}">
                    Forgot Password?
                </a>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="remember" class="form-check-input" value="1">
                <label class="form-check-label">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Login
            </button>
        </form>

        <p class="text-center mt-4 mb-0">
            Don't have an account?
            <a href="{{ route('register') }}">Register</a>
        </p>

    </div>

</body>

</html>