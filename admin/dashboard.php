<?php
session_start();

// Block access if session not set
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h2>Admin Dashboard</h2>

<p>
Welcome, <strong><?php echo $_SESSION['admin']; ?></strong>
</p>

<?php
// Display cookie info
if (isset($_COOKIE['admin_user'])) {
    echo "<p>Cookie User: <strong>" . $_COOKIE['admin_user'] . "</strong></p>";
}
?>

<hr>

<h3>Resort Management Options</h3>
<ul>
    <li>View Contact Messages</li>
    <li>Manage Testimonials</li>
    <li>Update Resort Details</li>
</ul>

<br>
<a href="logout.php">Logout</a>

</body>
</html>

