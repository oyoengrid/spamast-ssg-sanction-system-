<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | SPAMAST SSG Campus Pulse</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #174D38;
            --dark-green: #103B2B;
            --gold: #D6AD55;
            --cream: #F8F6EF;
            --text: #26382F;
            --muted: #718078;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--cream);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
        }

        .page-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 15px;
        }

        .register-container {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: 0.8fr 1.2fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(20, 55, 38, 0.12);
        }

        .brand-panel {
            background: linear-gradient(145deg, var(--green), var(--dark-green));
            color: white;
            padding: 55px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 50%;
            right: -110px;
            bottom: -90px;
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            border: 2px solid var(--gold);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 28px;
        }

        .brand-panel h1 {
            font-family: 'Playfair Display', serif;
            font-size: 39px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .brand-panel .gold-text {
            color: var(--gold);
        }

        .brand-panel p {
            color: rgba(255,255,255,0.78);
            line-height: 1.8;
            font-size: 14px;
        }

        .brand-footer {
            margin-top: 45px;
            font-size: 12px;
            color: rgba(255,255,255,0.6);
        }

        .form-panel {
            padding: 45px 50px;
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .form-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            color: var(--green);
            margin-bottom: 7px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        .section-title {
            color: var(--green);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid #E8EDE8;
            padding-bottom: 9px;
            margin: 22px 0 15px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #43564B;
            margin-bottom: 7px;
        }

        .form-control,
        .form-select {
            border: 1px solid #DDE5DE;
            border-radius: 9px;
            padding: 11px 13px;
            font-size: 13px;
            background-color: #FCFDFC;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(23, 77, 56, 0.10);
        }

        .form-text {
            font-size: 11px;
            color: var(--muted);
        }

        .btn-register {
            width: 100%;
            border: none;
            border-radius: 9px;
            padding: 13px;
            background: var(--green);
            color: white;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s;
            margin-top: 12px;
        }

        .btn-register:hover {
            background: var(--dark-green);
            color: white;
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: var(--muted);
        }

        .login-link a {
            color: var(--green);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .approval-note {
            background: #FFF8E8;
            border: 1px solid #F0DEB5;
            color: #72551D;
            padding: 12px 14px;
            border-radius: 9px;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        @media (max-width: 800px) {
            .register-container {
                grid-template-columns: 1fr;
                max-width: 600px;
            }

            .brand-panel {
                padding: 30px;
            }

            .brand-panel h1 {
                font-size: 30px;
            }

            .brand-footer {
                margin-top: 15px;
            }

            .form-panel {
                padding: 30px 24px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <div class="register-container">

        <!-- BRAND PANEL -->
        <div class="brand-panel">

            <div class="brand-icon">📚</div>

            <h1>Campus <span class="gold-text">Pulse.</span></h1>

            <p>
                SPAMAST Supreme Student Government
                <br>
                Student Sanction and Management System
            </p>

            <p>
                Create your student account to access your
                campus activities, attendance records,
                and sanction information.
            </p>

            <div class="brand-footer">
                © {{ date('Y') }} SPAMAST SSG. All rights reserved.
            </div>

        </div>

        <!-- REGISTRATION FORM -->
        <div class="form-panel">

            <div class="form-heading">
                <h2>Create Account</h2>
                <p>Register your student information below.</p>
            </div>

            <!-- VALIDATION ERRORS -->
            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <strong>Please check the following:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="approval-note">
                <strong>Account Approval Required</strong><br>
                Your registration will be reviewed by the Admin.
                You can log in after your account has been approved.
            </div>

            <form method="POST" action="{{ route('register.submit') }}">
                @csrf

                <div class="section-title">Personal Information</div>

                <div class="mb-3">
                    <label for="full_name" class="form-label">Complete Name *</label>
                    <input
                        type="text"
                        class="form-control @error('full_name') is-invalid @enderror"
                        id="full_name"
                        name="full_name"
                        value="{{ old('full_name') }}"
                        placeholder="Enter your complete name"
                        maxlength="150"
                        pattern="[A-Za-zÀ-ÿ\s.'-]+"
                        autocomplete="name"
                        required
                    >
                    @error('full_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="student_number" class="form-label">Student Number *</label>
                        <input
                            type="text"
                            class="form-control @error('student_number') is-invalid @enderror"
                            id="student_number"
                            name="student_number"
                            value="{{ old('student_number') }}"
                            placeholder="Enter student number"
                            maxlength="50"
                            required
                        >
                        @error('student_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="contact_number" class="form-label">Contact Number</label>
                        <input
                            type="tel"
                            class="form-control @error('contact_number') is-invalid @enderror"
                            id="contact_number"
                            name="contact_number"
                            value="{{ old('contact_number') }}"
                            placeholder="09XXXXXXXXX"
                            maxlength="20"
                        >
                        @error('contact_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address *</label>
                    <input
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        maxlength="255"
                        autocomplete="email"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="section-title">Academic Information</div>

                <div class="mb-3">
                    <label for="department_id" class="form-label">Institute / Department *</label>
                    <select
                        class="form-select @error('department_id') is-invalid @enderror"
                        id="department_id"
                        name="department_id"
                        required
                    >
                        <option value="">Select your institute</option>

                        @foreach ($departments as $department)
                            <option
                                value="{{ $department->id }}"
                                {{ old('department_id') == $department->id ? 'selected' : '' }}
                            >
                                {{ $department->code }} - {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="course" class="form-label">Course / Program *</label>
                        <input
                            type="text"
                            class="form-control @error('course') is-invalid @enderror"
                            id="course"
                            name="course"
                            value="{{ old('course') }}"
                            placeholder="Enter your course"
                            maxlength="150"
                            required
                        >
                        @error('course')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="year_level" class="form-label">Year Level *</label>
                        <select
                            class="form-select @error('year_level') is-invalid @enderror"
                            id="year_level"
                            name="year_level"
                            required
                        >
                            <option value="">Select year</option>
                            @foreach (['1st Year', '2nd Year', '3rd Year', '4th Year', '5th Year'] as $year)
                                <option
                                    value="{{ $year }}"
                                    {{ old('year_level') == $year ? 'selected' : '' }}
                                >
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                        @error('year_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="section" class="form-label">Section</label>
                    <input
                        type="text"
                        class="form-control @error('section') is-invalid @enderror"
                        id="section"
                        name="section"
                        value="{{ old('section') }}"
                        placeholder="Enter your section (optional)"
                        maxlength="50"
                    >
                    @error('section')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="section-title">Account Security</div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password *</label>
                    <input
                        type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        id="password"
                        name="password"
                        placeholder="Create a password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                    <div class="form-text">Password must contain at least 8 characters.</div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">
                        Confirm Password *
                    </label>
                    <input
                        type="password"
                        class="form-control"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Re-enter your password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <!-- No role selection is provided.
                     All public registrations are students. -->

                <button type="submit" class="btn btn-register">
                    CREATE STUDENT ACCOUNT
                </button>

            </form>

            <div class="login-link">
                Already have an account?
                <a href="{{ route('login') }}">Sign in here</a>
            </div>

        </div>

    </div>

</div>

</body>
</html>
