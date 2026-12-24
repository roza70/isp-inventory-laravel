<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="ISP Inventory Management System by Square Informatix Limited. Manage network devices, warehouses, usage and inventory operations.">

    <meta name="theme-color" content="#14213d">

    <title>ISP Inventory Management System | Square Informatix Limited</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="sil-landing-page">

    <!-- HEADER / NAVIGATION -->
    <header class="sil-header">
        <div class="sil-container sil-nav-wrap">

            <a href="{{ url('/') }}" class="sil-brand" aria-label="Square Informatix Home">
                <img
                    src="{{ asset('images/square-informatix-logo.png') }}"
                    alt="Square Informatix Limited">
            </a>

            <button
                class="sil-menu-toggle"
                id="silMenuToggle"
                type="button"
                aria-label="Toggle navigation"
                aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>

            <nav class="sil-nav" id="silNavigation" aria-label="Main navigation">

                <a href="#home" class="active">Home</a>
                <a href="#about">About Us</a>
                <a href="#solutions">Solutions</a>
                <a href="#technology">Technology</a>
                <a href="#workflow">Workflow</a>
                <a href="#contact">Contact</a>

                @auth
                <a href="{{ route('dashboard') }}" class="sil-nav-button">
                    Dashboard
                    <i class="bi bi-arrow-up-right"></i>
                </a>
                @else
                <a href="{{ route('login') }}" class="sil-nav-button">
                    Login
                    <i class="bi bi-arrow-up-right"></i>
                </a>
                @endauth

            </nav>
        </div>
    </header>


    <main>

        <!-- HERO SECTION -->
        <section class="sil-hero" id="home">

            <div class="sil-hero-glow sil-glow-one"></div>
            <div class="sil-hero-glow sil-glow-two"></div>

            <div class="sil-container sil-hero-grid">

                <!-- HERO LEFT CONTENT -->
                <div class="sil-hero-content">

                    <div class="sil-eyebrow">
                        <span class="sil-eyebrow-dot"></span>
                        INVENTORY MANAGEMENT SYSTEM
                    </div>

                    <h1 class="sil-hero-title">
                        <span class="sil-title-left">
                            Smarter Inventory Management
                        </span>
                        <span class="sil-title-right">
                            for Network Operations
                        </span>
                    </h1>

                    <!-- NETWORK TOWER AND DYNAMIC CONNECTION LINES -->
                    <div class="sil-network-tower-wrap">
                        <svg class="sil-network-tower" viewBox="0 0 520 120"
                            xmlns="http://www.w3.org/2000/svg">

                            <!-- Tower -->
                            <g class="tower-structure" fill="none"
                                stroke="#249bc5" stroke-width="3"
                                stroke-linecap="round" stroke-linejoin="round">

                                <path d="M48 12 L18 108 M48 12 L78 108 M18 108 H78" />
                                <path d="M28 80 H68 M34 60 H62 M40 38 H56" />
                                <path d="M28 80 L62 60 M68 80 L34 60 M34 60 L56 38" />
                                <path d="M48 12 V0" />
                                <path d="M38 18 Q48 7 58 18" />
                                <path d="M30 25 Q48 2 66 25" />
                            </g>

                            <!-- Spreading network wires -->
                            <g fill="none" stroke="#27a9d0" stroke-width="2.5"
                                stroke-linecap="round">

                                <path class="network-wire wire-one"
                                    d="M78 38 C145 38 165 12 230 12 H500" />

                                <path class="network-wire wire-two"
                                    d="M78 60 C155 60 185 60 270 60 H500" />

                                <path class="network-wire wire-three"
                                    d="M78 82 C145 82 180 108 240 108 H500" />
                            </g>

                            <!-- Signal points -->
                            <g fill="#e995bd">
                                <circle class="tower-signal" cx="230" cy="12" r="4" />
                                <circle class="tower-signal" cx="270" cy="60" r="4" />
                                <circle class="tower-signal" cx="240" cy="108" r="4" />
                            </g>
                        </svg>
                    </div>


                    <p class="sil-hero-description">
                        A smarter way to manage network devices, monitor stock,
                        organize warehouses and track equipment usage —
                        all from one centralized inventory management system.
                    </p>

                    <div class="sil-hero-actions">

                        @auth
                        <a href="{{ route('dashboard') }}" class="sil-btn sil-btn-primary">
                            Open Dashboard
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        @else
                        <a href="{{ route('login') }}" class="sil-btn sil-btn-primary">
                            Get Started
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        @endauth

                        <a href="#about" class="sil-btn sil-btn-light">
                            Explore More
                            <i class="bi bi-play-circle"></i>
                        </a>

                    </div>

                    <div class="sil-hero-trust">
                        <span>
                            <i class="bi bi-check-circle-fill"></i>
                            Centralized Inventory
                        </span>

                        <span>
                            <i class="bi bi-check-circle-fill"></i>
                            Device Tracking
                        </span>

                        <span>
                            <i class="bi bi-check-circle-fill"></i>
                            Smart Reporting
                        </span>
                    </div>

                </div>



                <!-- HERO RIGHT: NETWORK OPERATIONS IMAGE -->
                <div class="sil-hero-visual sil-inventory-visual">

                    <div class="sil-visual-glow"></div>

                    <img
                        src="{{ asset('images/network-operations-room.png') }}"
                        alt="Square Informatix Network Operations Department"
                        class="sil-inventory-hero-image">

                    <!-- FLOATING STOCK CARD -->
                    <div class="sil-floating-card floating-stock">
                        <div class="floating-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <div>
                            <small>Available Stock</small>
                            <strong>Stock Tracking</strong>
                        </div>

                        <i class="bi bi-check-circle-fill floating-check"></i>
                    </div>

                    <!-- FLOATING DEVICE CARD -->
                    <div class="sil-floating-card floating-device">
                        <div class="floating-icon">
                            <i class="bi bi-router"></i>
                        </div>

                        <div>
                            <small>Device Management</small>
                            <strong>Device Monitoring</strong>
                        </div>
                    </div>

                    <!-- FLOATING REPORT CARD -->
                    <div class="sil-floating-card floating-usage">
                        <div class="floating-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>

                        <div>
                            <small>Inventory Overview</small>
                            <strong>Usage &amp; Reports</strong>
                        </div>
                    </div>

                </div>


            </div>


            <div class="sil-hero-bottom">
                <span>BUILT FOR NETWORK OPERATIONS</span>
                <i class="bi bi-arrow-down"></i>
            </div>

        </section>


        <!-- ABOUT COMPANY -->
        <section class="sil-section sil-about" id="about">

            <div class="sil-container sil-about-grid">

                <div class="sil-about-visual">

                    <div class="sil-about-image-main">
                        <img
                            src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1000&q=85"
                            alt="Technology team working together"
                            loading="lazy">
                    </div>

                    <div class="sil-about-image-small">
                        <img
                            src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=85"
                            alt="Electronic technology hardware"
                            loading="lazy">
                    </div>

                    <div class="sil-about-experience">
                        <i class="bi bi-lightbulb"></i>
                        <strong>Smart</strong>
                        <span>Technology Solutions</span>
                    </div>

                </div>


                <div class="sil-about-content">

                    <span class="sil-section-kicker">
                        ABOUT THE COMPANY
                    </span>

                    <h2>
                        Technology that makes work
                        <span>smarter.</span>
                    </h2>

                    <p>
                        Square Informatix Limited is an ICT solutions and
                        software service provider focused on delivering
                        technology-driven business solutions.
                    </p>

                    <p>
                        This ISP Inventory Management System is designed to
                        support network operations by organizing inventory,
                        tracking individual devices, managing warehouses and
                        maintaining equipment usage records.
                    </p>


                    <div class="sil-about-points">

                        <div>
                            <i class="bi bi-check2-circle"></i>
                            Organized inventory records
                        </div>

                        <div>
                            <i class="bi bi-check2-circle"></i>
                            Device issue and return tracking
                        </div>

                        <div>
                            <i class="bi bi-check2-circle"></i>
                            Warehouse and stock management
                        </div>

                        <div>
                            <i class="bi bi-check2-circle"></i>
                            Operational reports and insights
                        </div>

                    </div>


                    <a href="#solutions" class="sil-text-link">
                        Explore Our Solutions
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

        </section>


        <!-- SOLUTIONS -->
        <section class="sil-section sil-solutions" id="solutions">

            <div class="sil-container">

                <div class="sil-section-heading">

                    <span class="sil-section-kicker">
                        WHAT THE SYSTEM OFFERS
                    </span>

                    <h2>
                        Everything you need to manage
                        <span>your inventory.</span>
                    </h2>

                    <p>
                        A centralized platform for managing devices,
                        stock operations and network equipment records.
                    </p>

                </div>


                <div class="sil-solution-grid">

                    <article class="sil-solution-card card-blue">

                        <div class="sil-card-icon">
                            <i class="bi bi-boxes"></i>
                        </div>

                        <span class="sil-card-number">01</span>

                        <h3>Product Master</h3>

                        <p>
                            Maintain product models, brands, categories
                            and equipment information.
                        </p>

                        <a href="{{ route('login') }}">
                            Explore
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </article>


                    <article class="sil-solution-card card-purple">

                        <div class="sil-card-icon">
                            <i class="bi bi-router"></i>
                        </div>

                        <span class="sil-card-number">02</span>

                        <h3>Device Management</h3>

                        <p>
                            Track individual devices with serial numbers,
                            MAC addresses and status.
                        </p>

                        <a href="{{ route('login') }}">
                            Explore
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </article>


                    <article class="sil-solution-card card-orange">

                        <div class="sil-card-icon">
                            <i class="bi bi-building"></i>
                        </div>

                        <span class="sil-card-number">03</span>

                        <h3>Warehouse Management</h3>

                        <p>
                            Organize warehouse locations and monitor
                            available equipment.
                        </p>

                        <a href="{{ route('login') }}">
                            Explore
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </article>


                    <article class="sil-solution-card card-green">

                        <div class="sil-card-icon">
                            <i class="bi bi-person-check"></i>
                        </div>

                        <span class="sil-card-number">04</span>

                        <h3>Usage Management</h3>

                        <p>
                            Record device assignments, receiver
                            information and return history.
                        </p>

                        <a href="{{ route('login') }}">
                            Explore
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </article>


                    <article class="sil-solution-card card-pink">

                        <div class="sil-card-icon">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>

                        <span class="sil-card-number">05</span>

                        <h3>Stock Operations</h3>

                        <p>
                            Manage stock adjustments, transfers,
                            faulty devices and wastage.
                        </p>

                        <a href="{{ route('login') }}">
                            Explore
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </article>


                    <article class="sil-solution-card card-cyan">

                        <div class="sil-card-icon">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                        </div>

                        <span class="sil-card-number">06</span>

                        <h3>Inventory Reports</h3>

                        <p>
                            Review available stock, device usage
                            and inventory summaries.
                        </p>

                        <a href="{{ route('login') }}">
                            Explore
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </article>

                </div>

            </div>

        </section>


        <!-- NETWORK TECHNOLOGY -->
        <section class="sil-section sil-technology" id="technology">

            <div class="sil-container">

                <div class="sil-section-heading">

                    <span class="sil-section-kicker">
                        NETWORK TECHNOLOGY
                    </span>

                    <h2>
                        The technology behind
                        <span>network operations.</span>
                    </h2>

                    <p>
                        Explore the essential equipment and infrastructure
                        that keep modern networks connected.
                    </p>

                </div>


                <div class="sil-network-showcase">

                    <div class="sil-orbit orbit-one"></div>
                    <div class="sil-orbit orbit-two"></div>


                    <div class="sil-network-center">

                        <i class="bi bi-broadcast-pin"></i>

                        <strong>NETWORK</strong>

                        <small>CONNECTIVITY</small>

                    </div>


                    <div class="sil-orbit-track">

                        <div class="sil-orbit-item orbit-router">

                            <div class="sil-sticker sticker-router">
                                <i class="bi bi-router-fill"></i>
                                <span>Router</span>
                            </div>

                        </div>


                        <div class="sil-orbit-item orbit-switch">

                            <div class="sil-sticker sticker-switch">
                                <i class="bi bi-diagram-3-fill"></i>
                                <span>Switch</span>
                            </div>

                        </div>


                        <div class="sil-orbit-item orbit-server">

                            <div class="sil-sticker sticker-server">
                                <i class="bi bi-server"></i>
                                <span>Server</span>
                            </div>

                        </div>


                        <div class="sil-orbit-item orbit-cable">

                            <div class="sil-sticker sticker-hardware">
                                <i class="bi bi-cpu-fill"></i>
                                <span>Hardware</span>
                            </div>

                        </div>

                    </div>

                </div>


                <div class="sil-tech-caption">

                    <span>
                        <i class="bi bi-circle-fill"></i>
                        Network devices
                    </span>

                    <span>
                        <i class="bi bi-circle-fill"></i>
                        Connectivity
                    </span>

                    <span>
                        <i class="bi bi-circle-fill"></i>
                        IT infrastructure
                    </span>

                </div>

            </div>

        </section>


        <!-- SYSTEM CAPABILITIES -->
        <section class="sil-section sil-capabilities">

            <div class="sil-container sil-capability-grid">

                <div class="sil-capability-content">

                    <span class="sil-section-kicker">
                        SYSTEM CAPABILITIES
                    </span>

                    <h2>
                        More control.
                        <span>Better visibility.</span>
                    </h2>

                    <p>
                        Keep essential inventory information organized
                        and accessible through one management platform.
                    </p>


                    <div class="sil-capability-list">

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Centralized device records</span>
                        </div>

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Warehouse-wise stock visibility</span>
                        </div>

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Organization-wise usage history</span>
                        </div>

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Printable inventory reports</span>
                        </div>

                    </div>

                </div>


                <div class="sil-capability-circles">

                    <div class="sil-capability-circle circle-a">
                        <div>
                            <strong>01</strong>
                            <span>TRACK</span>
                        </div>
                    </div>

                    <div class="sil-capability-circle circle-b">
                        <div>
                            <strong>02</strong>
                            <span>MANAGE</span>
                        </div>
                    </div>

                    <div class="sil-capability-circle circle-c">
                        <div>
                            <strong>03</strong>
                            <span>MONITOR</span>
                        </div>
                    </div>

                    <div class="sil-capability-center">

                        <i class="bi bi-diagram-3-fill"></i>

                        <strong>
                            SMART<br>INVENTORY
                        </strong>

                    </div>

                </div>

            </div>

        </section>


        <!-- WORKFLOW -->
        <section class="sil-section sil-workflow" id="workflow">

            <div class="sil-container">

                <div class="sil-section-heading">

                    <span class="sil-section-kicker">
                        HOW IT WORKS
                    </span>

                    <h2>
                        A simple workflow for
                        <span>inventory control.</span>
                    </h2>

                    <p>
                        Follow the equipment journey from receiving to reporting.
                    </p>

                </div>


                <div class="sil-workflow-grid">

                    <div class="sil-workflow-step">

                        <div class="sil-workflow-icon step-blue">
                            <i class="bi bi-box-arrow-in-down"></i>
                        </div>

                        <span class="sil-step-number">01</span>

                        <h3>Receive</h3>

                        <p>
                            Register new devices and record
                            their identifying information.
                        </p>

                    </div>


                    <div class="sil-workflow-step">

                        <div class="sil-workflow-icon step-purple">
                            <i class="bi bi-house-check"></i>
                        </div>

                        <span class="sil-step-number">02</span>

                        <h3>Store</h3>

                        <p>
                            Keep devices organized by warehouse
                            and stock availability.
                        </p>

                    </div>


                    <div class="sil-workflow-step">

                        <div class="sil-workflow-icon step-orange">
                            <i class="bi bi-person-workspace"></i>
                        </div>

                        <span class="sil-step-number">03</span>

                        <h3>Assign</h3>

                        <p>
                            Assign available devices to organizations
                            and record receivers.
                        </p>

                    </div>


                    <div class="sil-workflow-step">

                        <div class="sil-workflow-icon step-green">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>

                        <span class="sil-step-number">04</span>

                        <h3>Monitor</h3>

                        <p>
                            Track device status, returns, stock
                            and operational reports.
                        </p>

                    </div>

                </div>

            </div>

        </section>


        <!-- CALL TO ACTION -->
        <section class="sil-cta" id="contact">

            <div class="sil-container sil-cta-inner">

                <div>

                    <span>READY TO EXPLORE?</span>

                    <h2>
                        Take control of your inventory operations.
                    </h2>

                    <p>
                        Access the ISP Inventory Management System.
                    </p>

                </div>


                @auth
                <a href="{{ route('dashboard') }}" class="sil-btn sil-btn-white">
                    Go to Dashboard
                    <i class="bi bi-arrow-right"></i>
                </a>
                @else
                <a href="{{ route('login') }}" class="sil-btn sil-btn-white">
                    Login to System
                    <i class="bi bi-arrow-right"></i>
                </a>
                @endauth

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="sil-footer">

        <div class="sil-container">

            <div class="sil-footer-grid">

                <div class="sil-footer-about">

                    <img
                        src="{{ asset('images/square-informatix-logo.png') }}"
                        alt="Square Informatix Limited">

                    <p>
                        ISP Inventory Management System —
                        a centralized solution for network device,
                        stock and warehouse management.
                    </p>

                </div>


                <div>

                    <h4>Quick Links</h4>

                    <a href="#home">Home</a>
                    <a href="#about">About Us</a>
                    <a href="#solutions">Solutions</a>
                    <a href="#workflow">Workflow</a>

                </div>


                <div>

                    <h4>System Modules</h4>

                    <a href="#solutions">Product Master</a>
                    <a href="#solutions">Device Management</a>
                    <a href="#solutions">Warehouse Management</a>
                    <a href="#solutions">Inventory Reports</a>

                </div>


                <div>

                    <h4>System Access</h4>

                    @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    @else
                    <a href="{{ route('login') }}">Login</a>
                    @endauth

                    <a href="#contact">Get Started</a>

                </div>

            </div>


            <div class="sil-footer-bottom">

                <span>
                    © {{ date('Y') }} Square Informatix Limited.
                    All rights reserved.
                </span>

                <span>
                    ISP Inventory Management System
                </span>

            </div>

        </div>

    </footer>


    <!-- MOBILE NAVIGATION SCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const toggle = document.getElementById('silMenuToggle');
            const nav = document.getElementById('silNavigation');

            if (!toggle || !nav) {
                return;
            }

            toggle.addEventListener('click', function() {

                const isOpen = nav.classList.toggle('show');

                toggle.classList.toggle('active');
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

            });


            nav.querySelectorAll('a').forEach(function(link) {

                link.addEventListener('click', function() {

                    nav.classList.remove('show');
                    toggle.classList.remove('active');
                    toggle.setAttribute('aria-expanded', 'false');

                });

            });


            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {

                    nav.classList.remove('show');
                    toggle.classList.remove('active');
                    toggle.setAttribute('aria-expanded', 'false');

                }

            });

        });
    </script>

</body>

</html>