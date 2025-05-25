<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'config/db.php';
include 'includes/navigation.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$session_id = session_id();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: checkout.php");
    exit();
}

// Sanitize POST data
$payment_method = $_POST['payment_method'] ?? '';
$address = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? '');
$zip = trim($_POST['zip'] ?? '');

// Server-side validation
if (empty($payment_method) || empty($address) || empty($city) || empty($zip)) {
    die("<script>alert('Please fill in all required fields.'); window.history.back();</script>");
}
if (!preg_match('/^\d{5}$/', $zip)) {
    die("<script>alert('Please enter a valid 5-digit ZIP code.'); window.history.back();</script>");
}

// Fetch cart items
$cart_items = [];
$total = 0;

$stmt = $conn->prepare("
    SELECT c.product_id, c.quantity, p.price, p.pname
    FROM cart c
    JOIN products p ON c.product_id = p.product_id
    WHERE c.session_id = ?
");
$stmt->bind_param("s", $session_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}
$stmt->close();

if (empty($cart_items)) {
    header("Location: product_page.php");
    exit();
}

// Generate invoice number
$invoice_number = 'INV' . strtoupper(uniqid());
$order_status = 'processing';

// EST time in valid MySQL datetime format
date_default_timezone_set('America/New_York');
$created_at = date('Y-m-d H:i:s'); // For database
$display_time = date('F j, Y h:i:s A'); // For invoice

// Insert into orders
$stmt = $conn->prepare("
    INSERT INTO orders (invoice_number, user_id, total_price, payment_method, address, city, zip, created_at, order_status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");
if (!$stmt) {
    die("Prepare failed (orders): " . $conn->error);
}
$stmt->bind_param("sidssssss", $invoice_number, $user_id, $total, $payment_method, $address, $city, $zip, $created_at, $order_status);
$success = $stmt->execute();
if (!$success) {
    die("Execute failed (orders): " . $stmt->error);
}
$order_id = $stmt->insert_id;
$stmt->close();

// Insert into order_items
$stmt = $conn->prepare("
    INSERT INTO order_items (order_id, product_id, quantity, price)
    VALUES (?, ?, ?, ?)
");
if (!$stmt) {
    die("Prepare failed (order_items): " . $conn->error);
}
foreach ($cart_items as $item) {
    $stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
    $success = $stmt->execute();
    if (!$success) {
        die("Insert failed (order_items): " . $stmt->error);
    }
}
$stmt->close();

// Update stock levels
$stmt = $conn->prepare("
    UPDATE products
    SET stock_level = stock_level - ?
    WHERE product_id = ?
");
if (!$stmt) {
    die("Prepare failed (stock update): " . $conn->error);
}
foreach ($cart_items as $item) {
    $stmt->bind_param("ii", $item['quantity'], $item['product_id']);
    $stmt->execute();
}
$stmt->close();

// Clear cart
$stmt = $conn->prepare("DELETE FROM cart WHERE session_id = ?");
$stmt->bind_param("s", $session_id);
$stmt->execute();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Invoice</title>
    <style>
        body { font-family: Arial; background-color: #f4f4f4; padding: 20px; }
        .container { background: #fff; padding: 30px; border-radius: 8px; max-width: 800px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        h2, h3 { margin-top: 0; }
        .actions { margin-top: 30px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .actions a, .actions button { text-decoration: none; padding: 10px 20px; background-color: #28a745; color: #fff; border-radius: 5px; border: none; cursor: pointer; }
        .actions a:hover, .actions button:hover { background-color: #218838; }
    </style>
</head>
<body>
<div class="container">
    <h2>Invoice</h2>
    <p><strong>Order Number:</strong> <?= htmlspecialchars($order_id) ?></p>
    <p><strong>Invoice Number:</strong> <?= htmlspecialchars($invoice_number) ?></p>
    <p><strong>Date:</strong> <?= htmlspecialchars($display_time) ?> (EST)</p>

    <h3>Order Details</h3>
    <table>
        <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr>
        <?php foreach ($cart_items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['pname']) ?></td>
                <td>$<?= number_format($item['price'], 2) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>$<?= number_format($item['subtotal'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><strong>Total: $<?= number_format($total, 2) ?></strong></p>

    <div class="actions">
        <a href="product_page.php">Shop More</a>
        <button onclick="window.print()">Print Invoice</button>
        <a href="logout.php">Logout</a>
    </div>
</div>
</body>
</html>
