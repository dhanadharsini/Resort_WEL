<?php
session_start();

// Remove all session variables
session_unset();

// Destroy the session
session_destroy();

// Delete cookie
if (isset($_COOKIE['admin_user'])) {
    setcookie("admin_user", "", time() - 3600, "/");
}

// Redirect to login page
header("Location: login.php");
exit();
?>

