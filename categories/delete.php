<?php
include __DIR__ . '/../includes/auth_check.php';
include __DIR__ . '/../config/database.php';

$conn = connect_db();

// Check whether ID exists
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];

// Delete category
$sql = "DELETE FROM categories WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: index.php");
    exit();

} else {

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: index.php?error=delete_failed");
    exit();
}
?>