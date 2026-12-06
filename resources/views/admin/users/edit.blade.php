<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | Campus Pulse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f2; font-family: Arial, sans-serif; color: #26352b; }
        .sidebar { width: 245px; min-height: 100vh; background: #123d2b; color: white; position: fixed; padding: 28px 18px; }
        .brand { font-size: 21px; font-weight: bold; margin-bottom: 38px; }
        .sidebar a { display: block; color: #dce8df; text-decoration: none; padding: 13px 15px; border-radius: 9px; margin-bottom: 8px; }
        .sidebar a.active, .sidebar a:hover { background: #d6a83d; color: #173b29; }
        .main { margin-left: 245px; padding: 35px; }
        .content-card { background: white; border-radius: 14px; padding: 28px; box-shadow: 0 3px 15px rgba(0,0,0,.04); max-width: 850px; }
        .btn-gold { background: #d6a83d; color: #173b29; border: none; font-weight: bold; }
        .btn-gold:hover { background: #c3962f; color: #173b29; }
        .logout-btn { width: 100%; background: transparent; border: 1px solid #dce8df; color: white; padding: 11px; border-radius: 8px; margin-top: 30px; }
        @media(max-width:768px) {
            .sidebar { position: relative; width: 100%; min-height: auto; }
            .main { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">CAMPUS PULSE</div>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.users.index') }}" class="active">User Management</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">LOG OUT</button>
    </form>
</aside>

<main class="main">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit User Account</h2>
        <p class="text-secondary">Update account information and access permissions.</p>
    </div>

    <div class="content-card">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Full Name</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $user->name) }}"
                       required maxlength="255">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email', $user->email) }}"
                       required maxlength="255">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">New Password</label>
                    <input type="password" name="password" class="form-control"
                           minlength="8" autocomplete="new-password">
                    <small class="text-secondary">Leave blank to keep the current password.</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Confirm New Password</label>
                    <input type="password" name="password_confirmation"
                           class="form-control" minlength="8"
                           autocomplete="new-password">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">User Role</label>
                    <select name="role" class="form-select" required>
                        <option value="admin" @selected(old('role', $user->role) == 'admin')>Admin</option>
                        <option value="ssg_officer" @selected(old('role', $user->role) == 'ssg_officer')>SSG Officer</option>
                        <option value="adviser" @selected(old('role', $user->role) == 'adviser')>Adviser</option>
                        <option value="student" @selected(old('role', $user->role) == 'student')>Student</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Account Status</label>
                    <select name="account_status" class="form-select" required>
                        <option value="active" @selected(old('account_status', $user->account_status) == 'active')>Active</option>
                        <option value="inactive" @selected(old('account_status', $user->account_status) == 'inactive')>Inactive</option>
                        <option value="pending" @selected(old('account_status', $user->account_status) == 'pending')>Pending</option>
                    </select>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-gold px-4">Save Changes</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>

    </div>

</main>
</body>
</html>
