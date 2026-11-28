<style>
    :root {
        --isp-sidebar-width: 260px;
        --isp-sidebar-bg: #17243a;
        --isp-sidebar-hover: #25364f;
        --isp-primary: #2563eb;
        --isp-page-bg: #f4f7fb;
        --isp-border: #e5eaf1;
    }

    body {
        background: var(--isp-page-bg) !important;
        font-family: Inter, "Segoe UI", sans-serif !important;
        color: #1e293b;
        margin: 0;
    }

    /* SIDEBAR */
    .isp-sidebar {
        width: var(--isp-sidebar-width) !important;
        background: var(--isp-sidebar-bg) !important;
        color: #fff;
        border-right: 1px solid #26364d;
        display: flex;
        flex-direction: column;
        z-index: 1045;
    }

    .isp-brand {
        color: #fff !important;
        text-decoration: none;
        font-size: 19px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .isp-brand-icon {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: var(--isp-primary);
        font-size: 20px;
    }

    .isp-brand-subtitle {
        color: #93a4ba;
        font-size: 11px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .isp-sidebar-body {
        padding: 16px 14px;
        overflow-y: auto;
        flex: 1;
    }

    .isp-menu-heading {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: #8292a9 !important;
        padding: 18px 12px 8px;
    }

    .isp-sidebar .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #bdc9d8 !important;
        text-decoration: none;
        padding: 10px 12px;
        border-radius: 8px;
        margin-bottom: 4px;
        font-size: 13px;
        font-weight: 500;
        transition: .2s ease;
    }

    .isp-sidebar .nav-link:hover {
        background: var(--isp-sidebar-hover) !important;
        color: #fff !important;
    }

    .isp-sidebar .nav-link.active {
        background: var(--isp-primary) !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .25);
    }

    .isp-menu-icon {
        width: 20px;
        min-width: 20px;
        text-align: center;
        font-size: 16px;
    }

    .isp-sidebar-footer {
        background: #131e30;
        border-top: 1px solid #2a3a50;
        padding: 16px;
    }

    .isp-user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #334b6b;
        color: #fff;
        font-weight: 700;
    }

    /* TOPBAR */
    .isp-topbar {
        height: 64px;
        background: #fff !important;
        border-bottom: 1px solid var(--isp-border);
        display: flex;
        align-items: center;
        padding: 0 24px;
        z-index: 1030;
    }

    .isp-topbar-user {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .isp-mobile-menu-btn {
        border: 1px solid #e2e8f0;
        background: #fff;
        border-radius: 8px;
        padding: 7px 11px;
        font-size: 18px;
    }

    /* PAGE CONTENT */
    .isp-page-header {
        margin-left: var(--isp-sidebar-width);
        padding: 24px 28px 0;
    }

    main.container-fluid {
        margin-left: var(--isp-sidebar-width) !important;
        width: calc(100% - var(--isp-sidebar-width)) !important;
        min-height: calc(100vh - 64px);
        padding: 26px 28px !important;
        background: var(--isp-page-bg);
    }

    /* General components */
    .card {
        border: 1px solid var(--isp-border) !important;
        border-radius: 12px !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
    }

    .card-header {
        background: #fff !important;
        border-bottom: 1px solid var(--isp-border) !important;
    }

    .btn-primary {
        background: var(--isp-primary) !important;
        border-color: var(--isp-primary) !important;
    }

    .table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    /* MOBILE */
    @media (min-width: 992px) {
        .isp-sidebar {
            position: fixed !important;
            top: 0;
            bottom: 0;
            left: 0;
        }

        .isp-topbar {
            margin-left: var(--isp-sidebar-width);
        }
    }

    @media (max-width: 991.98px) {
        .isp-sidebar {
            width: var(--isp-sidebar-width) !important;
            max-width: 85vw;
        }

        .isp-topbar {
            margin-left: 0 !important;
            padding: 0 16px;
        }

        .isp-page-header,
        main.container-fluid {
            margin-left: 0 !important;
            width: 100% !important;
        }

        .isp-page-header {
            padding: 16px 16px 0;
        }

        main.container-fluid {
            padding: 18px 16px !important;
        }
    }
</style>

{{-- SIDEBAR --}}
<aside class="isp-sidebar offcanvas-lg offcanvas-start"
       tabindex="-1"
       id="ispSidebar">

    {{-- BRAND --}}
    <div class="p-4 border-bottom border-secondary">
        <a href="{{ route('dashboard') }}" class="isp-brand d-flex align-items-center gap-2">
            <span class="isp-brand-icon">🌐</span>
            <span>ISP INVENTORY</span>
        </a>
        <div class="isp-brand-subtitle mt-2 ms-1">Management System</div>
    </div>

    {{-- NAVIGATION --}}
    <div class="isp-sidebar-body">
        <nav class="nav flex-column">

            <div class="isp-menu-heading">OVERVIEW</div>

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="isp-menu-icon">▦</span>Dashboard
            </a>

            <div class="isp-menu-heading">INVENTORY</div>

            <a href="{{ route('products.index') }}"
               class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <span class="isp-menu-icon">▣</span>Products
            </a>

            <a href="{{ route('devices.index') }}"
               class="nav-link {{ request()->routeIs('devices.*') ? 'active' : '' }}">
                <span class="isp-menu-icon">▤</span>Devices
            </a>

            <a href="{{ route('organizations.index') }}"
               class="nav-link {{ request()->routeIs('organizations.*') ? 'active' : '' }}">
                <span class="isp-menu-icon">▥</span>Organizations
            </a>

            <a href="{{ route('warehouses.index') }}"
               class="nav-link {{ request()->routeIs('warehouses.*') ? 'active' : '' }}">
                <span class="isp-menu-icon">▧</span>Warehouses
            </a>

            <div class="isp-menu-heading">OPERATIONS</div>

            <a href="{{ route('usage-infos.index') }}"
               class="nav-link {{ request()->routeIs('usage-infos.*') ? 'active' : '' }}">
                <span class="isp-menu-icon">⇄</span>Usage Infos
            </a>

            <a href="{{ route('stock-receipts.index') }}"
               class="nav-link {{ request()->routeIs('stock-receipts.*') ? 'active' : '' }}">
                <span class="isp-menu-icon">↓</span>Stock Receipts
            </a>

            <a href="{{ route('router-transactions.index') }}"
               class="nav-link {{ request()->routeIs('router-transactions.*') ? 'active' : '' }}">
                <span class="isp-menu-icon">⌘</span>Router Transactions
            </a>

            <a href="{{ route('faulty-devices.index') }}"
               class="nav-link {{ request()->routeIs('faulty-devices.*') ? 'active' : '' }}">
                <span class="isp-menu-icon">⚙</span>Faulty Devices
            </a>

            <a href="{{ route('warehouse-transfers.index') }}"
               class="nav-link {{ request()->routeIs('warehouse-transfers.*') ? 'active' : '' }}">
                <span class="isp-menu-icon">⇄</span>Warehouse Transfers
            </a>

            <a href="{{ route('stock-adjustments.index') }}"
               class="nav-link {{ request()->routeIs('stock-adjustments.*') ? 'active' : '' }}">
                <span class="isp-menu-icon">±</span>Stock Adjustments
            </a>

            <a href="{{ route('wastages.index') }}"
               class="nav-link {{ request()->routeIs('wastages.*') ? 'active' : '' }}">
                <span class="isp-menu-icon">⌫</span>Wastages
            </a>

            <div class="isp-menu-heading">REPORTS</div>

            <a href="{{ route('reports.available-stock') }}"
               class="nav-link {{ request()->routeIs('reports.available-stock') ? 'active' : '' }}">
                <span class="isp-menu-icon">▥</span>Available Stock
            </a>

            <a href="{{ route('reports.usage') }}"
               class="nav-link {{ request()->routeIs('reports.usage') ? 'active' : '' }}">
                <span class="isp-menu-icon">▤</span>Usage Report
            </a>

        </nav>
    </div>

    {{-- USER --}}
    @auth
        <div class="isp-sidebar-footer">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="isp-user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="text-white fw-semibold small text-truncate">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="text-secondary small">
                        {{ ucfirst(Auth::user()->role ?? 'Staff') }}
                    </div>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}"
               class="btn btn-outline-light btn-sm w-100 mb-2">
                My Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    Log Out
                </button>
            </form>
        </div>
    @endauth

</aside>

{{-- TOPBAR --}}
<nav class="isp-topbar navbar">
    <div class="d-flex align-items-center w-100">

        {{-- Mobile menu toggle --}}
        <button class="isp-mobile-menu-btn d-lg-none me-3"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#ispSidebar"
                aria-controls="ispSidebar"
                aria-label="Toggle sidebar">
            ☰
        </button>

        <span class="isp-topbar-user">
            {{ Auth::user()->name ?? 'ISP Inventory' }}
        </span>

        <div class="ms-auto d-flex align-items-center gap-2">
            <a href="{{ route('profile.edit') }}" class="btn btn-light btn-sm">
                Profile
            </a>
        </div>
    </div>
</nav>