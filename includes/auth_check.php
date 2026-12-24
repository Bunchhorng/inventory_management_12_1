
<?php
session_start();

// Check whether the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /php_12_1_b202_v2/inventory_management/auth/login.php");
    exit();
}
?>
