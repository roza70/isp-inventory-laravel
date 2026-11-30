<x-guest-layout>
    <style>
        .login-page,
        .login-page * {
            box-sizing: border-box;
            font-family: 'Figtree', sans-serif;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
            background: #f1f5fb;
            color: #17243a;
        }

        .login-shell {
            width: 100%;
            max-width: 1120px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(25,42,70,.12);
            border: 1px solid #e6ebf2;
        }

        /* LEFT BRAND PANEL */
        .login-visual {
            position: relative;
            overflow: hidden;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #fff;
            background:
                radial-gradient(circle at 85% 15%, rgba(59,130,246,.30), transparent 35%),
                linear-gradient(145deg, #14243b 0%, #172f50 55%, #1d477b 100%);
        }

        .login-visual::before {
            content: "";
            position: absolute;
            width: 360px;
            height: 360px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -130px;
            top: -130px;
        }

        .login-visual::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 50%;
            left: -120px;
            bottom: -100px;
        }

        .login-brand {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .login-brand-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.16);
            color: #fff;
            font-size: 24px;
        }

        .login-brand-name {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .login-brand-caption {
            color: #b9cbe3;
            font-size: 11px;
            margin-top: 3px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .login-visual-content {
            position: relative;
            z-index: 1;
            margin: 45px 0;
        }

        .login-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #bfdbfe;
            background: rgba(96,165,250,.12);
            border: 1px solid rgba(147,197,253,.18);
            border-radius: 30px;
            padding: 8px 13px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .login-eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #60a5fa;
        }

        .login-visual-content h1 {
            max-width: 440px;
            margin: 22px 0 16px;
            color: #fff;
            font-size: clamp(32px, 3.5vw, 43px);
            line-height: 1.2;
            letter-spacing: -1.5px;
            font-weight: 800;
        }

        .login-visual-content h1 span {
            color: #7db5ff;
        }

        .login-visual-content > p {
            max-width: 400px;
            color: #c2d1e4;
            font-size: 14px;
            line-height: 1.8;
        }

        /* INVENTORY PREVIEW */
        .login-preview {
            position: relative;
            z-index: 1;
            margin-top: 32px;
            padding: 18px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 16px;
            background: rgba(255,255,255,.08);
            backdrop-filter: blur(10px);
            max-width: 390px;
        }

        .login-preview-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .login-preview-label {
            color: #dce9f8;
            font-size: 12px;
            font-weight: 600;
        }

        .login-preview-status {
            padding: 5px 8px;
            border-radius: 20px;
            color: #a7f3d0;
            background: rgba(16,185,129,.14);
            font-size: 10px;
        }

        .login-preview-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .login-preview-stat {
            padding: 12px;
            border-radius: 10px;
            background: rgba(255,255,255,.08);
        }

        .login-preview-stat small {
            display: block;
            color: #bbcee5;
            font-size: 10px;
            margin-bottom: 8px;
        }

        .login-preview-stat strong {
            display: block;
            color: #fff;
            font-size: 20px;
            font-weight: 700;
        }

        .login-visual-footer {
            position: relative;
            z-index: 1;
            color: #9fb6d1;
            font-size: 11px;
        }

        /* RIGHT FORM PANEL */
        .login-form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 65px 60px;
            background: #fff;
        }

        .login-form-heading {
            margin-bottom: 34px;
        }

        .login-form-heading h2 {
            margin: 0 0 10px;
            color: #17243a;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .login-form-heading p {
            margin: 0;
            color: #8793a6;
            font-size: 14px;
        }

        .login-form-field {
            margin-bottom: 22px;
        }

        .login-form-label {
            display: block;
            color: #344054;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .login-input-wrap {
            position: relative;
        }

        .login-input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            pointer-events: none;
        }

        .login-input {
            width: 100%;
            height: 49px;
            padding: 0 15px 0 44px;
            border: 1px solid #e1e7ef;
            border-radius: 10px;
            outline: none;
            background: #f9fbfd;
            color: #17243a;
            font-size: 14px;
            transition: all .2s ease;
        }

        .login-input::placeholder {
            color: #a0acbd;
        }

        .login-input:focus {
            background: #fff;
            border-color: #4f8ff7;
            box-shadow: 0 0 0 4px rgba(59,130,246,.10);
        }

        .login-input-error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 12px;
        }

        .login-session-status {
            margin-bottom: 20px;
            padding: 12px 14px;
            border-radius: 9px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #2563eb;
            font-size: 13px;
        }

        .login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 4px;
        }

        .login-remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 13px;
            cursor: pointer;
        }

        .login-remember input {
            width: 16px;
            height: 16px;
            accent-color: #2563eb;
        }

        .login-forgot {
            color: #2563eb;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .login-forgot:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        .login-submit {
            width: 100%;
            height: 49px;
            margin-top: 27px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #3478ed, #2563eb);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 7px 18px rgba(37,99,235,.19);
            cursor: pointer;
            transition: all .2s ease;
        }

        .login-submit:hover {
            transform: translateY(-1px);
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            box-shadow: 0 9px 22px rgba(37,99,235,.25);
        }

        .login-submit:active {
            transform: translateY(0);
        }

        /* REGISTER LINK */
        .login-register-link {
            margin-top: 22px;
            text-align: center;
            color: #8793a6;
            font-size: 13px;
        }

        .login-register-link a {
            color: #3478ed;
            font-weight: 700;
            text-decoration: none;
            margin-left: 4px;
        }

        .login-register-link a:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        .login-form-bottom {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #edf1f6;
            text-align: center;
            color: #9aa6b5;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .login-page {
                padding: 20px;
            }

            .login-shell {
                max-width: 600px;
                grid-template-columns: 1fr;
            }

            .login-visual {
                padding: 32px;
            }

            .login-visual-content {
                margin: 35px 0 20px;
            }

            .login-visual-content h1 {
                font-size: 32px;
            }

            .login-preview {
                max-width: 100%;
            }

            .login-form-panel {
                padding: 40px 35px;
            }
        }

        @media (max-width: 480px) {
            .login-page {
                padding: 12px;
            }

            .login-shell {
                border-radius: 18px;
            }

            .login-visual {
                padding: 25px;
            }

            .login-visual-content h1 {
                font-size: 28px;
            }

            .login-form-panel {
                padding: 32px 24px;
            }

            .login-form-heading h2 {
                font-size: 25px;
            }
        }
    </style>

    <div class="login-page">
        <div class="login-shell">

            <!-- LEFT BRANDING -->
            <section class="login-visual">

                <div class="login-brand">
                    <div class="login-brand-icon">
                        <i class="bi bi-boxes"></i>
                    </div>

                    <div>
                        <div class="login-brand-name">ISP Inventory</div>
                        <div class="login-brand-caption">Management System</div>
                    </div>
                </div>

                <div class="login-visual-content">

                    <div class="login-eyebrow">
                        <span class="login-eyebrow-dot"></span>
                        Inventory Control Platform
                    </div>

                    <h1>Manage your network assets <span>with confidence.</span></h1>

                    <p>
                        A centralized platform to manage devices, inventory,
                        warehouses, assignments and operational records
                        efficiently.
                    </p>

                    <div class="login-preview">

                        <div class="login-preview-top">
                            <span class="login-preview-label">
                                Inventory Overview
                            </span>

                            <span class="login-preview-status">
                                <i class="bi bi-circle-fill"></i>
                                System ready
                            </span>
                        </div>

                        <div class="login-preview-stats">

                            <div class="login-preview-stat">
                                <small>Total Devices</small>
                                <strong><i class="bi bi-hdd-stack"></i></strong>
                            </div>

                            <div class="login-preview-stat">
                                <small>Warehouses</small>
                                <strong><i class="bi bi-building"></i></strong>
                            </div>

                            <div class="login-preview-stat">
                                <small>Tracking</small>
                                <strong><i class="bi bi-activity"></i></strong>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="login-visual-footer">
                    &copy; {{ date('Y') }} ISP Inventory Management System
                </div>

            </section>

            <!-- RIGHT LOGIN FORM -->
            <section class="login-form-panel">

                <div class="login-form-heading">
                    <h2>Welcome back</h2>
                    <p>Please enter your credentials to access your account.</p>
                </div>

                @if (session('status'))
                    <div class="login-session-status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- EMAIL -->
                    <div class="login-form-field">
                        <label for="email" class="login-form-label">
                            Email Address
                        </label>

                        <div class="login-input-wrap">
                            <i class="bi bi-envelope login-input-icon"></i>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                class="login-input"
                                value="{{ old('email') }}"
                                placeholder="name@company.com"
                                required
                                autofocus
                                autocomplete="username"
                            >
                        </div>

                        @if ($errors->get('email'))
                            <div class="login-input-error">
                                {{ $errors->first('email') }}
                            </div>
                        @endif
                    </div>

                    <!-- PASSWORD -->
                    <div class="login-form-field">
                        <label for="password" class="login-form-label">
                            Password
                        </label>

                        <div class="login-input-wrap">
                            <i class="bi bi-lock login-input-icon"></i>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="login-input"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                            >
                        </div>

                        @if ($errors->get('password'))
                            <div class="login-input-error">
                                {{ $errors->first('password') }}
                            </div>
                        @endif
                    </div>

                    <!-- OPTIONS -->
                    <div class="login-options">

                        <label for="remember_me" class="login-remember">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                            >
                            Remember me
                        </label>

                        @if (Route::has('password.request'))
                            <a
                                href="{{ route('password.request') }}"
                                class="login-forgot"
                            >
                                Forgot password?
                            </a>
                        @endif

                    </div>

                    <!-- BUTTON -->
                    <button type="submit" class="login-submit">
                        <span>Sign In to Dashboard</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>

                <!-- REGISTER LINK -->
                <div class="login-register-link">
                    Don't have an account?
                    <a href="{{ route('register') }}">Create account</a>
                </div>

                <div class="login-form-bottom">
                    Secure access &middot; Authorized personnel only
                </div>

            </section>

        </div>
    </div>
</x-guest-layout>