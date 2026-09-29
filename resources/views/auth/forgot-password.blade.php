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

    <title>Forgot Password | {{ $crmSettings['company_name'] }}</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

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

        .auth-page {
            min-height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* ==============================
           LEFT BANNER
        ============================== */

        .auth-banner {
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
            width: 58px;
            height: 58px;

            border-radius: 16px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: rgba(255, 255, 255, 0.15);

            border: 1px solid rgba(255, 255, 255, 0.25);

            backdrop-filter: blur(10px);

            margin-bottom: 25px;

            font-size: 28px;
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

        /* ==============================
           RIGHT AREA
        ============================== */

        .auth-form-area {
            width: 48%;
            min-height: 100vh;

            background: #fff;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 40px;
        }

        .auth-form-wrapper {
            width: 100%;
            max-width: 430px;
        }

        .mobile-logo {
            display: none;
        }

        /* ==============================
           HEADING
        ============================== */

        .auth-heading {
            margin-bottom: 30px;
        }

        .auth-heading h2 {
            font-size: 32px;
            font-weight: 750;

            color: #24292d;

            margin-bottom: 8px;
        }

        .auth-heading p {
            margin: 0;

            color: #6c757d;

            font-size: 15px;

            line-height: 1.6;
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

        .input-wrapper {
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

            padding: 0 18px 0 48px;

            font-size: 15px;

            color: #24292d;

            background: #fff;

            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: #8b0000;

            box-shadow:
                0 0 0 4px rgba(139, 0, 0, 0.08);

            outline: none;
        }

        .form-control-custom::placeholder {
            color: #adb5bd;
        }

        /* ==============================
           BUTTON
        ============================== */

        .auth-btn {
            width: 100%;

            height: 52px;

            border: 0;

            border-radius: 12px;

            background: #8b0000;

            color: #fff;

            font-size: 15px;

            font-weight: 600;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            transition: all 0.25s ease;

            box-shadow:
                0 8px 20px rgba(139, 0, 0, 0.18);
        }

        .auth-btn:hover {
            background: #720000;

            transform: translateY(-1px);

            box-shadow:
                0 12px 25px rgba(139, 0, 0, 0.25);
        }

        .auth-btn:active {
            transform: translateY(0);
        }

        /* ==============================
           BACK TO LOGIN
        ============================== */

        .back-login {
            display: flex;

            align-items: center;

            justify-content: center;

            gap: 7px;

            margin-top: 22px;

            color: #8b0000;

            text-decoration: none;

            font-size: 14px;

            font-weight: 600;

            transition: 0.2s ease;
        }

        .back-login:hover {
            color: #720000;
        }

        /* ==============================
           FOOTER
        ============================== */

        .auth-footer {
            text-align: center;

            margin-top: 28px;

            font-size: 13px;

            color: #9aa0a6;
        }

        /* ==============================
           MOBILE
        ============================== */

        @media (max-width: 767.98px) {

            .auth-page {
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

            .auth-banner {
                display: none;
            }

            .auth-form-area {
                width: 100%;

                min-height: 100vh;

                padding: 25px 18px;

                background: transparent;

                display: flex;

                align-items: center;

                justify-content: center;
            }

            .auth-form-wrapper {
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

            .mobile-logo {
                display: flex;

                width: 55px;
                height: 55px;

                margin: 0 auto 18px;

                align-items: center;
                justify-content: center;

                border-radius: 15px;

                background: #8b0000;

                color: #fff;

                font-size: 26px;

                box-shadow:
                    0 8px 20px rgba(139, 0, 0, 0.22);
            }

            .auth-heading {
                text-align: center;

                margin-bottom: 25px;
            }

            .auth-heading h2 {
                font-size: 27px;
            }

            .auth-heading p {
                font-size: 14px;
            }

            .form-control-custom {
                height: 50px;
            }

            .auth-btn {
                height: 50px;
            }

            .auth-footer {
                margin-top: 22px;
            }
        }

        /* ==============================
           SMALL MOBILE
        ============================== */

        @media (max-width: 380px) {

            .auth-form-area {
                padding: 15px 12px;
            }

            .auth-form-wrapper {
                padding: 23px 17px;

                border-radius: 18px;
            }

            .auth-heading h2 {
                font-size: 24px;
            }
        }

        /* ==============================
           REDUCED MOTION
        ============================== */

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>
</head>

<body>

<div class="auth-page">

    <!-- ==============================
         LEFT BANNER
    ============================== -->

    <div class="auth-banner">

        <div class="banner-content">

            <div class="brand-logo">
                <i class="bi bi-car-front-fill"></i>
            </div>

            <h1>
                Car Rental &<br>
                Fleet CRM
            </h1>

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
                    <i class="bi bi-shield-check"></i>
                    Secure System
                </div>

            </div>

        </div>

    </div>


    <!-- ==============================
         FORGOT PASSWORD FORM
    ============================== -->

    <div class="auth-form-area">

        <div class="auth-form-wrapper">

            <!-- Mobile Logo -->

            <div class="mobile-logo">
                <i class="bi bi-car-front-fill"></i>
            </div>


            <!-- Heading -->

            <div class="auth-heading">

                <h2>
                    Forgot Password?
                </h2>

                <p>
                    Enter your registered email address
                    and we'll send you a password reset link.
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


            <!-- Forgot Password Form -->

            <form
                method="POST"
                action="{{ route('password.email') }}"
            >

                @csrf


                <!-- Email -->

                <div class="mb-4">

                    <label
                        for="email"
                        class="form-label"
                    >
                        Email Address
                    </label>

                    <div class="input-wrapper">

                        <i class="bi bi-envelope input-icon"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control-custom"
                            value="{{ old('email') }}"
                            placeholder="Enter your registered email"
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


                <!-- Submit -->

                <button
                    type="submit"
                    class="auth-btn"
                >

                    <i class="bi bi-envelope-arrow-up"></i>

                    Send Reset Link

                </button>

            </form>


            <!-- Back To Login -->

            <a
                href="{{ route('login') }}"
                class="back-login"
            >

                <i class="bi bi-arrow-left"></i>

                Back to Login

            </a>


            <!-- Footer -->

            <div class="auth-footer">

                <i class="bi bi-shield-check me-1"></i>

                Your account security is our priority.

            </div>

        </div>

    </div>

</div>

</body>

</html>
