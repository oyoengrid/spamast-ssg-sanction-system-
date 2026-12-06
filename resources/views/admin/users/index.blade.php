<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | Campus Pulse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f2;
            font-family: Arial, sans-serif;
            color: #26352b;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: #123d2b;
            color: white;
            position: fixed;
            padding: 28px 18px;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 38px;
        }

        .sidebar a {
            display: block;
            color: #dce8df;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 8px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #d6a83d;
            color: #173b29;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .stat-card, .content-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            height: 100%;
        }

        .stat-number {
            font-size: 28px;
            font-weight: bold;
            margin-top: 8px;
        }

        .stat-label {
            color: #718078;
            font-size: 14px;
        }

        .table th {
            color: #65746b;
            font-size: 13px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .badge-role {
            background: #e5efe8;
            color: #205b39;
            padding: 7px 10px;
        }

        .badge-status {
            padding: 7px 10px;
        }

        .btn-gold {
            background: #d6a83d;
            color: #173b29;
            border: none;
            font-weight: bold;
        }

        .btn-gold:hover {
            background: #c3962f;
            color: #173b29;
        }

        .logout-btn {
            width: 100%;
            background: transparent;
            border: 1px solid #dce8df;
            color: white;
            padding: 11px;
            border-radius: 8px;
            margin-top: 30px;
        }

        .logout-btn:hover {
            background: #a83d35;
            border-color: #a83d35;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">CAMPUS PULSE</div>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.users.index') }}" class="active">User Management</a>
    <a href="#" onclick="alert('Student Management module will be connected next.'); return false;">Students</a>
    <a href="#" onclick="alert('Event Management module will be connected next.'); return false;">Events</a>
    <a href="#" onclick="alert('Attendance module will be connected next.'); return false;">Attendance</a>
    <a href="#" onclick="alert('Reports module will be connected next.'); return false;">Reports</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">LOG OUT</button>
    </form>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h2 class="fw-bold mb-1">User Management</h2>
            <p class="text-secondary mb-0">Manage system accounts and user access.</p>
        </div>

        <div class="text-end">
            <strong>{{ auth()->user()->name }}</strong>
            <div class="small text-secondary">Administrator</div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-lg">
            <div class="stat-card">
                <div class="stat-label">Total Users</div>
                <div class="stat-number">{{ $totalUsers }}</div>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="stat-card">
                <div class="stat-label">Administrators</div>
                <div class="stat-number">{{ $totalAdmins }}</div>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="stat-card">
                <div class="stat-label">SSG Officers</div>
                <div class="stat-number">{{ $totalOfficers }}</div>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="stat-card">
                <div class="stat-label">Advisers</div>
                <div class="stat-number">{{ $totalAdvisers }}</div>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="stat-card">
                <div class="stat-label">Students</div>
                <div class="stat-number">{{ $totalStudents }}</div>
            </div>
        </div>
    </div>

    <div class="content-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1">System Users</h5>
                <p class="text-secondary small mb-0">Search, filter, and manage registered accounts.</p>
            </div>

            <a href="{{ route('admin.users.create') }}" class="btn btn-gold px-4">
                + Add New User
            </a>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 mb-4">

            <div class="col-md-5">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search name or email..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    <option value="admin" @selected(request('role') == 'admin')>Admin</option>
                    <option value="ssg_officer" @selected(request('role') == 'ssg_officer')>SSG Officer</option>
                    <option value="adviser" @selected(request('role') == 'adviser')>Adviser</option>
                    <option value="student" @selected(request('role') == 'student')>Student</option>
                </select>
            </div>

            <div class="col-md-2">
                <select name="account_status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('account_status') == 'active')>Active</option>
                    <option value="inactive" @selected(request('account_status') == 'inactive')>Inactive</option>
                    <option value="pending" @selected(request('account_status') == 'pending')>Pending</option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-success w-100">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="badge badge-role">
                                    {{ [
                                        'admin' => 'Admin',
                                        'ssg_officer' => 'SSG Officer',
                                        'adviser' => 'Adviser',
                                        'student' => 'Student'
                                    ][$user->role] ?? $user->role }}
                                </span>
                            </td>

                            <td>
                                @if($user->account_status === 'active')
                                    <span class="badge bg-success badge-status">Active</span>
                                @elseif($user->account_status === 'pending')
                                    <span class="badge bg-warning text-dark badge-status">Pending</span>
                                @else
                                    <span class="badge bg-secondary badge-status">Inactive</span>
                                @endif
                            </td>

                            <td>{{ $user->created_at?->format('M d, Y') }}</td>

                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    @if($user->id !== auth()->id())
                                        <form method="POST"
                                              action="{{ route('admin.users.toggle-status', $user) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-warning">
                                                {{ $user->account_status === 'active' ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>

                                        @if($user->role !== 'admin')
                                            <form method="POST"
                                                  action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('Are you sure you want to delete this user account?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">
                                No user accounts found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>

    </div>

    <p class="text-secondary small mt-4">
        © {{ date('Y') }} SPAMAST SSG Sanction Management System
    </p>

</main>

</body>
</html>
