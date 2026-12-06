<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPAMAST | SSG Sanction System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #064e3b, #0f766e);
            color: white;
        }

        .navbar {
            background: rgba(0, 0, 0, 0.18);
            padding: 18px 8%;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px 20px;
        }

        .hero-content {
            max-width: 800px;
        }

        .hero h1 {
            font-size: clamp(32px, 6vw, 58px);
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.8;
            color: #e5e7eb;
        }

        .btn-login {
            display: inline-block;
            background: #facc15;
            color: #064e3b;
            padding: 13px 35px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            margin-top: 25px;
        }

        .btn-login:hover {
            background: #eab308;
            color: #064e3b;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #d1d5db;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand">SPAMAST | SSG</div>
    </nav>

    <main class="hero">
        <div class="hero-content">
            <h1>SSG Sanction Management System</h1>

            <p>
                Welcome to the official Student Supreme Government
                Sanction Management System of SPAMAST.
                Manage student attendance, event participation,
                sanctions, and announcements in one organized platform.
            </p>

            <a href="{{ route('login') }}" class="btn-login">
                Login to System
            </a>
        </div>
    </main>

    <footer>
        © {{ date('Y') }} SPAMAST SSG Sanction System. All Rights Reserved.
    </footer>

</body>
</html>
