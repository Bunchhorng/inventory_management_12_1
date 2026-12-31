<?php

// Authentication
include __DIR__ . '/../includes/auth_check.php';

// Database
include __DIR__ . '/../config/database.php';

$conn = connect_db();

// Get products
$sql = "SELECT 
            products.*,
            categories.name AS category_name
        FROM products
        LEFT JOIN categories 
            ON products.cat_id = categories.id
        ORDER BY products.id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

// Sidebar
include __DIR__ . '/../includes/sidebar.php';

?>

<style>

/* Main Content */
.main-content {
    margin-left: 250px;
    min-height: 100vh;
    padding: 25px;
    background: #f1f5f9;
    color: #0f172a;
    font-family: Arial, sans-serif;
    box-sizing: border-box;
}

/* Page Header */
.product-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 25px;
}

.product-header h1 {
    font-size: 28px;
    font-weight: 700;
    margin: 0 0 6px;
}

.product-header p {
    font-size: 14px;
    color: #64748b;
    margin: 0;
}

/* Add Product Button */
.btn-add-product {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 18px;
    background: #2563eb;
    border: 1px solid #2563eb;
    border-radius: 8px;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: 0.2s;
}

.btn-add-product:hover {
    background: #1d4ed8;
    color: #ffffff;
}

/* Product Grid */
.product-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

/* Product Card */
.product-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    transition: 0.2s;
}

.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07);
}

/* Product Image */
.product-image {
    width: 100%;
    height: 200px;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    border-bottom: 1px solid #e2e8f0;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 15px;
}

.product-image > i {
    font-size: 65px;
    color: #94a3b8;
}

/* Product ID */
.product-id {
    position: absolute;
    top: 12px;
    left: 12px;
    z-index: 2;
    background: #ffffff;
    color: #475569;
    padding: 5px 10px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
}

/* Product Information */
.product-info {
    padding: 18px;
}

.product-name {
    font-size: 17px;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 10px;
    min-height: 40px;
}

.product-category {
    display: inline-block;
    background: #eff6ff;
    color: #2563eb;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 12px;
}

/* Product Price */
.product-price {
    font-size: 22px;
    font-weight: 700;
    color: #2563eb;
    margin-bottom: 18px;
}

/* Product Details */
.product-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    padding: 15px 0;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
}

.product-detail-label {
    font-size: 12px;
    color: #94a3b8;
    margin-bottom: 7px;
}

.product-detail-value {
    font-size: 14px;
    font-weight: 600;
    color: #334155;
}

/* Status */
.product-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.status-active {
    background: #dcfce7;
    color: #15803d;
}

.status-inactive {
    background: #fee2e2;
    color: #dc2626;
}

/* Product Actions */
.product-actions {
    display: flex;
    gap: 10px;
    margin-top: 18px;
}

.product-action-btn {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s;
}

.product-edit {
    background: #eff6ff;
    color: #2563eb;
    border: 1px solid #dbeafe;
}

.product-edit:hover {
    background: #2563eb;
    color: #ffffff;
}

.product-delete {
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fee2e2;
}

.product-delete:hover {
    background: #dc2626;
    color: #ffffff;
}

/* Empty State */
.empty-products {
    grid-column: 1 / -1;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 60px 20px;
    text-align: center;
}

.empty-products i {
    font-size: 55px;
    color: #cbd5e1;
}

.empty-products h5 {
    font-size: 18px;
    font-weight: 700;
    margin: 15px 0 8px;
}

.empty-products p {
    font-size: 14px;
    color: #94a3b8;
    margin: 0;
}

/* Responsive */
@media (max-width: 1100px) {
    .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {

    .main-content {
        margin-left: 0;
        padding: 15px;
    }

    .product-header {
        flex-wrap: wrap;
    }

    .product-header h1 {
        font-size: 23px;
    }

    .product-grid {
        grid-template-columns: 1fr;
    }

}

</style>

<main class="main-content">

    <!-- Page Header -->
    <div class="product-header">

        <div>
            <h1>Products</h1>
            <p>Manage and organize your inventory products.</p>
        </div>

        <a href="create.php" class="btn-add-product">
            <i class="bi bi-plus-lg"></i>
            Add Product
        </a>

    </div>

    <!-- Product Cards -->
    <div class="product-grid">

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($product = mysqli_fetch_assoc($result)): ?>

                <?php
                    $imagePath = __DIR__ . '/../uploads/products/' . $product['image'];

                    $imageUrl = '../uploads/products/' . rawurlencode($product['image']);
                ?>

                <div class="product-card">

                    <!-- Product Image -->
                    <div class="product-image">

                        <span class="product-id">
                            #<?= (int) $product['id'] ?>
                        </span>

                        <?php if (
                            !empty($product['image']) &&
                            is_file($imagePath)
                        ): ?>

                            <img
                                src="<?= htmlspecialchars($imageUrl) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                            >

                        <?php else: ?>

                            <i class="bi bi-box-seam"></i>

                        <?php endif; ?>

                    </div>

                    <!-- Product Information -->
                    <div class="product-info">

                        <h5 class="product-name">
                            <?= htmlspecialchars($product['name']) ?>
                        </h5>

                        <span class="product-category">
                            <i class="bi bi-tag"></i>
                            <?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?>
                        </span>

                        <div class="product-price">
                            $<?= number_format((float) $product['price'], 2) ?>
                        </div>

                        <!-- Product Details -->
                        <div class="product-details">

                            <!-- Quantity -->
                            <div>

                                <div class="product-detail-label">
                                    Stock Quantity
                                </div>

                                <div class="product-detail-value">
                                    <?= (int) $product['quantity'] ?> Units
                                </div>

                            </div>

                            <!-- Status -->
                            <div>

                                <div class="product-detail-label">
                                    Status
                                </div>

                                <?php if ($product['status'] === 'active'): ?>

                                    <span class="product-status status-active">
                                        Active
                                    </span>

                                <?php else: ?>

                                    <span class="product-status status-inactive">
                                        Inactive
                                    </span>

                                <?php endif; ?>

                            </div>

                        </div>

                        <!-- Actions -->
                        <div class="product-actions">

                            <a
                                href="update.php?id=<?= (int) $product['id'] ?>"
                                class="product-action-btn product-edit"
                            >
                                <i class="bi bi-pencil-square"></i>
                                Edit
                            </a>

                            <a
                                href="delete.php?id=<?= (int) $product['id'] ?>"
                                class="product-action-btn product-delete"
                                onclick="return confirm('Are you sure you want to delete this product?');"
                            >
                                <i class="bi bi-trash3"></i>
                                Delete
                            </a>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <!-- Empty State -->
            <div class="empty-products">

                <i class="bi bi-box-seam"></i>

                <h5>No Products Found</h5>

                <p>Start adding products to your inventory.</p>

            </div>

        <?php endif; ?>

    </div>

</main>

<?php
mysqli_free_result($result);
mysqli_close($conn);
?>

