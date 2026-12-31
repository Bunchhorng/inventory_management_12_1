
<?php
include __DIR__ . '/../includes/auth_check.php';
include __DIR__ . '/../config/database.php';

$conn = connect_db();

// Get product ID
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

// Get existing product
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Product not found
if (!$product) {
    mysqli_close($conn);
    header("Location: index.php");
    exit();
}

// Get categories
$categories = mysqli_query(
    $conn,
    "SELECT id, name FROM categories ORDER BY name ASC"
);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $cat_id = (int)($_POST['cat_id'] ?? 0);
    $name = trim($_POST['name'] ?? "");
    $price = (float)($_POST['price'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $status = $_POST['status'] ?? "active";

    // Keep old image
    $image = $product['image'];

    // Handle new image upload
    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] === UPLOAD_ERR_OK
    ) {

        $uploadDir = __DIR__ . '/../uploads/products/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        $extension = strtolower(
            pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION)
        );

        if (
            in_array($extension, $allowedExtensions) &&
            $_FILES['image']['size'] <= 2 * 1024 * 1024
        ) {

            $newImage = uniqid('product_', true) . '.' . $extension;

            if (
                move_uploaded_file(
                    $_FILES['image']['tmp_name'],
                    $uploadDir . $newImage
                )
            ) {

                // Delete old image
                if (!empty($product['image'])) {

                    $oldImage = $uploadDir . $product['image'];

                    if (is_file($oldImage)) {
                        unlink($oldImage);
                    }
                }

                $image = $newImage;
            }
        }
    }

    // Update product
    $sql = "UPDATE products
            SET cat_id = ?,
                name = ?,
                price = ?,
                quantity = ?,
                status = ?,
                image = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "isdissi",
        $cat_id,
        $name,
        $price,
        $quantity,
        $status,
        $image,
        $id
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: index.php");
    exit();
}

include __DIR__ . '/../includes/sidebar.php';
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

    .product-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 13px;
        color: #64748b;
        margin-bottom: 20px;
    }

    .product-breadcrumb a {
        color: #64748b;
        text-decoration: none;
    }

    .product-breadcrumb a:hover {
        color: #2563eb;
    }

    .product-breadcrumb .current {
        color: #2563eb;
        font-weight: 500;
    }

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

    .btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        color: #475569;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
    }

    .btn-back:hover {
        background: #f8fafc;
        color: #2563eb;
        border-color: #2563eb;
    }

    .product-form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }

    .product-form-header {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .product-form-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 10px;
        font-size: 23px;
        flex-shrink: 0;
    }

    .product-form-header h5 {
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .product-form-header p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .product-form-body {
        padding: 25px;
    }

    .product-form-group {
        margin-bottom: 20px;
    }

    .product-form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #334155;
    }

    .required {
        color: #dc2626;
    }

    .product-input {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        color: #0f172a;
        font-size: 14px;
        outline: none;
        box-sizing: border-box;
        transition: 0.2s;
    }

    .product-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .product-help {
        display: block;
        font-size: 12px;
        color: #94a3b8;
        margin-top: 9px;
    }

    /* Current image */
    .current-image {
        margin-bottom: 12px;
    }

    .current-image img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 4px;
        background: #ffffff;
    }

    .product-form-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px 25px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    .btn-cancel,
    .btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-cancel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #475569;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
    }

    .btn-save {
        background: #2563eb;
        border: 1px solid #2563eb;
        color: #ffffff;
        cursor: pointer;
    }

    .btn-save:hover {
        background: #1d4ed8;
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

        .product-form-header,
        .product-form-body,
        .product-form-footer {
            padding: 16px;
        }

        .product-form-footer {
            flex-wrap: wrap;
        }
    }
</style>

<main class="main-content">

    <!-- Breadcrumb -->
    <div class="product-breadcrumb">

        <a href="../dashboard.php">
            <i class="bi bi-house-door"></i>
        </a>

        <i class="bi bi-chevron-right"></i>

        <span>Inventory</span>

        <i class="bi bi-chevron-right"></i>

        <a href="index.php">Products</a>

        <i class="bi bi-chevron-right"></i>

        <span class="current">Update Product</span>

    </div>

    <!-- Page Header -->
    <div class="product-header">

        <div>
            <h1>Update Product</h1>
            <p>Update your existing product information.</p>
        </div>

        <a href="index.php" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Back to List
        </a>

    </div>

    <!-- Form Card -->
    <div class="product-form-card">

        <div class="product-form-header">

            <div class="product-form-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <h5>Edit Product Information</h5>
                <p>Update the details of your product.</p>
            </div>

        </div>

        <form method="POST" enctype="multipart/form-data">

            <div class="product-form-body">

                <div class="row">

                    <!-- Product Name -->
                    <div class="col-md-6">

                        <div class="product-form-group">

                            <label for="name">
                                Product Name
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="product-input"
                                value="<?= htmlspecialchars($product['name']) ?>"
                                maxlength="100"
                                required
                            >

                        </div>

                    </div>

                    <!-- Category -->
                    <div class="col-md-6">

                        <div class="product-form-group">

                            <label for="cat_id">
                                Category
                                <span class="required">*</span>
                            </label>

                            <select
                                name="cat_id"
                                id="cat_id"
                                class="product-input"
                                required
                            >

                                <option value="">-- Select Category --</option>

                                <?php while ($category = mysqli_fetch_assoc($categories)): ?>

                                    <option
                                        value="<?= $category['id'] ?>"
                                        <?= $product['cat_id'] == $category['id'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($category['name']) ?>
                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>

                    </div>

                    <!-- Price -->
                    <div class="col-md-6">

                        <div class="product-form-group">

                            <label for="price">
                                Price ($)
                                <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                name="price"
                                id="price"
                                class="product-input"
                                value="<?= htmlspecialchars($product['price']) ?>"
                                min="0"
                                step="0.01"
                                required
                            >

                        </div>

                    </div>

                    <!-- Quantity -->
                    <div class="col-md-6">

                        <div class="product-form-group">

                            <label for="quantity">
                                Quantity
                                <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                class="product-input"
                                value="<?= htmlspecialchars($product['quantity']) ?>"
                                min="0"
                                required
                            >

                        </div>

                    </div>

                    <!-- Status -->
                    <div class="col-md-6">

                        <div class="product-form-group">

                            <label for="status">
                                Product Status
                                <span class="required">*</span>
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="product-input"
                                required
                            >

                                <option
                                    value="active"
                                    <?= $product['status'] === 'active' ? 'selected' : '' ?>
                                >
                                    Active
                                </option>

                                <option
                                    value="inactive"
                                    <?= $product['status'] === 'inactive' ? 'selected' : '' ?>
                                >
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- Image -->
                    <div class="col-md-6">

                        <div class="product-form-group">

                            <label for="image">
                                Product Image
                            </label>

                            <!-- Display old image -->
                            <?php if (!empty($product['image'])): ?>

                                <div class="current-image">

                                    <img
                                        src="../uploads/products/<?= htmlspecialchars($product['image']) ?>"
                                        alt="Current Product Image"
                                    >

                                    <small class="product-help">
                                        Current product image
                                    </small>

                                </div>

                            <?php else: ?>

                                <small class="product-help">
                                    No product image uploaded.
                                </small>

                            <?php endif; ?>

                            <input
                                type="file"
                                name="image"
                                id="image"
                                class="product-input"
                                accept=".jpg,.jpeg,.png,.webp"
                            >

                            <small class="product-help">
                                Upload a new image to replace the current image.
                                Max size: 2MB.
                            </small>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Footer -->
            <div class="product-form-footer">

                <a href="index.php" class="btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="btn-save">
                    <i class="bi bi-check-lg"></i>
                    Update Product
                </button>

            </div>

        </form>

    </div>

</main>
</>
