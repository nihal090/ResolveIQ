<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP - ResolveIQ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow mx-auto p-4" style="max-width:450px;">
        <h3 class="text-center">Verify OTP</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <p class="text-center">Enter the 6-digit OTP sent to your email.</p>

        <form method="POST" action="{{ route('otp.verify') }}">
            @csrf

            <input type="text"
                   name="otp"
                   class="form-control mb-3"
                   placeholder="Enter 6-digit OTP"
                   maxlength="6"
                   inputmode="numeric"
                   required>

            <button class="btn btn-primary w-100">
                Verify OTP
            </button>
        </form>
    </div>
</div>

</body>
</html>
