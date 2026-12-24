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
        box-shadow: 4px 0 18px rgba(15, 23, 42, .08);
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
        background: #34558a;
        color: #fff;
        font-size: 20px;
    }

    .isp-brand-subtitle {
        color: #c2d2ed;
        font-size: 11px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .isp-sidebar-body {
        padding: 20px 14px 16px;
        overflow-y: auto;
        flex: 1;
        scrollbar-width: thin;
        scrollbar-color: rgba(193, 211, 239, .48) transparent;
        overscroll-behavior-y: contain;
    }

    .isp-sidebar-body::-webkit-scrollbar {
        width: 6px;
    }

    .isp-sidebar-body::-webkit-scrollbar-track {
        background: transparent;
    }

    .isp-sidebar-body::-webkit-scrollbar-thumb {
        background: rgba(193, 211, 239, .38);
        border-radius: 10px;
    }

    .isp-sidebar-body::-webkit-scrollbar-thumb:hover {
        background: rgba(193, 211, 239, .62);
    }

    .isp-menu-heading {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: #c2d2ed !important;
        padding: 20px 12px 9px;
    }

    .isp-sidebar .nav-link {
        display: flex;
        align-items: center;
        gap: 13px;
        color: #fff !important;
        text-decoration: none;
        min-height: 42px;
        padding: 10px 13px;
        border-radius: 9px;
        margin-bottom: 5px;
        border: 1px solid transparent;
        font-size: 13px;
        font-weight: 500;
        letter-spacing: .1px;
        transition: background-color .18s ease, border-color .18s ease, box-shadow .18s ease;
    }

    .isp-sidebar .nav-link:hover {
        background: rgba(183, 207, 246, .13) !important;
        border-color: rgba(213, 228, 251, .10);
    }

    .isp-sidebar .nav-link.active {
        background: linear-gradient(100deg, #34558a, #3d639f) !important;
        border-color: rgba(218, 232, 255, .18);
        box-shadow: inset 3px 0 0 #a9c7f5, 0 4px 12px rgba(4, 13, 34, .22);
        font-weight: 600;
    }

    .isp-menu-icon {
        width: 20px;
        min-width: 20px;
        text-align: center;
        font-size: 16px;
        line-height: 1;
        opacity: .9;
        color: #e4edfc;
    }

    .isp-sidebar .nav-link.active .isp-menu-icon {
        opacity: 1;
    }

    .isp-sidebar .nav-link:focus-visible,
    .isp-sidebar-user-toggle:focus-visible {
        outline: 3px solid #a9c7f5;
        outline-offset: 2px;
        position: relative;
        z-index: 1;
    }

    /* SIDEBAR FOOTER */
    .isp-sidebar-footer {
        position: relative;
        background: rgba(9, 19, 44, .40);
        border-top: 1px solid rgba(255, 255, 255, .13);
        padding: 14px;
    }

    .isp-user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #34558a;
        color: #fff;
        font-weight: 700;
    }

    .isp-sidebar-user-toggle {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px;
        border: 1px solid transparent;
        border-radius: 12px;
        background: transparent;
        color: #fff;
        text-align: left;
        cursor: pointer;
        transition: all .2s ease;
    }

    .isp-sidebar-user-toggle:hover {
        background: rgba(183, 207, 246, .12);
        border-color: rgba(213, 228, 251, .14);
    }

    .isp-sidebar-user-toggle .isp-user-avatar {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 12px;
        font-size: 16px;
    }

    .isp-sidebar-user-info {
        min-width: 0;
        flex: 1;
    }

    .isp-sidebar-user-name {
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .isp-sidebar-user-role {
        margin-top: 3px;
        color: #c2d2ed;
        font-size: 12px;
    }

    .isp-profile-chevron {
        color: #e4edfc;
        font-size: 12px;
        transition: transform .2s ease;
    }

    .isp-profile-chevron.rotate-180 {
        transform: rotate(180deg);
    }

    .isp-profile-dropdown {
        margin-top: 8px;
        padding: 6px;
        background: #172b50;
        border: 1px solid rgba(220, 233, 255, .18);
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .18);
        overflow: hidden;
    }

    .isp-profile-dropdown-item {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 13px;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #fff;
        text-decoration: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: background .18s ease;
    }

    .isp-profile-dropdown-item i {
        width: 18px;
        font-size: 16px;
    }

    .isp-profile-dropdown-item:hover {
        background: #294777;
        color: #fff;
    }

    .isp-profile-logout {
        color: #fff;
    }

    .isp-profile-logout:hover {
        background: #294777;
        color: #fff;
    }

    .isp-profile-dropdown-divider {
        height: 1px;
        margin: 5px 8px;
        background: rgba(220, 233, 255, .16);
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

    .isp-topbar-brand-logo {
        display: block;
        width: 190px;
        max-width: 45vw;
        height: 42px;
        object-fit: contain;
        object-position: left center;
    }

    .isp-mobile-menu-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border: 1px solid #e2e8f0;
        background: #fff;
        border-radius: 8px;
        padding: 0;
        color: #334155;
        font-size: 18px;
        cursor: pointer;
    }

    /* COMPACT GLOBAL SEARCH */
    .isp-topbar-search-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .isp-topbar-search-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        color: #334155;
        font-size: 17px;
        cursor: pointer;
        transition: all .2s ease;
    }

    .isp-topbar-search-toggle:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #2563eb;
    }

    .isp-topbar-search-toggle:focus-visible {
        outline: 3px solid rgba(93, 145, 221, .35);
        outline-offset: 2px;
    }

    .isp-topbar-search-panel {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 320px;
        max-width: calc(100vw - 30px);
        padding: 12px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .14);
        z-index: 1050;
    }

    .isp-topbar-search-panel .form-control {
        min-width: 0;
        height: 40px;
        font-size: 13px;
        border-color: #e2e8f0;
        box-shadow: none;
    }

    .isp-topbar-search-panel .form-control:focus {
        border-color: #93b4e8;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
    }

    .isp-topbar-search-panel .btn {
        height: 40px;
        border-radius: 0 8px 8px 0;
    }

    @media (max-width: 575.98px) {
        .isp-topbar-search-panel {
            width: 280px;
            right: -55px;
        }
    }

    /* TOPBAR PROFILE */
    .isp-topbar-profile {
        position: relative;
    }

    .isp-topbar-profile-toggle {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        min-height: 42px;
        max-width: min(300px, 58vw);
        padding: 4px 9px 4px 5px;
        border: 1px solid #e5eaf1;
        border-radius: 10px;
        background: #fff;
        color: #334766;
        text-align: left;
        cursor: pointer;
        transition: border-color .15s ease, background-color .15s ease, box-shadow .15s ease;
    }

    .isp-topbar-profile-toggle:hover,
    .isp-topbar-profile-toggle:focus-visible {
        border-color: #c8d8ee;
        background: #f8faff;
    }

    .isp-topbar-profile-toggle:focus-visible {
        outline: 3px solid rgba(93, 145, 221, .35);
        outline-offset: 2px;
    }

    .isp-topbar-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 32px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(145deg, #34558a, #263f70);
        color: #fff;
        font-size: 13px;
        font-weight: 750;
    }

    .isp-topbar-profile-name {
        overflow: hidden;
        color: #344766;
        font-size: 12px;
        font-weight: 650;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .isp-topbar-profile-chevron {
        flex: 0 0 auto;
        color: #718096;
        font-size: 10px;
        transition: transform .18s ease;
    }

    .isp-topbar-profile-chevron.rotate-180 {
        transform: rotate(180deg);
    }

    .isp-topbar-profile-dropdown {
        position: absolute;
        z-index: 1050;
        top: calc(100% + 8px);
        right: 0;
        width: 220px;
        margin-top: 0;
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

    /* GENERAL COMPONENTS */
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

    /* DESKTOP */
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

    /* TABLET AND MOBILE */
    @media (max-width: 991.98px) {
        .isp-sidebar {
            width: var(--isp-sidebar-width) !important;
            max-width: 85vw;
            box-shadow: 8px 0 28px rgba(15, 23, 42, .18);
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
            padding: 20px 16px 0;
        }

        main.container-fluid {
            padding: 20px 16px !important;
        }
    }

    @media (max-width: 575.98px) {
        .isp-topbar-profile-toggle {
            gap: 0;
            width: 48px;
            min-width: 48px;
            max-width: 48px;
            padding-right: 7px;
        }

        .isp-topbar-profile-name {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip-path: inset(50%);
            white-space: nowrap;
        }

        .isp-topbar-profile-chevron {
            display: none;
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

        <div class="isp-brand-subtitle mt-2 ms-1">
            Management System
        </div>
    </div>

    {{-- NAVIGATION --}}
    <div class="isp-sidebar-body">
        <nav class="nav flex-column">

            {{-- OVERVIEW --}}
            <div class="isp-menu-heading">OVERVIEW</div>

            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                <i class="bi bi-grid-1x2-fill isp-menu-icon"></i>
                <span>Dashboard</span>
            </a>

            {{-- INVENTORY --}}
            <div class="isp-menu-heading">INVENTORY</div>

            <a href="{{ route('inventory.index') }}"
                class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}"
                @if(request()->routeIs('inventory.*')) aria-current="page" @endif>
                <i class="bi bi-bar-chart-line isp-menu-icon"></i>
                <span>Inventory</span>
            </a>

            <a href="{{ route('products.index') }}"
                class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                @if(request()->routeIs('products.*')) aria-current="page" @endif>
                <i class="bi bi-box-seam isp-menu-icon"></i>
                <span>Product Master</span>
            </a>

            <a href="{{ route('devices.index') }}"
                class="nav-link {{ request()->routeIs('devices.*') ? 'active' : '' }}"
                @if(request()->routeIs('devices.*')) aria-current="page" @endif>
                <i class="bi bi-router isp-menu-icon"></i>
                <span>Devices</span>
            </a>

            <a href="{{ route('organizations.index') }}"
                class="nav-link {{ request()->routeIs('organizations.*') ? 'active' : '' }}"
                @if(request()->routeIs('organizations.*')) aria-current="page" @endif>
                <i class="bi bi-building isp-menu-icon"></i>
                <span>Organizations</span>
            </a>

            <a href="{{ route('warehouses.index') }}"
                class="nav-link {{ request()->routeIs('warehouses.*') ? 'active' : '' }}"
                @if(request()->routeIs('warehouses.*')) aria-current="page" @endif>
                <i class="bi bi-house-door isp-menu-icon"></i>
                <span>Warehouses</span>
            </a>

            {{-- OPERATIONS --}}
            <div class="isp-menu-heading">OPERATIONS</div>

            <a href="{{ route('usage-infos.index') }}"
                class="nav-link {{ request()->routeIs('usage-infos.*') ? 'active' : '' }}"
                @if(request()->routeIs('usage-infos.*')) aria-current="page" @endif>
                <i class="bi bi-arrow-left-right isp-menu-icon"></i>
                <span>Usage Infos</span>
            </a>

            <a href="{{ route('router-transactions.index') }}"
                class="nav-link {{ request()->routeIs('router-transactions.*') ? 'active' : '' }}"
                @if(request()->routeIs('router-transactions.*')) aria-current="page" @endif>
                <i class="bi bi-receipt isp-menu-icon"></i>
                <span>Device Transactions</span>
            </a>

            <a href="{{ route('faulty-devices.index') }}"
                class="nav-link {{ request()->routeIs('faulty-devices.*') ? 'active' : '' }}"
                @if(request()->routeIs('faulty-devices.*')) aria-current="page" @endif>
                <i class="bi bi-tools isp-menu-icon"></i>
                <span>Faulty Devices</span>
            </a>

            <a href="{{ route('warehouse-transfers.index') }}"
                class="nav-link {{ request()->routeIs('warehouse-transfers.*') ? 'active' : '' }}"
                @if(request()->routeIs('warehouse-transfers.*')) aria-current="page" @endif>
                <i class="bi bi-arrow-left-right isp-menu-icon"></i>
                <span>Warehouse Transfers</span>
            </a>

            <a href="{{ route('stock-adjustments.index') }}"
                class="nav-link {{ request()->routeIs('stock-adjustments.*') ? 'active' : '' }}"
                @if(request()->routeIs('stock-adjustments.*')) aria-current="page" @endif>
                <i class="bi bi-sliders isp-menu-icon"></i>
                <span>Stock Adjustments</span>
            </a>

            <a href="{{ route('wastages.index') }}"
                class="nav-link {{ request()->routeIs('wastages.*') ? 'active' : '' }}"
                @if(request()->routeIs('wastages.*')) aria-current="page" @endif>
                <i class="bi bi-trash3 isp-menu-icon"></i>
                <span>Wastages</span>
            </a>

            {{-- REPORTS --}}
            <div class="isp-menu-heading">REPORTS</div>

            <a href="{{ route('reports.available-stock') }}"
                class="nav-link {{ request()->routeIs('reports.available-stock') ? 'active' : '' }}"
                @if(request()->routeIs('reports.available-stock')) aria-current="page" @endif>
                <i class="bi bi-clipboard-data isp-menu-icon"></i>
                <span>Available Stock</span>
            </a>

            <a href="{{ route('reports.usage') }}"
                class="nav-link {{ request()->routeIs('reports.usage') ? 'active' : '' }}"
                @if(request()->routeIs('reports.usage')) aria-current="page" @endif>
                <i class="bi bi-file-earmark-bar-graph isp-menu-icon"></i>
                <span>Usage Report</span>
            </a>

        </nav>
    </div>

    {{-- USER PROFILE DROPDOWN --}}
    @auth
    <div class="isp-sidebar-footer" x-data="{ profileOpen: false }">

        <button type="button"
            class="isp-sidebar-user-toggle"
            @click="profileOpen = !profileOpen"
            @keydown.escape.window="profileOpen = false"
            aria-controls="ispSidebarProfileMenu"
            :aria-expanded="profileOpen.toString()">

            <div class="isp-user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div class="isp-sidebar-user-info">
                <div class="isp-sidebar-user-name">
                    {{ Auth::user()->name }}
                </div>

                <div class="isp-sidebar-user-role">
                    {{ ucfirst(Auth::user()->role ?? 'Staff') }}
                </div>
            </div>

            <i class="bi bi-chevron-down isp-profile-chevron"
                :class="{ 'rotate-180': profileOpen }"></i>
        </button>

        <div class="isp-profile-dropdown"
            id="ispSidebarProfileMenu"
            x-show="profileOpen"
            x-transition
            @click.outside="profileOpen = false"
            style="display: none;">

            <a href="{{ route('profile.edit') }}"
                class="isp-profile-dropdown-item">
                <i class="bi bi-person-circle"></i>
                <span>My Profile</span>
            </a>

            <div class="isp-profile-dropdown-divider"></div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="isp-profile-dropdown-item isp-profile-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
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

        <a href="{{ route('dashboard') }}" class="d-inline-flex align-items-center">
            <img
                src="{{ asset('images/square-informatix-logo.png') }}"
                alt="Square Informatix Limited"
                class="isp-topbar-brand-logo">
        </a>

        <div class="ms-auto d-flex align-items-center gap-2">

            @auth

            {{-- COMPACT GLOBAL SEARCH --}}
            <div class="isp-topbar-search-wrap"
                x-data="{ searchOpen: false }">

                <button type="button"
                    class="isp-topbar-search-toggle"
                    @click="searchOpen = !searchOpen"
                    @keydown.escape.window="searchOpen = false"
                    :aria-expanded="searchOpen.toString()"
                    aria-label="Open global search"
                    aria-haspopup="true"
                    title="Search inventory">

                    <i class="bi bi-search" aria-hidden="true"></i>
                </button>

                <div class="isp-topbar-search-panel"
                    x-show="searchOpen"
                    x-transition
                    @click.outside="searchOpen = false"
                    @keydown.escape.window="searchOpen = false"
                    style="display: none;">

                    <form action="{{ route('global-search') }}" method="GET">
                        <div class="input-group">

                            <input
                                type="search"
                                name="q"
                                class="form-control"
                                placeholder="Search inventory..."
                                value="{{ request()->routeIs('global-search') ? request('q') : '' }}"
                                maxlength="100"
                                aria-label="Search all inventory records"
                                required>

                            <button type="submit" class="btn btn-primary"
                                aria-label="Search">
                                <i class="bi bi-search" aria-hidden="true"></i>
                            </button>

                        </div>
                    </form>
                </div>
            </div>

            {{-- TOPBAR PROFILE --}}
            <div class="isp-topbar-profile" x-data="{ profileOpen: false }">

                <button type="button"
                    class="isp-topbar-profile-toggle"
                    @click="profileOpen = !profileOpen"
                    @keydown.escape.window="profileOpen = false"
                    :aria-expanded="profileOpen.toString()"
                    aria-haspopup="menu"
                    aria-controls="ispTopbarProfileMenu">

                    <span class="isp-topbar-avatar" aria-hidden="true">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>

                    <span class="isp-topbar-profile-name">
                        {{ Auth::user()->name }}
                    </span>

                    <i class="bi bi-chevron-down isp-topbar-profile-chevron"
                        :class="{ 'rotate-180': profileOpen }"
                        aria-hidden="true"></i>
                </button>

                <div id="ispTopbarProfileMenu"
                    class="isp-profile-dropdown isp-topbar-profile-dropdown"
                    x-show="profileOpen"
                    x-transition
                    @click.outside="profileOpen = false"
                    role="menu"
                    style="display: none;">

                    <a href="{{ route('profile.edit') }}"
                        class="isp-profile-dropdown-item"
                        role="menuitem">
                        <i class="bi bi-person-circle" aria-hidden="true"></i>
                        <span>My Profile</span>
                    </a>

                    <div class="isp-profile-dropdown-divider"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="isp-profile-dropdown-item isp-profile-logout"
                            role="menuitem">
                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                            <span>Log Out</span>
                        </button>
                    </form>
                </div>
            </div>

            @else
            <span class="isp-topbar-user">ISP Inventory</span>
            @endauth

        </div>
    </div>
</nav>
