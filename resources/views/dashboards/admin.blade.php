<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Campus Pulse</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #173D32;
            --dark-green: #102D25;
            --gold: #C5A45D;
            --ivory: #F8F6EF;
            --text: #26352F;
            --muted: #84918A;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--ivory);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            width: 255px;
            min-height: 100vh;
            background: var(--green);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 30px 20px;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            color: white;
            margin-bottom: 5px;
        }

        .brand span { color: var(--gold); }

        .sidebar small {
            color: rgba(255,255,255,.6);
            font-size: 11px;
        }

        .menu-title {
            color: var(--gold);
            font-size: 10px;
            letter-spacing: 2px;
            margin: 35px 0 15px;
        }

        .menu-item {
            display: block;
            padding: 12px 14px;
            margin-bottom: 7px;
            border-radius: 8px;
            color: rgba(255,255,255,.8);
            font-size: 13px;
            text-decoration: none;
            transition: .2s;
            cursor: pointer;
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
        }

        .menu-item:hover,
        .menu-item.active {
            background: rgba(255,255,255,.12);
            color: var(--gold);
        }

        .main {
            margin-left: 255px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
        }

        .role {
            background: #E9E1CF;
            color: var(--green);
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .stat-card {
            background: white;
            border: 1px solid #EEECE4;
            border-radius: 14px;
            padding: 23px;
            height: 100%;
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: var(--green);
            margin-top: 12px;
        }

        .section-card {
            background: white;
            border: 1px solid #EEECE4;
            border-radius: 14px;
            padding: 25px;
            margin-top: 25px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            margin-bottom: 18px;
        }

        .empty {
            color: var(--muted);
            font-size: 13px;
            padding: 20px 0;
        }

        .logout-btn {
            width: 100%;
            background: transparent;
            border: 1px solid rgba(255,255,255,.25);
            color: white;
            padding: 11px;
            border-radius: 8px;
            font-size: 12px;
            cursor: pointer;
        }

        .logout-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .menu-notice {
            display: none;
            margin-top: 20px;
            padding: 15px;
            background: #fff3cd;
            border-radius: 8px;
            color: #664d03;
            font-size: 13px;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                padding: 22px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">Campus <span>Pulse.</span></div>
    <small>SPAMAST STUDENT GOVERNMENT</small>

    <div class="menu-title">ADMINISTRATION</div>

    <a href="{{ route('admin.dashboard') }}" class="menu-item active">
        Dashboard
    </a>

    <!-- Connected to the existing User Management page -->
    <a href="{{ route('admin.users.index') }}" class="menu-item">
        User Management
    </a>

    <!-- Other modules will be connected as their pages are implemented -->
    <button type="button" class="menu-item" onclick="showNotice('Departments & Programs')">
        Departments & Programs
    </button>

    <button type="button" class="menu-item" onclick="showNotice('Students')">
        Students
    </button>

    <button type="button" class="menu-item" onclick="showNotice('Events & Sessions')">
        Events & Sessions
    </button>

    <button type="button" class="menu-item" onclick="showNotice('Attendance')">
        Attendance
    </button>

    <button type="button" class="menu-item" onclick="showNotice('Fines & Sanctions')">
        Fines & Sanctions
    </button>

    <button type="button" class="menu-item" onclick="showNotice('Payments')">
        Payments
    </button>

    <button type="button" class="menu-item" onclick="showNotice('Announcements')">
        Announcements
    </button>

    <button type="button" class="menu-item" onclick="showNotice('Reports')">
        Reports
    </button>

    <button type="button" class="menu-item" onclick="showNotice('Activity Logs')">
        Activity Logs
    </button>

    <div style="margin-top:45px;">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                LOG OUT
            </button>
        </form>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Admin Dashboard</h1>

            <p class="subtitle">
                Welcome, {{ auth()->user()->name }}!
                Welcome to your Campus Pulse administration panel.
            </p>
        </div>

        <span class="role">ADMINISTRATOR</span>
    </div>

    <h5 class="mb-3">System Overview</h5>

    <div class="row g-3">

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total Users</div>
                <div class="stat-number">—</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total Students</div>
                <div class="stat-number">—</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total Events</div>
                <div class="stat-number">—</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total Sanctions</div>
                <div class="stat-number">—</div>
            </div>
        </div>

    </div>

    <div id="menuNotice" class="menu-notice" role="status"></div>

    <div class="section-card">
        <div class="section-title">Recent Activities</div>

        <div class="empty">
            No recent activities to display yet.
        </div>
    </div>

    <div class="section-card">
        <div class="section-title">System Announcements</div>

        <div class="empty">
            No announcements available yet.
        </div>
    </div>

</main>

<script>
    function showNotice(moduleName) {
        const notice = document.getElementById('menuNotice');

        notice.style.display = 'block';

        notice.textContent =
            moduleName + ' is not available yet. This module will be connected during development.';

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>

</body>
</html>
