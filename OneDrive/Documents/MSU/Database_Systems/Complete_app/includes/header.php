<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Browse Products</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        a { margin-right: 10px; }
    </style>
</head>
<body>
<?php if (isset($_SESSION['role'])): ?>
    <div>
        Logged in as <?= $_SESSION['role'] ?> |
        <a href="login.php">Logout</a>
    </div>
<?php endif; ?>
<hr>
