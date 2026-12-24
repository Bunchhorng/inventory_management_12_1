<?php
    include __DIR__ . '/../includes/header.php'
?>
<style>

body {
    margin: 0;
    background: #f1f5f9;
    font-family: Arial, sans-serif;
}

.sidebar {
    --sidebar-width: 250px;

    width: var(--sidebar-width);
    height: 100vh;
    height: 100dvh;
    box-sizing: border-box;
    background: #111c2e;
    color: #ffffff;
    position: fixed;
    top: 0;
    left: 0;
    padding: 16px 12px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transition: transform 0.3s ease;
    z-index: 1000;
}

/* Brand */
.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 4px 6px 16px;
    margin-bottom: 10px;
    border-bottom: 1px solid #29364a;
    flex-shrink: 0;
}

.sidebar-brand .brand-icon {
    width: 40px;
    height: 40px;
    background: #2563eb;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.sidebar-brand .brand-icon i {
    font-size: 23px;
    color: #ffffff;
    margin: 0;
}

.brand-name {
    font-size: 17px;
    font-weight: 700;
    letter-spacing: 0.5px;
}

.brand-subtitle {
    display: block;
    font-size: 11px;
    font-weight: 400;
    color: #94a3b8;
    margin-top: 3px;
    white-space: nowrap;
}

/* Scrollable navigation */
.sidebar-menu {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
    overflow-x: hidden;
    scrollbar-width: thin;
    scrollbar-color: #334155 transparent;
}

.sidebar-menu::-webkit-scrollbar {
    width: 4px;
}

.sidebar-menu::-webkit-scrollbar-thumb {
    background: #334155;
    border-radius: 10px;
}

/* Section title */
.menu-title {
    font-size: 10px;
    color: #94a3b8;
    font-weight: 700;
    padding: 10px 10px 6px;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* Navigation links */
.sidebar .nav-link {
    color: #cbd5e1;
    padding: 10px 12px;
    min-height: 38px;
    border-radius: 7px;
    margin-bottom: 3px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    line-height: 1.3;
    font-weight: 500;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.2s ease;
}

.sidebar .nav-link i {
    font-size: 17px;
    width: 20px;
    text-align: center;
    flex-shrink: 0;
}

.sidebar .nav-link:hover {
    background: #1e2d43;
    color: #ffffff;
}

.sidebar .nav-link.active {
    background: #2563eb;
    color: #ffffff;
    box-shadow: 0 3px 8px rgba(37, 99, 235, 0.2);
}

/* Dropdown */
.sidebar .nav-link .bi-chevron-down {
    font-size: 11px;
    transition: transform 0.2s ease;
}

.sidebar .nav-link[aria-expanded="true"] .bi-chevron-down {
    transform: rotate(180deg);
}

.sidebar .submenu {
    margin: 3px 0 5px 21px;
    padding-left: 10px;
    border-left: 1px solid #334155;
}

.sidebar .submenu .nav-link {
    font-size: 12px;
    padding: 8px 10px;
    min-height: 32px;
}

/* System section */
.system-title {
    border-top: 1px solid #29364a;
    margin-top: 10px;
    padding-top: 14px;
}

/* Fixed bottom logout */
.sidebar-footer {
    flex-shrink: 0;
    padding-top: 10px;
    margin-top: 10px;
    border-top: 1px solid #29364a;
}

.sidebar .logout-link {
    color: #f87171;
    background: rgba(248, 113, 113, 0.07);
    margin-bottom: 0;
}

.sidebar .logout-link:hover {
    background: rgba(248, 113, 113, 0.15);
    color: #fca5a5;
}

/* Main content */
.main-content {
    margin-left: 250px;
    padding: 24px;
    min-height: 100vh;
}

/* Compact layout for short screens */
@media (max-height: 800px) {
    .sidebar {
        padding: 12px 10px;
    }

    .sidebar-brand {
        padding-bottom: 12px;
        margin-bottom: 4px;
    }

    .sidebar .nav-link {
        padding: 8px 10px;
        min-height: 34px;
        margin-bottom: 2px;
    }

    .menu-title {
        padding: 8px 10px 5px;
    }

    .system-title {
        margin-top: 6px;
    }
}

/* Mobile */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
    }

    .sidebar.show {
        transform: translateX(0);
    }

    .main-content {
        margin-left: 0;
        padding: 15px;
    }
}

</style>
<!-- Sidebar -->

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">

    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-box-seam"></i>
        </div>

        <div>
            <div class="brand-name">INVENTORY</div>
            <small class="brand-subtitle">
                Management System
            </small>
        </div>
    </div>

    <!-- Scrollable Menu -->
    <nav class="sidebar-menu">

        <div class="menu-title">Main Menu</div>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="../dashboard.php"
                   class="nav-link active">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#productMenu"
                   class="nav-link"
                   data-bs-toggle="collapse"
                   role="button"
                   aria-expanded="false"
                   aria-controls="productMenu">

                    <i class="bi bi-box"></i>
                    <span>Products</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <div class="collapse" id="productMenu">
                    <div class="submenu">
                        <a href="#" class="nav-link">
                            All Products
                        </a>

                        <a href="#" class="nav-link">
                            Add Product
                        </a>

                        <a href="/../php_12_1_b202_v2/inventory_management/categories/index.php" class="nav-link">
                            Categories
                        </a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-boxes"></i>
                    <span>Stock Management</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-truck"></i>
                    <span>Suppliers</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-people"></i>
                    <span>Customers</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-cart-plus"></i>
                    <span>Purchases</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-cart-check"></i>
                    <span>Sales</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-bar-chart"></i>
                    <span>Reports</span>
                </a>
            </li>

        </ul>

        <!-- System -->
        <div class="menu-title system-title">
            System
        </div>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-person-gear"></i>
                    <span>Users Management</span>
                </a>
            </li>

        </ul>

    </nav>

    <!-- Fixed Bottom Footer -->
    <div class="sidebar-footer">
        <a href="/../php_12_1_b202_v2/inventory_management/auth/logout.php"
           class="nav-link logout-link"
           onclick="return confirm('Are you sure you want to logout?')">

            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>

</aside>


