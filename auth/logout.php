
<?php
session_start();

// Delete all Session 
session_unset();

// destroy Session
session_destroy();

// redirect to Login Page
header("Location: login.php");
exit();
?>
