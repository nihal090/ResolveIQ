
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - ResolveIQ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .profile-card {
            max-width: 650px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .profile-icon {
            width: 85px;
            height: 85px;
            background: #e8edff;
            color: #304ffe;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: auto;
        }

        .btn-update {
            background: #304ffe;
            color: white;
            border: none;
            padding: 11px 25px;
        }

        .btn-update:hover {
            background: #203bd0;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="profile-card">

        <div class="text-center mb-4">
            <div class="profile-icon">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <h3 class="mt-3">My Profile</h3>
            <p class="text-muted">Manage your personal information</p>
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

        <form action="{{ route('customer.profile.update') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name"
                    class="form-control"
                    value="{{ old('name', $user->name) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email"
                    class="form-control"
                    value="{{ $user->email }}"
                    readonly>
                <small class="text-muted">Email address cannot be changed here.</small>
            </div>

            <div class="mb-4">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone"
                    class="form-control"
                    maxlength="15"
                    value="{{ old('phone', $user->phone) }}"
                    placeholder="Enter phone number">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('customer.dashboard') }}"
                   class="btn btn-secondary">Back</a>

                <button type="submit" class="btn btn-update">
                    Update Profile
                </button>
            </div>

        </form>
    </div>
</div>

</body>
</html>
