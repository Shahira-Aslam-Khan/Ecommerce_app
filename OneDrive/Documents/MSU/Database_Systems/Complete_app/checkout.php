<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connection
include 'config/db.php';
include 'includes/navigation.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$session_id = session_id();
$cart_items = [];
$total = 0.00;

// Fetch cart items with product details
$stmt = $conn->prepare("
    SELECT cart_id, products.product_id, products.pname, products.price, cart.quantity
    FROM cart
    JOIN products ON cart.product_id = products.product_id
    WHERE cart.session_id = ?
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

// Redirect if cart is empty
if (empty($cart_items)) {
    header("Location: product_page.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { background: #fff; padding: 30px; max-width: 700px; margin: auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: center; border: 1px solid #ddd; }
        h2 { margin-top: 0; }
        input[type="text"], input[type="number"], select, button {
            padding: 10px; width: 100%; margin-bottom: 15px; border-radius: 4px; border: 1px solid #ccc;
        }
        button { background-color: #28a745; color: white; border: none; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>
<div class="container">
    <h2>Checkout</h2>

    <h3>Order Summary</h3>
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

    <h3>Shipping Details</h3>
    <form method="post" action="payment.php">
        <label for="address">Address:</label>
        <input type="text" name="address" required>

        <label for="city">City:</label>
        <input type="text" name="city" required>

        <label for="zip">Zip Code:</label>
        <input type="number" name="zip" required>

        <label for="payment_method">Payment Method:</label>
        <select name="payment_method" required>
            <option value="">-- Select Payment Method --</option>
            <option value="Credit Card">Credit Card</option>
            <option value="Debit Card">Debit Card</option>
            <option value="PayPal">PayPal</option>
        </select>

        <input type="hidden" name="total_price" value="<?= $total ?>">

        <button type="submit">Complete Payment</button>
    </form>
</div>
</body>
</html>
