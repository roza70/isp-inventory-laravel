<!DOCTYPE html>
@php($appName = config('app.name') === 'Laravel' ? 'ISP Inventory Management' : config('app.name'))
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $appName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="isp-public-welcome">
    <div class="isp-welcome-shell">
        <header class="isp-welcome-topbar">
            <a href="{{ url('/') }}" class="isp-welcome-brand">
                <span class="isp-welcome-brand-icon"><i class="bi bi-router-fill"></i></span>
                <span>{{ $appName }}</span>
            </a>

            <nav class="isp-welcome-nav" aria-label="Account navigation">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
                    </a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="isp-welcome-login">Log in</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Create account</a>
                    @endif
                @endauth
            </nav>
        </header>

        <main class="isp-welcome-main">
            <section class="isp-welcome-copy" aria-labelledby="welcome-title">
                <span class="isp-welcome-eyebrow"><i class="bi bi-shield-check me-2"></i>INVENTORY MANAGEMENT</span>
                <h1 id="welcome-title">Manage your network inventory with clarity.</h1>
                <p>Keep products, devices, warehouses and usage records organized in one place.</p>

                <div class="isp-welcome-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                            Open dashboard <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                Sign in <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Create an account</a>
                        @endif
                    @endauth
                </div>
            </section>

            <aside class="isp-welcome-visual" aria-label="Inventory system overview">
                <div class="isp-welcome-visual-top">
                    <div class="isp-welcome-visual-icon"><i class="bi bi-hdd-network-fill"></i></div>
                    <span class="isp-welcome-status"><span></span> SYSTEM WORKSPACE</span>
                </div>
                <div class="isp-welcome-visual-rule"></div>
                <h2>ISP Inventory</h2>
                <p>A focused workspace for managing the equipment behind your network.</p>
                <div class="isp-welcome-module-list">
                    <div><i class="bi bi-box-seam"></i><span>Products and devices</span><i class="bi bi-check2"></i></div>
                    <div><i class="bi bi-building"></i><span>Organizations and warehouses</span><i class="bi bi-check2"></i></div>
                    <div><i class="bi bi-arrow-left-right"></i><span>Usage and stock activity</span><i class="bi bi-check2"></i></div>
                </div>
            </aside>
        </main>

        <footer class="isp-welcome-footer">
            <span>{{ $appName }}</span>
            <span>Inventory operations workspace</span>
        </footer>
    </div>
</body>
</html>
