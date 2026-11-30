<x-guest-layout>
    <style>
        .register-page,
        .register-page * {
            box-sizing: border-box;
            font-family: 'Figtree', sans-serif;
        }

        .register-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
            background: #f1f5fb;
            color: #17243a;
        }

        .register-shell {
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
        .register-brand {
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

        .register-brand::before {
            content: "";
            position: absolute;
            width: 360px;
            height: 360px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -130px;
            top: -130px;
        }

        .register-brand::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 50%;
            left: -120px;
            bottom: -100px;
        }

        .register-brand-content {
            position: relative;
            z-index: 1;
        }

        .register-brand-header {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .register-brand-logo {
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

        .register-brand-name {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .register-brand-caption {
            color: #b9cbe3;
            font-size: 11px;
            margin-top: 3px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .register-brand-message {
            margin: 45px 0;
        }

        .register-eyebrow {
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

        .register-eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #60a5fa;
        }

        .register-brand h1 {
            max-width: 440px;
            margin: 22px 0 16px;
            color: #fff;
            font-size: clamp(32px, 3.5vw, 43px);
            line-height: 1.2;
            letter-spacing: -1.5px;
            font-weight: 800;
        }

        .register-brand h1 span {
            color: #7db5ff;
        }

        .register-brand p {
            max-width: 400px;
            color: #c2d1e4;
            font-size: 14px;
            line-height: 1.8;
            font-weight: 400;
        }

        .register-brand-footer {
            position: relative;
            z-index: 1;
            color: #9fb6d1;
            font-size: 11px;
        }

        /* RIGHT FORM PANEL */
        .register-form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 48px 60px;
            background: #fff;
        }

        .register-form-content {
            width: 100%;
            max-width: 410px;
            margin: 0 auto;
        }

        .register-heading {
            margin-bottom: 28px;
        }

        .register-heading h2 {
            margin: 0 0 10px;
            color: #17243a;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .register-heading p {
            margin: 0;
            color: #8793a6;
            font-size: 14px;
            font-weight: 400;
        }

        /* FORM FIELDS */
        .register-field {
            margin-bottom: 18px;
        }

        .register-field label {
            display: block;
            color: #344054;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .register-input-wrap {
            position: relative;
        }

        .register-input-wrap i {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            pointer-events: none;
        }

        .register-input {
            width: 100%;
            height: 49px;
            padding: 0 15px 0 44px;
            border: 1px solid #e1e7ef;
            border-radius: 10px;
            outline: none;
            background: #f9fbfd;
            color: #17243a;
            font-size: 14px;
            font-weight: 400;
            transition: all .2s ease;
        }

        .register-input::placeholder {
            color: #a0acbd;
            opacity: 1;
        }

        .register-input:focus {
            background: #fff;
            border-color: #4f8ff7;
            box-shadow: 0 0 0 4px rgba(59,130,246,.10);
        }

        /* VALIDATION */
        .register-error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 12px;
            font-weight: 400;
        }

        /* SUBMIT BUTTON */
        .register-submit {
            width: 100%;
            height: 49px;
            margin-top: 8px;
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

        .register-submit:hover {
            transform: translateY(-1px);
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            box-shadow: 0 9px 22px rgba(37,99,235,.25);
        }

        .register-submit:active {
            transform: translateY(0);
        }

        /* LOGIN LINK */
        .register-login-link {
            margin-top: 22px;
            text-align: center;
            color: #8793a6;
            font-size: 13px;
            font-weight: 400;
        }

        .register-login-link a {
            color: #3478ed;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            margin-left: 4px;
        }

        .register-login-link a:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        /* SECURITY NOTE */
        .register-security-note {
            margin-top: 25px;
            padding: 12px;
            border-radius: 10px;
            background: #f4f8ff;
            color: #73839a;
            font-size: 12px;
            font-weight: 400;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .register-security-note i {
            color: #4c83df;
            font-size: 16px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .register-page {
                padding: 20px;
            }

            .register-shell {
                max-width: 600px;
                grid-template-columns: 1fr;
            }

            .register-brand {
                padding: 32px;
            }

            .register-brand-message {
                margin: 35px 0 20px;
            }

            .register-brand h1 {
                font-size: 32px;
            }

            .register-brand-footer {
                margin-top: 20px;
            }

            .register-form-panel {
                padding: 40px 35px;
            }
        }

        @media (max-width: 480px) {
            .register-page {
                padding: 12px;
            }

            .register-shell {
                border-radius: 18px;
            }

            .register-brand {
                padding: 25px;
            }

            .register-brand h1 {
                font-size: 28px;
            }

            .register-form-panel {
                padding: 32px 24px;
            }

            .register-heading h2 {
                font-size: 25px;
            }
        }
    </style>

    <div class="register-page">
        <div class="register-shell">

            <!-- LEFT BRANDING -->
            <section class="register-brand">

                <div class="register-brand-content">

                    <div class="register-brand-header">
                        <div class="register-brand-logo">
                            <i class="bi bi-boxes"></i>
                        </div>

                        <div>
                            <div class="register-brand-name">ISP Inventory</div>
                            <div class="register-brand-caption">Management System</div>
                        </div>
                    </div>

                    <div class="register-brand-message">

                        <div class="register-eyebrow">
                            <span class="register-eyebrow-dot"></span>
                            Inventory Control Platform
                        </div>

                        <h1>
                            Manage your network assets
                            <span>with confidence.</span>
                        </h1>

                        <p>
                            Create your account to access a centralized platform
                            for managing devices, inventory, warehouses,
                            assignments and operational records.
                        </p>

                    </div>

                </div>

                <div class="register-brand-footer">
                    &copy; {{ date('Y') }} ISP Inventory Management System
                </div>

            </section>

            <!-- RIGHT REGISTRATION FORM -->
            <section class="register-form-panel">

                <div class="register-form-content">

                    <div class="register-heading">
                        <h2>Create Account</h2>
                        <p>Fill in the information below to get started.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- NAME -->
                        <div class="register-field">
                            <label for="name">Full Name</label>

                            <div class="register-input-wrap">
                                <i class="bi bi-person"></i>

                                <input
                                    id="name"
                                    type="text"
                                    name="name"
                                    class="register-input"
                                    placeholder="Enter your full name"
                                    value="{{ old('name') }}"
                                    required
                                    autofocus
                                    autocomplete="name"
                                >
                            </div>

                            @if ($errors->get('name'))
                                <div class="register-error">
                                    @foreach ($errors->get('name') as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- EMAIL -->
                        <div class="register-field">
                            <label for="email">Email Address</label>

                            <div class="register-input-wrap">
                                <i class="bi bi-envelope"></i>

                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    class="register-input"
                                    placeholder="name@company.com"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="username"
                                >
                            </div>

                            @if ($errors->get('email'))
                                <div class="register-error">
                                    @foreach ($errors->get('email') as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- PASSWORD -->
                        <div class="register-field">
                            <label for="password">Password</label>

                            <div class="register-input-wrap">
                                <i class="bi bi-lock"></i>

                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    class="register-input"
                                    placeholder="Enter your password"
                                    required
                                    autocomplete="new-password"
                                >
                            </div>

                            @if ($errors->get('password'))
                                <div class="register-error">
                                    @foreach ($errors->get('password') as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- CONFIRM PASSWORD -->
                        <div class="register-field">
                            <label for="password_confirmation">
                                Confirm Password
                            </label>

                            <div class="register-input-wrap">
                                <i class="bi bi-shield-lock"></i>

                                <input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    class="register-input"
                                    placeholder="Re-enter your password"
                                    required
                                    autocomplete="new-password"
                                >
                            </div>

                            @if ($errors->get('password_confirmation'))
                                <div class="register-error">
                                    @foreach ($errors->get('password_confirmation') as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- SUBMIT -->
                        <button type="submit" class="register-submit">
                            <span>Create Account</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>

                    </form>

                    <!-- LOGIN LINK -->
                    <div class="register-login-link">
                        Already have an account?
                        <a href="{{ route('login') }}">Sign in</a>
                    </div>

                    <!-- SECURITY NOTE -->
                    <div class="register-security-note">
                        <i class="bi bi-shield-check"></i>
                        <span>
                            Your account information is securely protected.
                        </span>
                    </div>

                </div>

            </section>

        </div>
    </div>
</x-guest-layout>