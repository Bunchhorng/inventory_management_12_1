<?php
include __DIR__ . '/../includes/header.php';

include __DIR__ . '/../config/database.php';

$conn = connect_db();

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validation
    if (empty($username) || empty($email) || empty($password) ) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Invalid email address.";

    } elseif (strlen($password) < 8) {

        $error = "Password must contain at least 8 characters.";

    } else {

        try {

            // Check existing username or email
            $sql = "SELECT id FROM users
                    WHERE username = ? OR email = ?";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            $stmt->store_result();

            $exists = $stmt->num_rows > 0;

            $stmt->close();

            if ($exists) {

                $error = "Username or email already exists.";

            } else {

                // Secure password hashing
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert new user
                $sql = "INSERT INTO users
                        (username, email, password,
                         created_at, updated_at)
                        VALUES (?, ?, ?, NOW(), NOW())";

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "sss",
                    $username,
                    $email,
                    $hashedPassword,
                );

                $stmt->execute();

                $success = "Registration successful! Please wait for administrator approval.";
                header("Location: login.php");
                $stmt->close();

            }

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() === 1062) {

                $error = "Username or email already exists.";

            } else {

                error_log($e->getMessage());

                $error = "Registration failed. Please try again.";

            }

        }

    }

}
?>

<div class="container py-4">
    <div class="row justify-content-center align-items-center min-vh-100">

        <div class="col-12 col-lg-11 col-xl-10">

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                <div class="row g-0">

                    <!-- Left Side: System Information -->
                    <div class="col-lg-5 bg-dark text-white d-flex flex-column p-4 p-lg-5">

                        <!-- System Logo -->
                        <div class="d-flex align-items-center gap-3 mb-4">

                            <div class="bg-primary rounded-3 p-3">
                                <i class="bi bi-boxes fs-3"></i>
                            </div>

                            <div>
                                <h3 class="fw-bold mb-0">IMS</h3>
                                <small class="text-white-50">
                                    Inventory Management
                                </small>
                            </div>

                        </div>

                        <!-- System Introduction -->
                        <div class="my-auto py-4">

                            <span class="badge bg-primary bg-opacity-25 text-primary-emphasis border border-primary-subtle rounded-pill px-3 py-2 mb-3"
                                data-bs-theme="dark">
                                INVENTORY MANAGEMENT
                            </span>

                            <h1 class="display-6 fw-bold mb-3">
                                Manage inventory with confidence.
                            </h1>

                            <p class="text-white-50 mb-4">
                                A smarter way to manage your products,
                                stock and business operations in one place.
                            </p>

                            <!-- Product Management -->
                            <div class="d-flex align-items-center gap-3 mb-3">

                                <div class="bg-secondary bg-opacity-25 rounded-3 p-3">
                                    <i class="bi bi-box-seam text-primary fs-5"></i>
                                </div>

                                <div>
                                    <h6 class="mb-1">Product Management</h6>
                                    <small class="text-white-50">
                                        Organize and manage products
                                    </small>
                                </div>

                            </div>

                            <!-- Stock Monitoring -->
                            <div class="d-flex align-items-center gap-3 mb-3">

                                <div class="bg-secondary bg-opacity-25 rounded-3 p-3">
                                    <i class="bi bi-clipboard-data text-primary fs-5"></i>
                                </div>

                                <div>
                                    <h6 class="mb-1">Stock Monitoring</h6>
                                    <small class="text-white-50">
                                        Track inventory levels
                                    </small>
                                </div>

                            </div>

                            <!-- Supplier Management -->
                            <div class="d-flex align-items-center gap-3 mb-3">

                                <div class="bg-secondary bg-opacity-25 rounded-3 p-3">
                                    <i class="bi bi-truck text-primary fs-5"></i>
                                </div>

                                <div>
                                    <h6 class="mb-1">Supplier Management</h6>
                                    <small class="text-white-50">
                                        Manage supplier information
                                    </small>
                                </div>

                            </div>

                            <!-- Reports -->
                            <div class="d-flex align-items-center gap-3">

                                <div class="bg-secondary bg-opacity-25 rounded-3 p-3">
                                    <i class="bi bi-bar-chart-line text-primary fs-5"></i>
                                </div>

                                <div>
                                    <h6 class="mb-1">Reports & Analytics</h6>
                                    <small class="text-white-50">
                                        Monitor business performance
                                    </small>
                                </div>

                            </div>

                        </div>

                        <!-- Footer -->
                        <div class="border-top border-secondary pt-3 mt-4">
                            <small class="text-white-50">
                                &copy; 2026 IMS. All rights reserved.
                            </small>
                        </div>

                    </div>

                    <!-- Right Side: Registration Form -->
                    <div class="col-lg-7 bg-white p-4 p-md-5">

                        <!-- Form Header -->
                        <div class="mb-4">

                            <div class="text-success small fw-semibold mb-3">
                                <i class="bi bi-shield-check me-1"></i>
                                SECURE REGISTRATION
                            </div>

                            <h2 class="fw-bold text-dark mb-2">
                                Create your account
                            </h2>

                            <p class="text-secondary mb-0">
                                Register to get started with your
                                inventory workspace.
                            </p>

                        </div>

                        <!-- Register Form -->
                        <form method="post">
                            <!-- Username -->
                            <div class="mb-3">

                                <label for="username"
                                    class="form-label fw-medium">
                                    Username
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text bg-light text-secondary">
                                        <i class="bi bi-person"></i>
                                    </span>

                                    <input type="text"
                                        class="form-control py-2"
                                        id="username"
                                        name="username"
                                        placeholder="Enter username"
                                        autocomplete="username"
                                        required>

                                </div>

                            </div>
                            <!-- Email Address -->
                            <div class="mb-3">

                                <label for="email"
                                    class="form-label fw-medium">
                                    Email Address
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text bg-light text-secondary">
                                        <i class="bi bi-envelope"></i>
                                    </span>

                                    <input type="email"
                                        class="form-control py-2"
                                        id="email"
                                        name="email"
                                        placeholder="name@company.com"
                                        autocomplete="email"
                                        required>

                                </div>

                            </div>



                            <!-- Password -->
                            <div class="mb-3">

                                <label for="password"
                                    class="form-label fw-medium">
                                    Password
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text bg-light text-secondary">
                                        <i class="bi bi-lock"></i>
                                    </span>

                                    <input type="password"
                                        class="form-control py-2"
                                        id="password"
                                        name="password"
                                        placeholder="Minimum 8 characters"
                                        autocomplete="new-password"
                                        minlength="8"
                                        required>

                                </div>

                                <div class="form-text">
                                    Use at least 8 characters.
                                </div>

                            </div>

                          

                            <!-- Register Button -->
                            <button type="submit"
                                class="btn btn-primary w-100 py-3 fw-semibold rounded-3">

                                Create Account
                                <i class="bi bi-arrow-right ms-2"></i>

                            </button>

                        </form>

                        <!-- Divider -->
                        <hr class="my-4 text-secondary">

                        <!-- Login Link -->
                        <div class="text-center">

                            <span class="text-secondary">
                                Already have an account?
                            </span>

                            <a href="login.html"
                                class="fw-semibold text-decoration-none ms-1">
                                Sign in
                                <i class="bi bi-arrow-up-right small"></i>
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

