<?php
include __DIR__ . '/../includes/auth_check.php';
include __DIR__ . '/../config/database.php';

$conn = connect_db();
// GET category ID
$id = $_GET['id'] ?? null;

if (!$id) {
    die("Category ID is required!");
}

// GET old category data
$sql = "SELECT * FROM categories WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, 'i', $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$category = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$category) {
    die("Category not found!");
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $categoryName = trim($_POST['name'] ?? "");

    $sql = "UPDATE categories SET name = ? WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, 'si', $categoryName, $id);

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

    /* Breadcrumb */
    .category-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 13px;
        color: #64748b;
        margin-bottom: 20px;
    }

    .category-breadcrumb a {
        color: #64748b;
        text-decoration: none;
    }

    .category-breadcrumb a:hover {
        color: #2563eb;
    }

    .category-breadcrumb .current {
        color: #2563eb;
        font-weight: 500;
    }

    /* Page header */
    .category-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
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

    /* Back button */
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
        white-space: nowrap;
        transition: 0.2s;
    }

    .btn-back:hover {
        background: #f8fafc;
        color: #2563eb;
        border-color: #2563eb;
    }

    /* Form card */
    .category-form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }

    /* Form header */
    .category-form-header {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .category-form-icon {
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

    .category-form-header h5 {
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .category-form-header p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    /* Form body */
    .category-form-body {
        padding: 25px;
    }

    .category-form-group {
        width: 100%;
        max-width: none;
        margin-bottom: 10px;
    }

    .category-form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #334155;
    }

    .required {
        color: #dc2626;
    }

    .category-input {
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

    .category-input::placeholder {
        color: #94a3b8;
    }

    .category-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .category-help {
        display: block;
        font-size: 12px;
        color: #94a3b8;
        margin-top: 9px;
    }

    /* Form footer */
    .category-form-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px 25px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    /* Cancel button */
    .btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 20px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        color: #475569;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
        color: #334155;
    }

    /* Save button */
    .btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        background: #2563eb;
        border: 1px solid #2563eb;
        border-radius: 8px;
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-save:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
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

        .category-form-header,
        .category-form-body,
        .category-form-footer {
            padding: 16px;
        }

        .category-form-footer {
            flex-wrap: wrap;
        }
    }
</style>

<main class="main-content">

    <!-- Breadcrumb -->
    <div class="category-breadcrumb">

        <a href="../dashboard.php">
            <i class="bi bi-house-door"></i>
        </a>

        <i class="bi bi-chevron-right"></i>

        <span>Products</span>

        <i class="bi bi-chevron-right"></i>

        <a href="index.php">Categories</a>

        <i class="bi bi-chevron-right"></i>

        <span class="current">Create Category</span>

    </div>

    <!-- Page Header -->
    <div class="category-header">

        <div>
            <h1>Update Category</h1>
            <p>Update category to organize your products.</p>
        </div>

        <a href="index.php" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Back to List
        </a>

    </div>

    <!-- Create Category Form -->
    <div class="category-form-card">

        <!-- Form Header -->
        <div class="category-form-header">

            <div class="category-form-icon">
                <i class="bi bi-folder-plus"></i>
            </div>

            <div>
                <h5>Category Information</h5>
                <p>Enter the details of your new category.</p>
            </div>

        </div>

        <form method="POST">

            <!-- Form Body -->
            <div class="category-form-body">

                <div class="category-form-group">

                    <label for="name">
                        Category Name
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="category-input"
                        placeholder="Enter category name"
                        maxlength="100"
                        required
                        autofocus
                        value="<?= $category['name']; ?>"
                    >

                    <small class="category-help">
                        Example: Electronics, Accessories, Furniture.
                    </small>

                </div>

            </div>

            <!-- Form Footer -->
            <div class="category-form-footer">

                <a href="index.php" class="btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="btn-save">
                    <i class="bi bi-check-lg"></i>
                    Save Category
                </button>

            </div>

        </form>

    </div>

</main>