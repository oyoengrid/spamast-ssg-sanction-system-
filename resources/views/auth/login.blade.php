<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SPAMAST SSG Campus Pulse</title>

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

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: var(--ivory);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(23, 61, 50, 0.12);
        }

        .brand-panel {
            background: linear-gradient(145deg, var(--green), var(--dark-green));
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before,
        .brand-panel::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(197, 164, 93, 0.22);
            border-radius: 50%;
            width: 350px;
            height: 350px;
        }

        .brand-panel::before {
            right: -180px;
            top: -120px;
        }

        .brand-panel::after {
            left: -200px;
            bottom: -180px;
            width: 420px;
            height: 420px;
        }

        .brand-content,
        .brand-footer {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            width: 65px;
            height: 65px;
            border: 1px solid var(--gold);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 23px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 35px;
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 43px;
            line-height: 1.2;
            margin-bottom: 18px;
        }

        .brand-title span {
            color: var(--gold);
        }

        .brand-description {
            color: rgba(255,255,255,0.72);
            font-size: 14px;
            line-height: 1.9;
            max-width: 350px;
        }

        .brand-footer {
            color: rgba(255,255,255,0.55);
            font-size: 11px;
            letter-spacing: 1px;
        }

        .login-panel {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .welcome-label {
            color: #A4874A;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .login-heading {
            font-family: 'Playfair Display', serif;
            color: var(--text);
            font-size: 34px;
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 35px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 9px;
        }

        .form-control {
            border: 1px solid #E4E8E3;
            border-radius: 10px;
            padding: 13px 15px;
            font-size: 13px;
            background: #FCFCFA;
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(197,164,93,0.13);
            background: white;
        }

        .login-btn {
            background: var(--green);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px;
            width: 100%;
            font-size: 13px;
            font-weight: 700;
            margin-top: 12px;
            transition: 0.2s;
        }

        .login-btn:hover {
            background: var(--dark-green);
            color: var(--gold);
            transform: translateY(-1px);
        }

        .register-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: var(--green);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .register-link:hover {
            color: #A4874A;
            text-decoration: underline;
        }

        .security-note {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            margin-top: 28px;
        }

        .alert {
            font-size: 12px;
            border-radius: 9px;
        }

        @media (max-width: 768px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .brand-panel {
                padding: 35px;
                min-height: 300px;
            }

            .brand-title {
                font-size: 32px;
            }

            .brand-footer {
                margin-top: 35px;
            }

            .login-panel {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="brand-panel">
        <div class="brand-content">

            <div class="brand-logo">SSG</div>

            <div class="welcome-label" style="color: var(--gold);">
                SPAMAST Student Government
            </div>

            <h1 class="brand-title">
                Campus <span>Pulse.</span>
            </h1>

            <p class="brand-description">
                A centralized attendance, sanction, and payment
                management platform for the SPAMAST Student
                Supreme Government.
            </p>

        </div>

        <div class="brand-footer">
            SPAMAST SSG MANAGEMENT SYSTEM
            <br>
            ATTENDANCE • ACCOUNTABILITY • TRANSPARENCY
        </div>
    </div>

    <div class="login-panel">

        <div class="welcome-label">WELCOME BACK</div>

        <h2 class="login-heading">Sign in to your account</h2>

        <p class="login-subtitle">
            Enter your account credentials to continue.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="mb-4">
                <label for="email" class="form-label">EMAIL ADDRESS</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email address"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">PASSWORD</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="form-check mb-3">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    value="1"
                    id="remember"
                >

                <label class="form-check-label" for="remember"
                       style="font-size: 12px; color: var(--muted);">
                    Remember me
                </label>
            </div>

            <button type="submit" class="login-btn">
                SIGN IN TO DASHBOARD →
            </button>
        </form>

        <a href="{{ route('register') }}" class="register-link">
            Don't have an account? Create Student Account
        </a>

        <div class="security-note">
            Authorized SPAMAST SSG accounts only.
            <br>
            Your account is protected by secure authentication.
        </div>

    </div>

</div>

</body>
</html>
