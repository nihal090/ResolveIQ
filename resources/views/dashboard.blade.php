
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ResolveIQ Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm border-0 p-4">

        <h2 class="text-primary">ResolveIQ Dashboard</h2>

        <h4 class="mt-3">
            Welcome, {{ auth()->user()->name }}!
        </h4>

        <p class="text-muted">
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

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger" type="submit">
                Logout
            </button>
        </form>

    </div>

</div>

</body>
</html>
