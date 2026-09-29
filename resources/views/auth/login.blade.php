<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @if(!empty($crmSettings['favicon_path']))
        <link rel="icon" href="{{ asset('storage/'.$crmSettings['favicon_path']) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
    @endif

    <title>Login | {{ $crmSettings['company_name'] }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f8f9fa;
            color: #24292d;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* ==============================
           LEFT CAR BANNER
        ============================== */

        .login-banner {
            width: 52%;
            min-height: 100vh;
            position: relative;

            background-image:
                linear-gradient(
                    135deg,
                    rgba(70, 0, 0, 0.88),
                    rgba(115, 15, 15, 0.55)
                ),
                url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1400&q=85');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 60px;
        }

        .banner-content {
            position: relative;
            z-index: 2;
            color: #fff;
            max-width: 600px;
        }

        .brand-logo {
            width: 180px;
            height: 72px;
            border-radius: 16px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: transparent;
            border: 0;

            margin-bottom: 25px;

            font-size: 28px;
        }

        .brand-logo img,
        .mobile-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .banner-content h1 {
            font-size: 48px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .banner-content p {
            font-size: 18px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.88);
            margin-bottom: 30px;
        }

        .banner-features {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .banner-feature {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            padding: 10px 15px;

            border-radius: 50px;

            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);

            backdrop-filter: blur(8px);

            font-size: 14px;
        }

        .banner-feature i {
            font-size: 16px;
        }

        /* ==============================
           RIGHT LOGIN AREA
        ============================== */

        .login-form-area {
            width: 48%;
            min-height: 100vh;

            background: #ffffff;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 40px;
        }

        .login-form-wrapper {
            width: 100%;
            max-width: 430px;
        }

        .mobile-logo {
            display: none;
        }

        .login-heading {
            margin-bottom: 30px;
        }

        .login-heading h2 {
            font-size: 32px;
            font-weight: 750;
            color: #24292d;
            margin-bottom: 8px;
        }

        .login-heading p {
            margin: 0;
            color: #6c757d;
            font-size: 15px;
        }

        /* ==============================
           ALERT
        ============================== */

        .alert-custom {
            border: 0;
            border-radius: 12px;
            font-size: 14px;
            padding: 13px 15px;
            margin-bottom: 20px;
        }

        /* ==============================
           FORM
        ============================== */

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #343a40;
            margin-bottom: 8px;
        }

        .input-group-custom {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);

            color: #8a9198;
            font-size: 17px;

            z-index: 5;
        }

        .form-control-custom {
            width: 100%;

            height: 52px;

            border: 1px solid #dee2e6;
            border-radius: 12px;

            padding: 0 48px;

            font-size: 15px;

            color: #24292d;
            background: #ffffff;

            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: #8b0000;

            box-shadow: 0 0 0 4px rgba(139, 0, 0, 0.08);

            outline: none;
        }

        .password-toggle {
            position: absolute;

            right: 14px;
            top: 50%;

            transform: translateY(-50%);

            border: 0;
            background: transparent;

            color: #8a9198;

            font-size: 18px;

            padding: 5px;

            cursor: pointer;

            z-index: 5;
        }

        .password-toggle:hover {
            color: #8b0000;
        }

        /* ==============================
           REMEMBER / FORGOT
        ============================== */

        .login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-top: 15px;
            margin-bottom: 25px;
        }

        .form-check {
            margin: 0;
        }

        .form-check-input {
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #8b0000;
            border-color: #8b0000;
        }

        .form-check-label {
            font-size: 14px;
            color: #6c757d;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 14px;
            color: #8b0000;
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* ==============================
           LOGIN BUTTON
        ============================== */

        .login-btn {
            width: 100%;

            height: 52px;

            border: 0;
            border-radius: 12px;

            background: #8b0000;
            color: #ffffff;

            font-size: 15px;
            font-weight: 600;

            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;

            transition: all 0.25s ease;

            box-shadow: 0 8px 20px rgba(139, 0, 0, 0.18);
        }

        .login-btn:hover {
            background: #720000;

            transform: translateY(-1px);

            box-shadow: 0 12px 25px rgba(139, 0, 0, 0.25);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        /* ==============================
           FOOTER
        ============================== */

        .login-footer {
            text-align: center;

            margin-top: 28px;

            font-size: 13px;
            color: #9aa0a6;
        }

        /* ==============================
           MOBILE
        ============================== */

        @media (max-width: 767.98px) {

            .login-page {
                min-height: 100vh;
                width: 100%;

                position: relative;

                background-image:
                    linear-gradient(
                        rgba(255, 255, 255, 0.78),
                        rgba(255, 255, 255, 0.90)
                    ),
                    url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1400&q=85');

                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }

            /* Hide desktop car banner */
            .login-banner {
                display: none;
            }

            /* Full mobile area */
            .login-form-area {
                width: 100%;
                min-height: 100vh;

                padding: 25px 18px;

                background: transparent;

                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* Login card */
            .login-form-wrapper {
                width: 100%;
                max-width: 430px;

                background: rgba(255, 255, 255, 0.94);

                padding: 28px 22px;

                border-radius: 22px;

                border: 1px solid rgba(255, 255, 255, 0.8);

                box-shadow:
                    0 20px 60px rgba(0, 0, 0, 0.18);

                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
            }

            /* Mobile logo */
            .mobile-logo {
                display: flex;

                width: 170px;
                height: 64px;

                margin: 0 auto 18px;

                align-items: center;
                justify-content: center;

                border-radius: 15px;

                font-size: 26px;
            }

            .login-heading {
                text-align: center;
                margin-bottom: 25px;
            }

            .login-heading h2 {
                font-size: 27px;
            }

            .login-heading p {
                font-size: 14px;
            }

            .form-control-custom {
                height: 50px;
            }

            .login-options {
                margin-top: 14px;
                margin-bottom: 22px;
            }

            .login-btn {
                height: 50px;
            }

            .login-footer {
                margin-top: 22px;
            }
        }

        /* ==============================
           SMALL MOBILE
        ============================== */

        @media (max-width: 380px) {

            .login-form-area {
                padding: 15px 12px;
            }

            .login-form-wrapper {
                padding: 23px 17px;
                border-radius: 18px;
            }

            .login-heading h2 {
                font-size: 24px;
            }

            .login-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .forgot-link {
                align-self: flex-end;
            }
        }

        /* ==============================
           REDUCED MOTION
        ============================== */

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition: none !important;
                animation: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="login-page">

        <!-- ==============================
             LEFT CAR BANNER
        ============================== -->

        <div class="login-banner">

            <div class="banner-content">

                <div class="brand-logo">
                    <img src="{{ !empty($crmSettings['logo_path']) ? asset('storage/'.$crmSettings['logo_path']) : asset('assets/images/logo.png') }}" alt="{{ $crmSettings['company_name'] }} logo">
                </div>

                <p>
                    Manage your vehicles, rentals, customers,
                    owners, payments and fleet operations
                    from one powerful platform.
                </p>

                <div class="banner-features">

                    <div class="banner-feature">
                        <i class="bi bi-car-front"></i>
                        Fleet Management
                    </div>

                    <div class="banner-feature">
                        <i class="bi bi-calendar-check"></i>
                        Rental Management
                    </div>

                    <div class="banner-feature">
                        <i class="bi bi-people"></i>
                        Customer CRM
                    </div>

                    <div class="banner-feature">
                        <i class="bi bi-graph-up-arrow"></i>
                        Business Insights
                    </div>

                </div>

            </div>

        </div>


        <!-- ==============================
             LOGIN FORM
        ============================== -->

        <div class="login-form-area">

            <div class="login-form-wrapper">

                <!-- Mobile Logo -->

                <div class="mobile-logo">
                    <img src="{{ !empty($crmSettings['logo_path']) ? asset('storage/'.$crmSettings['logo_path']) : asset('assets/images/logo.png') }}" alt="{{ $crmSettings['company_name'] }} logo">
                </div>


                <!-- Heading -->

                <div class="login-heading">

                    <h2>
                        Welcome Back
                    </h2>

                    <p>
                        Sign in to continue to your dashboard.
                    </p>

                </div>


                <!-- Success Message -->

                @if(session('success'))

                    <div class="alert alert-success alert-custom">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('success') }}
                    </div>

                @endif


                <!-- Error Message -->

                @if($errors->any())

                    <div class="alert alert-danger alert-custom">

                        <i class="bi bi-exclamation-circle me-2"></i>

                        {{ $errors->first() }}

                    </div>

                @endif


                <!-- Login Form -->

                <form method="POST" action="{{ route('login.store') }}">

                    @csrf


                    <!-- Email -->

                    <div class="mb-3">

                        <label
                            for="email"
                            class="form-label"
                        >
                            Email Address
                        </label>

                        <div class="input-group-custom">

                            <i class="bi bi-envelope input-icon"></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control-custom @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="Enter your email address"
                                autocomplete="email"
                                required
                                autofocus
                            >

                        </div>

                        @error('email')

                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- Password -->

                    <div class="mb-3">

                        <label
                            for="password"
                            class="form-label"
                        >
                            Password
                        </label>

                        <div class="input-group-custom">

                            <i class="bi bi-lock input-icon"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control-custom @error('password') is-invalid @enderror"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="togglePassword"
                                aria-label="Show password"
                            >
                                <i class="bi bi-eye" id="passwordIcon"></i>
                            </button>

                        </div>

                        @error('password')

                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- Remember + Forgot -->

                    <div class="login-options">

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="remember"
                                value="1"
                                id="remember"
                                {{ old('remember') ? 'checked' : '' }}
                            >

                            <label
                                class="form-check-label"
                                for="remember"
                            >
                                Remember me
                            </label>

                        </div>

                        <a
                            href="{{ route('password.request') }}"
                            class="forgot-link"
                        >
                            Forgot Password?
                        </a>

                    </div>


                    <!-- Login Button -->

                    <button
                        type="submit"
                        class="login-btn"
                    >

                        <i class="bi bi-box-arrow-in-right"></i>

                        Sign In

                    </button>

                </form>


                <!-- Footer -->

                <div class="login-footer">

                    <i class="bi bi-shield-check me-1"></i>

                    Secure access to your fleet management system.

                </div>

            </div>

        </div>

    </div>


    <!-- ==============================
         JAVASCRIPT
    ============================== -->

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const togglePassword =
                document.getElementById('togglePassword');

            const password =
                document.getElementById('password');

            const passwordIcon =
                document.getElementById('passwordIcon');

            if (togglePassword && password && passwordIcon) {

                togglePassword.addEventListener('click', function () {

                    const isPassword =
                        password.getAttribute('type') === 'password';

                    password.setAttribute(
                        'type',
                        isPassword ? 'text' : 'password'
                    );

                    passwordIcon.classList.toggle(
                        'bi-eye',
                        !isPassword
                    );

                    passwordIcon.classList.toggle(
                        'bi-eye-slash',
                        isPassword
                    );

                    togglePassword.setAttribute(
                        'aria-label',
                        isPassword
                            ? 'Hide password'
                            : 'Show password'
                    );

                });

            }

        });

    </script>

</body>

</html>
