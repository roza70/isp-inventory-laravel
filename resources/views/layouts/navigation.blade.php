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
    /* SIDEBAR PROFILE DROPDOWN */
    .isp-sidebar-footer {
        position: relative;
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
        background: rgba(255,255,255,.06);
        border-color: rgba(255,255,255,.08);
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
        color: #91a4bd;
        font-size: 12px;
    }
    .isp-profile-chevron {
        color: #8fa5bf;
        font-size: 12px;
        transition: transform .2s ease;
    }
    .isp-profile-chevron.rotate-180 {
        transform: rotate(180deg);
    }
    .isp-profile-dropdown {
        margin-top: 8px;
        padding: 6px;
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,.18);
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
        color: #334155;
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
        background: #f1f5f9;
        color: #2563eb;
    }
    .isp-profile-logout {
        color: #dc3545;
    }
    .isp-profile-logout:hover {
        background: #fff1f2;
        color: #c82333;
    }
    .isp-profile-dropdown-divider {
        height: 1px;
        margin: 5px 8px;
        background: #e9edf3;
    }


/* SIDEBAR VISUAL POLISH */
.isp-sidebar {
    box-shadow: 4px 0 18px rgba(15, 23, 42, .08);
}
.isp-sidebar-body {
    padding: 20px 14px 16px;
    scrollbar-width: thin;
    scrollbar-color: #40516a transparent;
}
.isp-sidebar-body::-webkit-scrollbar {
    width: 5px;
}
.isp-sidebar-body::-webkit-scrollbar-track {
    background: transparent;
}
.isp-sidebar-body::-webkit-scrollbar-thumb {
    background: #40516a;
    border-radius: 10px;
}
.isp-menu-heading {
    padding: 20px 12px 9px;
    font-size: 10px;
    letter-spacing: 1.4px;
}
.isp-sidebar .nav-link {
    min-height: 42px;
    padding: 10px 13px;
    gap: 13px;
    margin-bottom: 5px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: .1px;
}
.isp-sidebar .nav-link:hover {
    transform: translateX(2px);
}
.isp-sidebar .nav-link.active {
    background: linear-gradient(100deg, #2563eb, #3478ed) !important;
    border-color: rgba(255, 255, 255, .10);
    box-shadow: 0 4px 12px rgba(37, 99, 235, .22);
    font-weight: 600;
}
.isp-menu-icon {
    width: 20px;
    min-width: 20px;
    font-size: 16px;
    line-height: 1;
    opacity: .9;
}
.isp-sidebar .nav-link.active .isp-menu-icon {
    opacity: 1;
}
.isp-sidebar-footer {
    padding: 14px;
}
.isp-mobile-menu-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    padding: 0;
    color: #334155;
    cursor: pointer;
}
@media (max-width: 991.98px) {
    .isp-sidebar {
        box-shadow: 8px 0 28px rgba(15, 23, 42, .18);
    }
    main.container-fluid {
        margin-left: 0 !important;
        width: 100% !important;
        padding: 20px 16px !important;
    }
    .isp-page-header {
        margin-left: 0;
        padding: 20px 16px 0;
    }
}
/* CLEAN SIDEBAR SCROLL */
.isp-sidebar-body {
    scrollbar-width: none !important;
    -ms-overflow-style: none !important;
}
.isp-sidebar-body::-webkit-scrollbar {
    display: none !important;
    width: 0 !important;
}

/* Dark navy sidebar theme */
:root {
    --isp-sidebar-bg: #101b3c;
    --isp-sidebar-hover: #20345b;
    --isp-sidebar-active: #34558a;
}
.isp-sidebar {
    background: linear-gradient(180deg, #101b3c 0%, #263f70 100%) !important;
    border-right-color: rgba(255, 255, 255, .10);
}
.isp-sidebar > .border-bottom {
    border-color: rgba(255, 255, 255, .14) !important;
}
.isp-brand,
.isp-brand:hover,
.isp-sidebar .nav-link,
.isp-sidebar .nav-link:hover,
.isp-sidebar .nav-link.active {
    color: #fff !important;
}
.isp-brand-icon {
    background: #34558a;
    color: #fff;
}
.isp-brand-subtitle,
.isp-menu-heading {
    color: #c2d2ed !important;
}
.isp-sidebar .nav-link {
    transition: background-color .18s ease, border-color .18s ease, box-shadow .18s ease;
}
.isp-sidebar .nav-link:focus-visible,
.isp-sidebar-user-toggle:focus-visible {
    outline: 3px solid #a9c7f5;
    outline-offset: 2px;
    position: relative;
    z-index: 1;
}
.isp-sidebar .nav-link:hover {
    background: rgba(183, 207, 246, .13) !important;
    border-color: rgba(213, 228, 251, .10);
    transform: none;
}
.isp-sidebar .nav-link.active {
    background: linear-gradient(100deg, #34558a, #3d639f) !important;
    border-color: rgba(218, 232, 255, .18);
    box-shadow: inset 3px 0 0 #a9c7f5, 0 4px 12px rgba(4, 13, 34, .22);
}
.isp-sidebar .nav-link .isp-menu-icon,
.isp-sidebar .isp-profile-chevron {
    color: #e4edfc;
}
.isp-sidebar-footer {
    background: rgba(9, 19, 44, .40);
    border-top-color: rgba(255, 255, 255, .13);
}
.isp-sidebar-user-toggle:hover {
    background: rgba(183, 207, 246, .12);
    border-color: rgba(213, 228, 251, .14);
}
.isp-user-avatar {
    background: #34558a;
}
.isp-sidebar-user-role {
    color: #c2d2ed;
}
.isp-profile-dropdown {
    background: #172b50;
    border-color: rgba(220, 233, 255, .18);
}
.isp-profile-dropdown-item,
.isp-profile-dropdown-item:hover,
.isp-profile-logout,
.isp-profile-logout:hover {
    color: #fff;
}
.isp-profile-dropdown-item:hover,
.isp-profile-logout:hover {
    background: #294777;
}
.isp-profile-dropdown-divider {
    background: rgba(220, 233, 255, .16);
}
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
    z-index: 1;
    top: calc(100% + 8px);
    right: 0;
    width: 220px;
    margin-top: 0;
}

/* Keep the sidebar scroll offset when normal links load a new page. */
.isp-sidebar-body {
    scrollbar-width: thin !important;
    scrollbar-color: rgba(193, 211, 239, .48) transparent !important;
    -ms-overflow-style: auto !important;
    overscroll-behavior-y: contain;
}
.isp-sidebar-body::-webkit-scrollbar {
    display: block !important;
    width: 6px !important;
}
.isp-sidebar-body::-webkit-scrollbar-track {
    background: transparent;
}
.isp-sidebar-body::-webkit-scrollbar-thumb {
    background: rgba(193, 211, 239, .38);
    border: 1px solid transparent;
    border-radius: 10px;
    background-clip: padding-box;
}
.isp-sidebar-body::-webkit-scrollbar-thumb:hover {
    background: rgba(193, 211, 239, .62);
    background-clip: padding-box;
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
        <div class="isp-brand-subtitle mt-2 ms-1">Management System</div>
    </div>

    {{-- NAVIGATION --}}
    <div class="isp-sidebar-body">
    <nav class="nav flex-column">
        <div class="isp-menu-heading">OVERVIEW</div>
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           @if(request()->routeIs('dashboard')) aria-current="page" @endif>
            <i class="bi bi-grid-1x2-fill isp-menu-icon"></i>
            <span>Dashboard</span>
        </a>
        <div class="isp-menu-heading">INVENTORY</div>
        <a href="{{ route('products.index') }}"
           class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
           @if(request()->routeIs('products.*')) aria-current="page" @endif>
            <i class="bi bi-box-seam isp-menu-icon"></i>
            <span>Products</span>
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
        <div class="isp-menu-heading">OPERATIONS</div>
        <a href="{{ route('usage-infos.index') }}"
           class="nav-link {{ request()->routeIs('usage-infos.*') ? 'active' : '' }}"
           @if(request()->routeIs('usage-infos.*')) aria-current="page" @endif>
            <i class="bi bi-arrow-left-right isp-menu-icon"></i>
            <span>Usage Infos</span>
        </a>
        <a href="{{ route('stock-receipts.index') }}"
           class="nav-link {{ request()->routeIs('stock-receipts.*') ? 'active' : '' }}"
           @if(request()->routeIs('stock-receipts.*')) aria-current="page" @endif>
            <i class="bi bi-box-arrow-in-down isp-menu-icon"></i>
            <span>Stock Receipts</span>
        </a>
        <a href="{{ route('router-transactions.index') }}"
           class="nav-link {{ request()->routeIs('router-transactions.*') ? 'active' : '' }}"
           @if(request()->routeIs('router-transactions.*')) aria-current="page" @endif>
            <i class="bi bi-receipt isp-menu-icon"></i>
            <span>Router Transactions</span>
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
</div>{{-- USER PROFILE DROPDOWN --}}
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

        <span class="isp-topbar-user">
            {{ Auth::user()->name ?? 'ISP Inventory' }}
        </span>

        <div class="ms-auto d-flex align-items-center gap-2">
            @auth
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
                        <span class="isp-topbar-profile-name">{{ Auth::user()->name }}</span>
                        <i class="bi bi-chevron-down isp-topbar-profile-chevron"
                            :class="{ 'rotate-180': profileOpen }" aria-hidden="true"></i>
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
