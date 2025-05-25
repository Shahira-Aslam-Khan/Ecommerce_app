<?php
session_start();

// Check if Business Manager
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'business manager') {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Business Manager Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<h2>Welcome Business Manager - <?= htmlspecialchars($_SESSION['username']) ?></h2>

<ul>
    <li><a href="sales_report.php">View Sales Report</a></li>
    <li><a href="product_report.php">View Product Report</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>
</div>
</body>
</html>
