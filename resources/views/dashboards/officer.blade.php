<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSG Officer Dashboard | Campus Pulse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #173f35;
            --green-light: #245b4c;
            --gold: #c5a45b;
            --ivory: #f7f5ed;
            --charcoal: #28332f;
        }

        body {
            margin: 0;
            background: var(--ivory);
            color: var(--charcoal);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            width: 255px;
            min-height: 100vh;
            position: fixed;
            background: var(--green);
            color: white;
            padding: 28px 18px;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            color: var(--gold);
        }

        .brand-subtitle {
            color: #d5ddd8;
            font-size: 12px;
            letter-spacing: 2px;
        }

        .nav-label {
            color: #b7c8bf;
            font-size: 11px;
            letter-spacing: 1.5px;
            margin: 35px 12px 12px;
        }

        .nav-link {
            color: #e8eee9;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 6px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--green-light);
            color: var(--gold);
        }

        .main {
            margin-left: 255px;
            padding: 30px 38px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            color: var(--green);
            font-size: 30px;
        }

        .welcome {
            color: #78817b;
            font-size: 14px;
        }

        .role-tag {
            background: #e9dfc5;
            color: var(--green);
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .stat-card, .section-card {
            background: white;
            border: 1px solid #eee9dc;
            border-radius: 14px;
            padding: 23px;
            box-shadow: 0 4px 15px rgba(30, 55, 45, .04);
        }

        .stat-label {
            color: #78817b;
            font-size: 13px;
        }

        .stat-number {
            color: var(--green);
            font-size: 30px;
            font-weight: 700;
            margin-top: 12px;
        }

        .section-card {
            margin-top: 25px;
        }

        .section-title {
            color: var(--green);
            font-family: 'Playfair Display', serif;
            font-size: 21px;
        }

        .empty-state {
            text-align: center;
            color: #89928c;
            padding: 35px 10px;
        }

        .logout-btn {
            width: 100%;
            background: transparent;
            color: #f1d9d2;
            border: 1px solid #698278;
            border-radius: 9px;
            padding: 10px;
            margin-top: 25px;
        }

        .logout-btn:hover {
            background: #8a3d36;
            color: white;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                padding: 22px;
            }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="text-center mb-4">
        <div class="brand">Campus Pulse</div>
        <div class="brand-subtitle">SSG SANCTION SYSTEM</div>
    </div>

    <div class="nav-label">MAIN MENU</div>
    <a href="{{ route('officer.dashboard') }}" class="nav-link active d-block">Dashboard</a>
    <div class="nav-link">Students</div>
    <div class="nav-link">Events & Sessions</div>
    <div class="nav-link">Attendance</div>
    <div class="nav-link">Fines & Sanctions</div>
    <div class="nav-link">Announcements</div>
    <div class="nav-link">Reports</div>

    <div class="nav-label">ACCOUNT</div>
    <div class="nav-link">My Profile</div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">Log Out</button>
    </form>
</aside>

<main class="main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="welcome">Welcome back, SSG Officer!</div>
            <h1 class="page-title">Officer Dashboard</h1>
        </div>
        <span class="role-tag">SSG OFFICER</span>
    </div>

    <div class="row g-3">
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-label">Total Students</div>
                <div class="stat-number">0</div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-label">Total Events</div>
                <div class="stat-number">0</div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-label">Attendance Records</div>
                <div class="stat-number">0</div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-label">Unpaid Sanctions</div>
                <div class="stat-number">₱0.00</div>
            </div>
        </div>
    </div>

    <div class="section-card">
        <h2 class="section-title">Recent Activities</h2>
        <div class="empty-state">
            <p class="mb-1">No recent activities yet.</p>
            <small>System activities will appear here once records are created.</small>
        </div>
    </div>

    <div class="section-card">
        <h2 class="section-title">Upcoming Events</h2>
        <div class="empty-state">
            <p class="mb-1">No upcoming events yet.</p>
            <small>Your scheduled SSG activities will appear here.</small>
        </div>
    </div>
</main>

</body>
</html>
