<?php
include __DIR__ . '/includes/auth_check.php';
include __DIR__ . '/includes/sidebar.php';

// Static statistics
$statistics = [
    ['Total Products', '1,248', 'box-seam', 'blue', '+12%', 'Products in inventory'],
    ['Total Stock Value', '$48,560', 'wallet2', 'green', '+8.4%', 'Current inventory value'],
    ['Total Sales', '$12,840', 'cart-check', 'purple', '+15.2%', 'Sales this month'],
    ['Low Stock Items', '18', 'exclamation-triangle', 'orange', 'Attention', 'Products need restocking']
];

// Static transactions
$transactions = [
    ['INV-001', 'John Smith', 'Dec 23, 2026', 250, 'Completed'],
    ['INV-002', 'Sok Dara', 'Dec 22, 2026', 480, 'Pending'],
    ['INV-003', 'Chan Vanna', 'Dec 22, 2026', 125, 'Completed'],
    ['INV-004', 'Kim Sopheak', 'Dec 21, 2026', 320, 'Completed'],
    ['INV-005', 'David Lee', 'Dec 20, 2026', 180, 'Cancelled']
];

// Static low stock products
$products = [
    ['Wireless Mouse', 'SKU-1001', 3, 'mouse'],
    ['USB Keyboard', 'SKU-1002', 5, 'keyboard'],
    ['USB-C Cable', 'SKU-1003', 2, 'usb-plug'],
    ['Laptop Stand', 'SKU-1004', 4, 'laptop'],
    ['Headphones', 'SKU-1005', 1, 'headphones']
];
?>

<style>
    /* ==========================
       DASHBOARD LAYOUT
    ========================== */

    .main-content {
        margin-left: 250px;
        min-height: 100vh;
        padding: 24px;
        background: #f1f5f9;
        color: #0f172a;
        font-family: Arial, sans-serif;
        box-sizing: border-box;
    }

    /* ==========================
       DASHBOARD HEADER
    ========================== */

    .dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 24px;
    }

    .dashboard-header h1 {
        font-size: 27px;
        font-weight: 700;
        margin: 0 0 6px;
        letter-spacing: -0.5px;
    }

    .dashboard-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .notification-btn {
        position: relative;
        width: 42px;
        height: 42px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
        color: #475569;
        font-size: 18px;
        cursor: pointer;
    }

    .notification-dot {
        position: absolute;
        top: 8px;
        right: 9px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ef4444;
        border: 1px solid white;
    }

    .admin-profile {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .admin-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #dbeafe;
        color: #2563eb;
        display: grid;
        place-items: center;
        font-size: 14px;
        font-weight: 700;
    }

    .admin-profile h6 {
        font-size: 13px;
        font-weight: 600;
        margin: 0;
    }

    .admin-profile small {
        color: #64748b;
        font-size: 11px;
    }

    /* ==========================
       STATISTICS CARDS
    ========================== */

    .stat-card {
        height: 100%;
        padding: 18px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 2px 5px rgba(15, 23, 42, 0.025);
        transition: 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 16px;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .icon-blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .icon-green {
        background: #ecfdf5;
        color: #16a34a;
    }

    .icon-purple {
        background: #f5f3ff;
        color: #7c3aed;
    }

    .icon-orange {
        background: #fff7ed;
        color: #ea580c;
    }

    .trend-positive,
    .trend-warning {
        padding: 5px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .trend-positive {
        background: #ecfdf5;
        color: #16a34a;
    }

    .trend-warning {
        background: #fff7ed;
        color: #ea580c;
    }

    .stat-card p {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
        margin-bottom: 7px;
    }

    .stat-card h2 {
        font-size: 28px;
        font-weight: 700;
        letter-spacing: -0.8px;
        margin: 0 0 7px;
    }

    .stat-card small {
        font-size: 11px;
        color: #94a3b8;
    }

    /* ==========================
       DASHBOARD PANELS
    ========================== */

    .dashboard-card {
        height: 100%;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 5px rgba(15, 23, 42, 0.025);
    }

    .card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 20px;
    }

    .card-heading h5 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .card-heading p {
        font-size: 12px;
        color: #94a3b8;
        margin: 0;
    }

    .period-label {
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        padding: 7px 10px;
        font-size: 11px;
        color: #64748b;
        white-space: nowrap;
    }

    /* ==========================
       CHARTS
    ========================== */

    .chart-container {
        position: relative;
        width: 100%;
        height: 270px;
    }

    .stock-chart-container {
        position: relative;
        height: 180px;
        max-width: 220px;
        margin: 0 auto 15px;
    }

    .chart-center {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        pointer-events: none;
    }

    .chart-center h3 {
        font-size: 26px;
        font-weight: 700;
        margin: 0;
    }

    .chart-center small {
        color: #94a3b8;
        font-size: 11px;
    }

    .stock-legend {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #64748b;
        font-size: 12px;
    }

    .legend-item span {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .legend-item strong {
        color: #0f172a;
        font-weight: 600;
    }

    .legend-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 50%;
    }

    /* ==========================
       TRANSACTION TABLE
    ========================== */

    .view-link {
        color: #2563eb;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .dashboard-table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .dashboard-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        padding: 13px 10px;
        border-bottom: 1px solid #e2e8f0;
    }

    .dashboard-table tbody td {
        padding: 16px 10px;
        font-size: 12px;
        color: #475569;
        border-color: #f1f5f9;
    }

    .dashboard-table tbody tr:hover td {
        background: #f8fafc;
    }

    .dashboard-table .invoice-id {
        color: #2563eb;
        font-weight: 600;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
    }

    .status-completed {
        background: #dcfce7;
        color: #15803d;
    }

    .status-pending {
        background: #fef3c7;
        color: #b45309;
    }

    .status-cancelled {
        background: #fee2e2;
        color: #dc2626;
    }

    /* ==========================
       LOW STOCK PRODUCTS
    ========================== */

    .alert-count {
        background: #fff7ed;
        color: #ea580c;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
    }

    .stock-product {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .product-icon {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #64748b;
        display: grid;
        place-items: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .product-info {
        flex: 1;
        min-width: 0;
    }

    .product-info h6 {
        font-size: 12px;
        font-weight: 600;
        margin: 0 0 4px;
    }

    .product-info small {
        font-size: 10px;
        color: #94a3b8;
    }

    .product-quantity {
        text-align: right;
        white-space: nowrap;
    }

    .product-quantity strong {
        display: block;
        font-size: 12px;
        color: #ea580c;
    }

    .product-quantity small {
        font-size: 10px;
        color: #94a3b8;
    }

    .restock-link {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 16px;
        padding: 11px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
    }

    .restock-link:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }

    /* ==========================
       FOOTER
    ========================== */

    .dashboard-footer {
        padding-top: 24px;
        text-align: center;
        font-size: 11px;
        color: #94a3b8;
    }

    /* ==========================
       RESPONSIVE DESIGN
    ========================== */

    @media (max-width: 1200px) {
        .main-content {
            padding: 20px;
        }
    }

    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            padding: 15px;
        }

        .dashboard-header h1 {
            font-size: 23px;
        }

        .dashboard-header p {
            font-size: 11px;
        }

        .profile-info {
            display: none;
        }

        .header-actions {
            gap: 8px;
        }

        .dashboard-card {
            padding: 15px;
        }

        .chart-container {
            height: 230px;
        }

        .stat-card h2 {
            font-size: 25px;
        }
    }
</style>

<!-- Main Dashboard Content -->
<main class="main-content">

    <!-- Dashboard Header -->
    <div class="dashboard-header">

        <div>
            <h1>Dashboard</h1>
            <p>Welcome back! Here's your inventory overview.</p>
        </div>

        <div class="header-actions">

            <button type="button"
                    class="notification-btn"
                    aria-label="Notifications">
                <i class="bi bi-bell"></i>
                <span class="notification-dot"></span>
            </button>

            <div class="admin-profile">

                <div class="admin-avatar">
                    AD
                </div>

                <div class="profile-info">
                    <h6>Administrator</h6>
                    <small>Admin</small>
                </div>

            </div>

        </div>

    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">

        <?php foreach ($statistics as $stat): ?>

            <div class="col-12 col-sm-6 col-xl-3">

                <div class="stat-card">

                    <div class="stat-top">

                        <div class="stat-icon icon-<?= $stat[3] ?>">
                            <i class="bi bi-<?= $stat[2] ?>"></i>
                        </div>

                        <?php if ($stat[3] === 'orange'): ?>

                            <span class="trend-warning">
                                <?= $stat[4] ?>
                            </span>

                        <?php else: ?>

                            <span class="trend-positive">
                                <i class="bi bi-arrow-up-right"></i>
                                <?= $stat[4] ?>
                            </span>

                        <?php endif; ?>

                    </div>

                    <p><?= $stat[0] ?></p>
                    <h2><?= $stat[1] ?></h2>
                    <small><?= $stat[5] ?></small>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <!-- Charts Section -->
    <div class="row g-3 mb-4">

        <!-- Sales and Purchases Chart -->
        <div class="col-12 col-xl-8">

            <div class="dashboard-card">

                <div class="card-heading">

                    <div>
                        <h5>Sales &amp; Purchases</h5>
                        <p>Monthly business performance</p>
                    </div>

                    <span class="period-label">
                        Last 6 months
                    </span>

                </div>

                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>

            </div>

        </div>

        <!-- Stock Status Chart -->
        <div class="col-12 col-xl-4">

            <div class="dashboard-card">

                <div class="card-heading">

                    <div>
                        <h5>Stock Status</h5>
                        <p>Inventory distribution</p>
                    </div>

                    <i class="bi bi-pie-chart text-secondary"></i>

                </div>

                <div class="stock-chart-container">

                    <canvas id="stockChart"></canvas>

                    <div class="chart-center">
                        <h3>1,248</h3>
                        <small>Products</small>
                    </div>

                </div>

                <div class="stock-legend">

                    <div class="legend-item">
                        <span>
                            <i class="legend-dot bg-success"></i>
                            In Stock
                        </span>
                        <strong>1,220</strong>
                    </div>

                    <div class="legend-item">
                        <span>
                            <i class="legend-dot bg-warning"></i>
                            Low Stock
                        </span>
                        <strong>18</strong>
                    </div>

                    <div class="legend-item">
                        <span>
                            <i class="legend-dot bg-danger"></i>
                            Out of Stock
                        </span>
                        <strong>10</strong>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Tables Section -->
    <div class="row g-3">

        <!-- Recent Transactions -->
        <div class="col-12 col-xl-8">

            <div class="dashboard-card">

                <div class="card-heading">

                    <div>
                        <h5>Recent Transactions</h5>
                        <p>Latest sales activities</p>
                    </div>

                    <a href="#" class="view-link">
                        View All
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

                <div class="table-responsive">

                    <table class="table dashboard-table align-middle">

                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($transactions as $item): ?>

                                <tr>

                                    <td class="invoice-id">
                                        <?= $item[0] ?>
                                    </td>

                                    <td><?= $item[1] ?></td>

                                    <td><?= $item[2] ?></td>

                                    <td class="fw-semibold">
                                        $<?= number_format($item[3], 2) ?>
                                    </td>

                                    <td>
                                        <span class="status-badge status-<?= strtolower($item[4]) ?>">
                                            <?= $item[4] ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <!-- Low Stock Alerts -->
        <div class="col-12 col-xl-4">

            <div class="dashboard-card">

                <div class="card-heading">

                    <div>
                        <h5>Low Stock Alerts</h5>
                        <p>Products requiring attention</p>
                    </div>

                    <span class="alert-count">18</span>

                </div>

                <?php foreach ($products as $product): ?>

                    <div class="stock-product">

                        <div class="product-icon">
                            <i class="bi bi-<?= $product[3] ?>"></i>
                        </div>

                        <div class="product-info">
                            <h6><?= $product[0] ?></h6>
                            <small><?= $product[1] ?></small>
                        </div>

                        <div class="product-quantity">
                            <strong><?= $product[2] ?> left</strong>
                            <small>Low stock</small>
                        </div>

                    </div>

                <?php endforeach; ?>

                <a href="#" class="restock-link">
                    View All Low Stock Products
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>

    <!-- Footer -->
    <footer class="dashboard-footer">
        &copy; <?= date('Y') ?> Inventory Management System.
        All rights reserved.
    </footer>

</main>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Check whether Chart.js is available
        if (typeof Chart === 'undefined') {
            console.error('Chart.js could not be loaded.');
            return;
        }

        Chart.defaults.font.family = 'Arial, sans-serif';
        Chart.defaults.color = '#64748b';

        // Sales and Purchases Chart
        new Chart(document.getElementById('salesChart'), {

            type: 'bar',

            data: {

                labels: [
                    'Jul',
                    'Aug',
                    'Sep',
                    'Oct',
                    'Nov',
                    'Dec'
                ],

                datasets: [
                    {
                        label: 'Sales',
                        data: [
                            4500,
                            6800,
                            5600,
                            8900,
                            10200,
                            12840
                        ],
                        backgroundColor: '#2563eb',
                        borderRadius: 5,
                        maxBarThickness: 28
                    },
                    {
                        label: 'Purchases',
                        data: [
                            3200,
                            4200,
                            3800,
                            5800,
                            6500,
                            8200
                        ],
                        backgroundColor: '#bfdbfe',
                        borderRadius: 5,
                        maxBarThickness: 28
                    }
                ]
            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    mode: 'index',
                    intersect: false
                },

                plugins: {

                    legend: {
                        position: 'top',
                        align: 'end',

                        labels: {
                            usePointStyle: true,
                            boxWidth: 8,
                            padding: 18
                        }
                    },

                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return context.dataset.label
                                    + ': $'
                                    + context.parsed.y.toLocaleString();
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
                        }
                    },

                    y: {
                        beginAtZero: true,

                        border: {
                            display: false
                        },

                        grid: {
                            color: '#e2e8f0'
                        },

                        ticks: {
                            callback: function (value) {
                                return '$' + (value / 1000) + 'k';
                            }
                        }
                    }

                }

            }

        });

        // Stock Status Doughnut Chart
        new Chart(document.getElementById('stockChart'), {

            type: 'doughnut',

            data: {

                labels: [
                    'In Stock',
                    'Low Stock',
                    'Out of Stock'
                ],

                datasets: [{
                    data: [1220, 18, 10],

                    backgroundColor: [
                        '#22c55e',
                        '#f59e0b',
                        '#ef4444'
                    ],

                    borderWidth: 0,
                    hoverOffset: 4
                }]

            },

            options: {

                responsive: true,
                maintainAspectRatio: false,
                cutout: '78%',

                plugins: {
                    legend: {
                        display: false
                    }
                }

            }

        });

    });
</script>