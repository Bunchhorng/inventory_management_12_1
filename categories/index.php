<?php
include __DIR__ . '/../includes/auth_check.php';
include __DIR__ . '/../includes/sidebar.php';

// Static data
$categories = [
    [
        'id' => 1,
        'name' => 'Electronics',
        'created_at' => '2026-12-12',
        'updated_at' => '2026-12-12'
    ],
    [
        'id' => 2,
        'name' => 'Accessories',
        'created_at' => '2026-12-12',
        'updated_at' => '2026-12-12'
    ],
    [
        'id' => 3,
        'name' => 'Office Supplies',
        'created_at' => '2026-12-12',
        'updated_at' => '2026-12-12'
    ],
    [
        'id' => 4,
        'name' => 'Furniture',
        'created_at' => '2026-12-12',
        'updated_at' => '2026-12-12'
    ],
    [
        'id' => 5,
        'name' => 'Mobile Phones',
        'created_at' => '2026-12-12',
        'updated_at' => '2026-12-12'
    ]
];
?>

<style>
    /* Main content */
    .main-content {
        margin-left: 250px;
        min-height: 100vh;
        padding: 25px;
        background: #f1f5f9;
        color: #0f172a;
        font-family: Arial, sans-serif;
        box-sizing: border-box;
    }

    /* Breadcrumb */
    .category-breadcrumb {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 20px;
    }

    .category-breadcrumb a {
        color: #64748b;
        text-decoration: none;
    }

    .category-breadcrumb span {
        color: #2563eb;
    }

    /* Page header */
    .category-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .category-header h1 {
        font-size: 28px;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .category-header p {
        font-size: 14px;
        color: #64748b;
        margin: 0;
    }

    /* Add button */
    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #2563eb;
        color: white;
        padding: 11px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
        transition: 0.2s;
    }

    .btn-add:hover {
        background: #1d4ed8;
        color: white;
    }

    /* Table card */
    .category-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }

    .category-card-header {
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .category-card-header h5 {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    /* Table */
    .category-table-wrapper {
        overflow-x: auto;
    }

    .category-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .category-table thead {
        background: #f8fafc;
    }

    .category-table th {
        padding: 15px 20px;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .category-table td {
        padding: 14px 20px;
        font-size: 14px;
        color: #475569;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .category-table tbody tr:hover {
        background: #f8fafc;
    }

    /* Category name */
    .category-name {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 600;
        color: #0f172a;
    }

    .category-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 8px;
        font-size: 18px;
    }

    /* Action buttons */
    .category-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .category-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
        transition: 0.2s;
    }

    .category-edit {
        background: #eff6ff;
        color: #2563eb;
    }

    .category-edit:hover {
        background: #2563eb;
        color: white;
    }

    .category-delete {
        background: #fef2f2;
        color: #dc2626;
    }

    .category-delete:hover {
        background: #dc2626;
        color: white;
    }

    /* Table footer */
    .category-card-footer {
        padding: 16px 20px;
        font-size: 13px;
        color: #64748b;
    }

    /* Empty state */
    .category-empty {
        text-align: center;
        padding: 40px !important;
        color: #94a3b8 !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            padding: 15px;
        }

        .category-header {
            flex-wrap: wrap;
        }

        .category-header h1 {
            font-size: 23px;
        }

        .category-table th,
        .category-table td {
            padding: 12px 15px;
        }
    }
</style>

<main class="main-content">

    <!-- Breadcrumb -->
    <div class="category-breadcrumb">
        <a href="../dashboard.php">
            <i class="bi bi-house-door"></i>
        </a>

        <i class="bi bi-chevron-right mx-2"></i>

        Products

        <i class="bi bi-chevron-right mx-2"></i>

        <span>Categories</span>
    </div>

    <!-- Page Header -->
    <div class="category-header">

        <div>
            <h1>Categories</h1>
            <p>Manage your product categories.</p>
        </div>

        <a href="create.php" class="btn-add">
            <i class="bi bi-plus-lg"></i>
            Add Category
        </a>

    </div>

    <!-- Category Table -->
    <div class="category-card">

        <div class="category-card-header">
            <h5>Categories List</h5>
        </div>

        <div class="category-table-wrapper">

            <table class="category-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($categories)): ?>

                        <tr>
                            <td colspan="5" class="category-empty">
                                No categories found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($categories as $category): ?>

                            <tr>

                                <td>
                                    #<?= str_pad(
                                        $category['id'],
                                        3,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>
                                </td>

                                <td>
                                    <div class="category-name">

                                        <div class="category-icon">
                                            <i class="bi bi-folder"></i>
                                        </div>

                                        <?= htmlspecialchars(
                                            $category['name']
                                        ) ?>

                                    </div>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $category['created_at']
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $category['updated_at']
                                    ) ?>
                                </td>

                                <td>
                                    <div class="category-actions">

                                        <a href="edit.php?id=<?= (int) $category['id'] ?>"
                                           class="category-action-btn category-edit"
                                           title="Edit Category"
                                           aria-label="Edit Category">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                        <a href="delete.php?id=<?= (int) $category['id'] ?>"
                                           class="category-action-btn category-delete"
                                           title="Delete Category"
                                           aria-label="Delete Category">

                                            <i class="bi bi-trash3"></i>

                                        </a>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="category-card-footer">
            Total: <?= count($categories) ?> categories
        </div>

    </div>

</main>