
<?php
session_start();
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$conn = connect_db();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {

        $error = "Please enter your email and password.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $sql = "SELECT id, username, email, password, status, role
                FROM users
                WHERE email = ?
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        if ($user && password_verify($password, $user["password"])) {

            if ($user["status"] === "active") {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["role"] = $user["role"];

                header("Location: /../php_12_1_b202_v2/inventory_management/dashboard.php");
                exit;

            } else {
                $error = "Your account is inactive.";
            }

        } else {
            $error = "Invalid email or password.";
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
                                Access your inventory workspace and manage
                                your business operations in one place.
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

                    <!-- Right Side: Login Form -->
                    <div class="col-lg-7 bg-white p-4 p-md-5 d-flex flex-column justify-content-center">

                        <!-- Form Header -->
                        <div class="mb-4">

                            <div class="text-success small fw-semibold mb-3">
                                <i class="bi bi-shield-check me-1"></i>
                                SECURE LOGIN
                            </div>

                            <h2 class="fw-bold text-dark mb-2">
                                Welcome back!
                            </h2>

                            <p class="text-secondary mb-0">
                                Sign in to access your inventory workspace.
                            </p>

                        </div>

                        <!-- Login Form -->
                        <form method="post">

                            <!-- Username or Email -->
                            <div class="mb-3">

                                <label for="login"
                                    class="form-label fw-medium">
                                    Username or Email
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text bg-light text-secondary">
                                        <i class="bi bi-person"></i>
                                    </span>

                                    <input type="text"
                                        class="form-control py-2"
                                        name="email"
                                        placeholder="Enter username or email"
                                        autocomplete="username"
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
                                        name="password"
                                        placeholder="Enter your password"
                                        autocomplete="current-password"
                                        required>

                                    <!-- Show / Hide Password -->
                                    <button type="button"
                                        class="btn btn-outline-secondary"
                                        id="togglePassword"
                                        aria-label="Show password"
                                        aria-pressed="false">

                                        <i class="bi bi-eye" id="passwordIcon"></i>

                                    </button>

                                </div>

                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

                                <div class="form-check">

                                    <input type="checkbox"
                                        class="form-check-input"
                                        id="remember"
                                        name="remember"
                                        value="1">

                                    <label class="form-check-label text-secondary"
                                        for="remember">
                                        Remember me
                                    </label>

                                </div>

                                <a href="forgot-password.html"
                                    class="text-decoration-none fw-medium small">
                                    Forgot password?
                                </a>

                            </div>

                            <!-- Login Button -->
                            <button type="submit"
                                class="btn btn-primary w-100 py-3 fw-semibold rounded-3">

                                Sign In
                                <i class="bi bi-arrow-right ms-2"></i>

                            </button>

                        </form>

                        <!-- Divider -->
                        <hr class="my-4 text-secondary">

                        <!-- Register Link -->
                        <div class="text-center">

                            <span class="text-secondary">
                                Don't have an account?
                            </span>

                            <a href="register.html"
                                class="fw-semibold text-decoration-none ms-1">
                                Create an account
                                <i class="bi bi-arrow-up-right small"></i>
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>


