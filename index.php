
<?php
$features = [
    [
        'icon' => 'box-seam',
        'title' => 'Product Management',
        'description' => 'Easily manage products, categories, pricing and product information.'
    ],
    [
        'icon' => 'boxes',
        'title' => 'Stock Management',
        'description' => 'Monitor inventory levels, stock movements and low stock alerts.'
    ],
    [
        'icon' => 'truck',
        'title' => 'Supplier Management',
        'description' => 'Organize supplier information and manage purchasing activities.'
    ],
    [
        'icon' => 'people',
        'title' => 'Customer Management',
        'description' => 'Manage customer information and keep track of sales history.'
    ],
    [
        'icon' => 'cart-check',
        'title' => 'Sales & Purchases',
        'description' => 'Record sales, manage purchases and monitor business transactions.'
    ],
    [
        'icon' => 'bar-chart-line',
        'title' => 'Reports & Analytics',
        'description' => 'Understand your business performance with clear reports and insights.'
    ]
];

$statistics = [
    ['Total Products', '1,248', 'box-seam', 'blue'],
    ['Stock Value', '$48,560', 'wallet2', 'green'],
    ['Total Sales', '$12,840', 'cart-check', 'purple'],
    ['Low Stock Items', '18', 'exclamation-triangle', 'orange']
];
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Inventory Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        /* ==============================
           GLOBAL STYLES
        ============================== */

        :root {
            --primary: #2563eb;
            --primary-light: #60a5fa;
            --background: #0f172a;
            --surface: #111c2e;
            --card: #1e293b;
            --border: #334155;
            --text: #f8fafc;
            --muted: #94a3b8;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'Inter', Arial, sans-serif;
        }

        a {
            text-decoration: none;
        }

        ::selection {
            background: var(--primary);
            color: #ffffff;
        }

        /* ==============================
           NAVIGATION BAR
        ============================== */

        .welcome-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 16px 0;
            background: rgba(15, 23, 42, 0.94);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(148, 163, 184, 0.12);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ffffff;
        }

        .brand:hover {
            color: #ffffff;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--primary);
            color: #ffffff;
            font-size: 25px;
            box-shadow: 0 4px 18px rgba(37, 99, 235, 0.25);
        }

        .brand-name {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: 0.6px;
            line-height: 1.3;
        }

        .brand-subtitle {
            font-size: 10px;
            color: var(--muted);
            font-weight: 400;
        }

        .welcome-navbar .nav-link {
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 500;
            margin: 0 10px;
            transition: 0.2s;
        }

        .welcome-navbar .nav-link:hover {
            color: var(--primary-light);
        }

        .navbar-toggler {
            border: 1px solid var(--border);
        }

        /* ==============================
           BUTTONS
        ============================== */

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 22px;
            border: 1px solid var(--primary);
            border-radius: 9px;
            background: var(--primary);
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-primary-custom:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.25);
        }

        .btn-outline-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 22px;
            border: 1px solid #475569;
            border-radius: 9px;
            color: #e2e8f0;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-outline-custom:hover {
            background: #1e293b;
            border-color: var(--primary-light);
            color: #ffffff;
        }

        /* ==============================
           HERO SECTION
        ============================== */

        .hero-section {
            position: relative;
            display: flex;
            align-items: center;
            min-height: calc(100vh - 77px);
            min-height: calc(100dvh - 77px);
            padding: 80px 0;
            overflow: hidden;
            background:
                radial-gradient(
                    ellipse at 80% 40%,
                    rgba(37, 99, 235, 0.15),
                    transparent 50%
                ),
                #0f172a;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(
                    rgba(148, 163, 184, 0.035) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    90deg,
                    rgba(148, 163, 184, 0.035) 1px,
                    transparent 1px
                );
            background-size: 45px 45px;
            pointer-events: none;
        }

        .hero-section .container {
            position: relative;
            z-index: 1;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            margin-bottom: 24px;
            border: 1px solid rgba(59, 130, 246, 0.25);
            border-radius: 30px;
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-light);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .hero-title {
            font-size: clamp(38px, 5vw, 64px);
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 24px;
        }

        .gradient-text {
            background: linear-gradient(
                90deg,
                #60a5fa,
                #818cf8
            );
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-description {
            max-width: 530px;
            font-size: 16px;
            line-height: 1.9;
            color: var(--muted);
            margin-bottom: 30px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .hero-benefits {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 28px;
        }

        .hero-benefits span {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--muted);
            font-size: 12px;
        }

        .hero-benefits i {
            color: #60a5fa;
            font-size: 15px;
        }

        /* ==============================
           DASHBOARD PREVIEW
        ============================== */

        .dashboard-preview {
            position: relative;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 18px;
            padding: 18px;
            box-shadow:
                0 30px 80px rgba(0, 0, 0, 0.3),
                0 0 60px rgba(37, 99, 235, 0.08);
        }

        .preview-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 15px;
            margin-bottom: 16px;
            border-bottom: 1px solid #334155;
        }

        .window-dots {
            display: flex;
            gap: 6px;
        }

        .window-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
        }

        .dot-red {
            background: #ef4444;
        }

        .dot-yellow {
            background: #f59e0b;
        }

        .dot-green {
            background: #22c55e;
        }

        .preview-header span {
            font-size: 11px;
            color: var(--muted);
        }

        .preview-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .preview-heading h5 {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 5px;
        }

        .preview-heading p {
            font-size: 11px;
            color: var(--muted);
            margin: 0;
        }

        .demo-label {
            font-size: 10px;
            color: var(--muted);
            border: 1px solid #475569;
            padding: 5px 9px;
            border-radius: 5px;
        }

        .preview-stat {
            background: #0f172a;
            border: 1px solid #29364a;
            border-radius: 11px;
            padding: 15px;
            height: 100%;
            transition: 0.2s;
        }

        .preview-stat:hover {
            border-color: #3b82f6;
            transform: translateY(-2px);
        }

        .preview-stat-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            font-size: 17px;
            margin-bottom: 12px;
        }

        .icon-blue {
            background: rgba(37, 99, 235, 0.15);
            color: #60a5fa;
        }

        .icon-green {
            background: rgba(34, 197, 94, 0.12);
            color: #4ade80;
        }

        .icon-purple {
            background: rgba(168, 85, 247, 0.12);
            color: #c084fc;
        }

        .icon-orange {
            background: rgba(249, 115, 22, 0.12);
            color: #fb923c;
        }

        .preview-stat p {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 6px;
        }

        .preview-stat h3 {
            font-size: 23px;
            font-weight: 700;
            margin: 0;
        }

        /* ==============================
           CHART PREVIEW
        ============================== */

        .preview-chart {
            background: #0f172a;
            border: 1px solid #29364a;
            border-radius: 11px;
            padding: 16px;
            margin-top: 14px;
        }

        .preview-chart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }

        .preview-chart-header h6 {
            font-size: 13px;
            font-weight: 600;
            margin: 0;
        }

        .preview-chart-header span {
            color: var(--muted);
            font-size: 10px;
        }

        .chart-wrapper {
            position: relative;
            height: 170px;
        }

        /* ==============================
           FEATURES SECTION
        ============================== */

        .features-section {
            padding: 90px 0;
            background: #111c2e;
            border-top: 1px solid #263449;
        }

        .section-heading {
            max-width: 650px;
            text-align: center;
            margin: 0 auto 45px;
        }

        .section-label {
            color: var(--primary-light);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .section-heading h2 {
            font-size: clamp(27px, 4vw, 38px);
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 15px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }

        .feature-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 14px;
            padding: 26px;
            height: 100%;
            transition: all 0.25s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: #3b82f6;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            display: grid;
            place-items: center;
            background: rgba(37, 99, 235, 0.12);
            color: var(--primary-light);
            border: 1px solid rgba(59, 130, 246, 0.15);
            border-radius: 11px;
            font-size: 24px;
            margin-bottom: 22px;
        }

        .feature-card h5 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        /* ==============================
           ABOUT SECTION
        ============================== */

        .about-section {
            padding: 90px 0;
        }

        .about-visual {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 320px;
            background:
                radial-gradient(
                    circle,
                    rgba(37, 99, 235, 0.2),
                    transparent 70%
                ),
                #111c2e;
            border: 1px solid #334155;
            border-radius: 20px;
        }

        .about-visual-icon {
            width: 150px;
            height: 150px;
            display: grid;
            place-items: center;
            border-radius: 30px;
            border: 1px solid rgba(96, 165, 250, 0.3);
            background: rgba(37, 99, 235, 0.12);
            color: #60a5fa;
            font-size: 85px;
            box-shadow: 0 0 60px rgba(37, 99, 235, 0.12);
        }

        .about-content h2 {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 20px;
        }

        .about-content p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
        }

        .about-benefit {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
            font-size: 14px;
            color: #cbd5e1;
        }

        .about-benefit i {
            color: #4ade80;
            font-size: 18px;
        }

        /* ==============================
           CALL TO ACTION
        ============================== */

        .cta-section {
            padding: 0 0 80px;
        }

        .cta-card {
            padding: 55px 25px;
            text-align: center;
            border: 1px solid rgba(96, 165, 250, 0.25);
            border-radius: 20px;
            background: linear-gradient(
                135deg,
                #172554,
                #1e3a8a,
                #172554
            );
        }

        .cta-card h2 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .cta-card p {
            color: #bfdbfe;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 24px;
            background: #ffffff;
            color: #1d4ed8;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s;
        }

        .btn-cta:hover {
            background: #dbeafe;
            color: #1e40af;
            transform: translateY(-2px);
        }

        /* ==============================
           FOOTER
        ============================== */

        .welcome-footer {
            padding: 40px 0 20px;
            border-top: 1px solid #263449;
            background: #0b1220;
        }

        .footer-description {
            max-width: 320px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin-top: 16px;
        }

        .footer-heading {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: var(--muted);
            font-size: 12px;
            transition: 0.2s;
        }

        .footer-links a:hover {
            color: var(--primary-light);
        }

        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            border-top: 1px solid #263449;
            padding-top: 20px;
            margin-top: 30px;
            font-size: 11px;
            color: #64748b;
        }

        /* ==============================
           RESPONSIVE DESIGN
        ============================== */

        @media (max-width: 991px) {
            .hero-section {
                min-height: auto;
                padding: 65px 0;
            }

            .hero-content {
                text-align: center;
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-actions,
            .hero-benefits {
                justify-content: center;
            }

            .dashboard-preview {
                max-width: 600px;
                margin: 30px auto 0;
            }

            .navbar-collapse {
                padding-top: 20px;
            }

            .welcome-navbar .nav-link {
                margin: 5px 0;
            }

            .about-content {
                margin-top: 25px;
            }
        }

        @media (max-width: 576px) {
            .hero-section {
                padding: 45px 0;
            }

            .hero-title {
                font-size: 36px;
                letter-spacing: -1px;
            }

            .hero-description {
                font-size: 14px;
            }

            .hero-actions a {
                width: 100%;
            }

            .hero-benefits {
                gap: 12px;
            }

            .dashboard-preview {
                padding: 12px;
            }

            .preview-stat {
                padding: 12px;
            }

            .preview-stat h3 {
                font-size: 19px;
            }

            .features-section,
            .about-section {
                padding: 55px 0;
            }

            .about-visual {
                min-height: 250px;
            }

            .cta-card h2 {
                font-size: 25px;
            }

            .footer-bottom {
                justify-content: center;
                text-align: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            * {
                transition: none !important;
            }
        }
    </style>

</head>

<body>

    <!-- ==========================
         NAVIGATION
    =========================== -->

    <nav class="navbar navbar-expand-lg navbar-dark welcome-navbar">

        <div class="container">

            <a href="#home" class="brand">

                <div class="brand-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <div>
                    <div class="brand-name">INVENTORY</div>
                    <div class="brand-subtitle">
                        Management System
                    </div>
                </div>

            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                 id="navbarMenu">

                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">
                        <a href="#home" class="nav-link">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#features" class="nav-link">
                            Features
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#about" class="nav-link">
                            About
                        </a>
                    </li>

                </ul>

                <a href="auth/login.php"
                   class="btn-primary-custom">

                    <i class="bi bi-box-arrow-in-right"></i>
                    Sign In

                </a>

            </div>

        </div>

    </nav>

    <!-- ==========================
         HERO SECTION
    =========================== -->

    <section class="hero-section" id="home">

        <div class="container">

            <div class="row align-items-center g-5">

                <!-- Hero Content -->
                <div class="col-lg-6">

                    <div class="hero-content">

                        <div class="hero-label">
                            <i class="bi bi-lightning-charge-fill"></i>
                            SMART INVENTORY SOLUTION
                        </div>

                        <h1 class="hero-title">

                            Manage your inventory with

                            <span class="gradient-text">
                                confidence.
                            </span>

                        </h1>

                        <p class="hero-description">

                            Simplify stock management, track sales
                            and purchases, manage suppliers and
                            customers, and grow your business with
                            one powerful inventory management system.

                        </p>

                        <div class="hero-actions">

                            <a href="auth/login.php"
                               class="btn-primary-custom">

                                Get Started
                                <i class="bi bi-arrow-right"></i>

                            </a>

                            <a href="#features"
                               class="btn-outline-custom">

                                <i class="bi bi-grid"></i>
                                Explore Features

                            </a>

                        </div>

                        <div class="hero-benefits">

                            <span>
                                <i class="bi bi-shield-check"></i>
                                Secure Access
                            </span>

                            <span>
                                <i class="bi bi-check-circle"></i>
                                Easy Management
                            </span>

                            <span>
                                <i class="bi bi-laptop"></i>
                                Responsive Design
                            </span>

                        </div>

                    </div>

                </div>

                <!-- Dashboard Preview -->
                <div class="col-lg-6">

                    <div class="dashboard-preview">

                        <div class="preview-header">

                            <div class="window-dots">

                                <div class="window-dot dot-red"></div>
                                <div class="window-dot dot-yellow"></div>
                                <div class="window-dot dot-green"></div>

                            </div>

                            <span>
                                <i class="bi bi-shield-lock me-1"></i>
                                Inventory Dashboard
                            </span>

                        </div>

                        <div class="preview-heading">

                            <div>
                                <h5>Dashboard Overview</h5>
                                <p>Your business at a glance</p>
                            </div>

                            <span class="demo-label">
                                Sample Data
                            </span>

                        </div>

                        <!-- Preview Statistics -->
                        <div class="row g-3">

                            <?php foreach ($statistics as $stat): ?>

                                <div class="col-6">

                                    <div class="preview-stat">

                                        <div class="preview-stat-icon icon-<?= $stat[3] ?>">

                                            <i class="bi bi-<?= $stat[2] ?>"></i>

                                        </div>

                                        <p><?= $stat[0] ?></p>

                                        <h3><?= $stat[1] ?></h3>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        </div>

                        <!-- Preview Chart -->
                        <div class="preview-chart">

                            <div class="preview-chart-header">

                                <h6>Sales Overview</h6>

                                <span>Last 6 months</span>

                            </div>

                            <div class="chart-wrapper">
                                <canvas id="previewChart"></canvas>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- ==========================
         FEATURES SECTION
    =========================== -->

    <section class="features-section" id="features">

        <div class="container">

            <div class="section-heading">

                <div class="section-label">
                    System Features
                </div>

                <h2>
                    Everything your business needs
                </h2>

                <p>

                    Powerful tools designed to simplify your
                    daily inventory operations and help you
                    manage your business more efficiently.

                </p>

            </div>

            <div class="row g-4">

                <?php foreach ($features as $feature): ?>

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="feature-card">

                            <div class="feature-icon">

                                <i class="bi bi-<?= $feature['icon'] ?>"></i>

                            </div>

                            <h5><?= $feature['title'] ?></h5>

                            <p><?= $feature['description'] ?></p>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- ==========================
         ABOUT SECTION
    =========================== -->

    <section class="about-section" id="about">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <div class="about-visual">

                        <div class="about-visual-icon">
                            <i class="bi bi-boxes"></i>
                        </div>

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="about-content">

                        <div class="section-label">
                            About Our System
                        </div>

                        <h2>

                            Built to simplify your
                            inventory operations.

                        </h2>

                        <p>

                            Our Inventory Management System is
                            designed to help businesses organize
                            products, monitor stock, manage
                            transactions, and access important
                            business information from one
                            centralized platform.

                        </p>

                        <p>

                            Whether you manage a small shop or
                            a growing business, the system
                            provides a simple and organized
                            approach to daily inventory operations.

                        </p>

                        <div class="about-benefit">
                            <i class="bi bi-check-circle-fill"></i>
                            Centralized inventory management
                        </div>

                        <div class="about-benefit">
                            <i class="bi bi-check-circle-fill"></i>
                            Organized product and category records
                        </div>

                        <div class="about-benefit">
                            <i class="bi bi-check-circle-fill"></i>
                            Sales and purchase tracking
                        </div>

                        <div class="about-benefit">
                            <i class="bi bi-check-circle-fill"></i>
                            User-friendly management dashboard
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- ==========================
         CALL TO ACTION
    =========================== -->

    <section class="cta-section">

        <div class="container">

            <div class="cta-card">

                <h2>
                    Ready to manage your inventory?
                </h2>

                <p>

                    Sign in to your account and start
                    managing your business in one place.

                </p>

                <a href="auth/login.php" class="btn-cta">

                    Access Your Dashboard
                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

        </div>

    </section>

    <!-- ==========================
         FOOTER
    =========================== -->

    <footer class="welcome-footer">

        <div class="container">

            <div class="row g-4">

                <div class="col-lg-6">

                    <a href="#home" class="brand">

                        <div class="brand-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <div>
                            <div class="brand-name">INVENTORY</div>

                            <div class="brand-subtitle">
                                Management System
                            </div>
                        </div>

                    </a>

                    <p class="footer-description">

                        A modern inventory management solution
                        designed to simplify business operations
                        and keep your inventory organized.

                    </p>

                </div>

                <div class="col-6 col-lg-3">

                    <h6 class="footer-heading">
                        Quick Links
                    </h6>

                    <ul class="footer-links">

                        <li>
                            <a href="#home">Home</a>
                        </li>

                        <li>
                            <a href="#features">Features</a>
                        </li>

                        <li>
                            <a href="#about">About System</a>
                        </li>

                    </ul>

                </div>

                <div class="col-6 col-lg-3">

                    <h6 class="footer-heading">
                        System Access
                    </h6>

                    <ul class="footer-links">

                        <li>
                            <a href="auth/login.php">
                                Sign In
                            </a>
                        </li>

                        <li>
                            <a href="dashboard.php">
                                Dashboard
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

            <div class="footer-bottom">

                <span>

                    &copy; <?= date('Y') ?>
                    Inventory Management System.
                    All rights reserved.

                </span>

                <span>
                    <i class="bi bi-code-slash me-1"></i>
                    Designed for better inventory management
                </span>

            </div>

        </div>

    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <script>
        // Dashboard preview chart
        document.addEventListener('DOMContentLoaded', function () {

            if (typeof Chart === 'undefined') {
                return;
            }

            const canvas = document.getElementById('previewChart');
            const ctx = canvas.getContext('2d');

            const gradient = ctx.createLinearGradient(
                0, 0, 0, 180
            );

            gradient.addColorStop(
                0,
                'rgba(59, 130, 246, 0.35)'
            );

            gradient.addColorStop(
                1,
                'rgba(59, 130, 246, 0)'
            );

            new Chart(ctx, {

                type: 'line',

                data: {

                    labels: [
                        'Jul',
                        'Aug',
                        'Sep',
                        'Oct',
                        'Nov',
                        'Dec'
                    ],

                    datasets: [{

                        label: 'Sales',

                        data: [
                            4500,
                            6800,
                            5600,
                            8900,
                            10200,
                            12840
                        ],

                        borderColor: '#60a5fa',
                        backgroundColor: gradient,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#60a5fa',
                        pointBorderColor: '#0f172a'

                    }]

                },

                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {

                        legend: {
                            display: false
                        },

                        tooltip: {

                            callbacks: {

                                label: function (context) {

                                    return 'Sales: $' +
                                        context.parsed.y.toLocaleString();

                                }

                            }

                        }

                    },

                    scales: {

                        x: {

                            grid: {
                                display: false
                            },

                            border: {
                                display: false
                            },

                            ticks: {
                                color: '#94a3b8',
                                font: {
                                    size: 10
                                }
                            }

                        },

                        y: {

                            beginAtZero: true,

                            border: {
                                display: false
                            },

                            grid: {
                                color: 'rgba(148, 163, 184, 0.08)'
                            },

                            ticks: {

                                color: '#64748b',

                                font: {
                                    size: 10
                                },

                                callback: function (value) {

                                    return '$' +
                                        (value / 1000) + 'k';

                                }

                            }

                        }

                    }

                }

            });

        });

        // Close mobile navigation after clicking a link
        document.querySelectorAll('#navbarMenu .nav-link')
            .forEach(function (link) {

                link.addEventListener('click', function () {

                    const menu = document.getElementById('navbarMenu');

                    if (
                        menu.classList.contains('show') &&
                        typeof bootstrap !== 'undefined'
                    ) {

                        bootstrap.Collapse
                            .getOrCreateInstance(menu, {
                                toggle: false
                            })
                            .hide();

                    }

                });

            });
    </script>

</body>

</html>
