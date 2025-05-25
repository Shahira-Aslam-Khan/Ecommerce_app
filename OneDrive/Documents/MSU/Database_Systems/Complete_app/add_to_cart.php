<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'config/db.php';
include 'includes/navigation.php';


// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$session_id = session_id();
$user_id = $_SESSION['user_id'];

// Handle empty cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['empty_cart'])) {
    $stmt = $conn->prepare("DELETE FROM cart WHERE session_id = ?");
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
    $stmt->close();

    header("Location: product_page.php");
    exit();
}

// Handle update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    foreach ($_POST['quantities'] as $product_id => $qty) {
        $qty = max(1, (int)$qty);
        $stmt = $conn->prepare("UPDATE cart SET quantity = ?, total_price = (SELECT price FROM products WHERE product_id = ?) * ? WHERE session_id = ? AND product_id = ?");
        $stmt->bind_param("iiisi", $qty, $product_id, $qty, $session_id, $product_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = max(1, (int)$_POST['quantity']);

    // Get price of product
    $stmt = $conn->prepare("SELECT price FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();

    if ($product) {
        $price = $product['price'];
        $total_price = $price * $quantity;

        // Check if product already in cart
        $stmt = $conn->prepare("SELECT cart_id FROM cart WHERE session_id = ? AND product_id = ?");
        $stmt->bind_param("si", $session_id, $product_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->close();
            // Update quantity
            $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + ?, total_price = total_price + ? WHERE session_id = ? AND product_id = ?");
            $stmt->bind_param("idsi", $quantity, $total_price, $session_id, $product_id);
            $stmt->execute();
        } else {
            $stmt->close();
            // Insert new item
            $stmt = $conn->prepare("INSERT INTO cart (session_id, user_id, product_id, quantity, total_price, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
            $stmt->bind_param("siiid", $session_id, $user_id, $product_id, $quantity, $total_price);
            $stmt->execute();
        }
        $stmt->close();
    }
}


?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <style>
        body { font-family: Arial; background-color: #f8f8f8; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 800px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: center; border: 1px solid #ddd; }
        button, input[type="submit"] { padding: 10px 15px; background: #28a745; color: white; border: none; border-radius: 5px; }
        button:hover, input[type="submit"]:hover { background: #218838; cursor: pointer; }
        .actions { margin-top: 20px; display: flex; justify-content: space-between; }
        .danger { background: #dc3545; }
        .danger:hover { background: #c82333; }
    </style>
</head>
<body>
<div class="container">
    <h2>Your Cart</h2>

    <?php
    $stmt = $conn->prepare("
        SELECT p.product_id, p.pname, p.price, c.quantity, c.total_price
        FROM cart c
        JOIN products p ON c.product_id = p.product_id
        WHERE c.session_id = ?
    ");
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $cart_items = [];
    $grand_total = 0;

    while ($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
        $grand_total += $row['total_price'];
    }
    $stmt->close();
    ?>

    <?php if (empty($cart_items)): ?>
        <p>Your cart is empty.</p>
        <a href="product_page.php"><button>Continue Shopping</button></a>
    <?php else: ?>
        <form method="post">
            <table>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['pname']) ?></td>
                        <td>$<?= number_format($item['price'], 2) ?></td>
                        <td>
                            <input type="number" name="quantities[<?= $item['product_id'] ?>]" value="<?= $item['quantity'] ?>" min="1" required>
                        </td>
                        <td>$<?= number_format($item['total_price'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <p><strong>Total: $<?= number_format($grand_total, 2) ?></strong></p>

            <div class="actions">
                <button type="submit" name="update_quantity">Update Order</button>
                <button type="submit" name="empty_cart" class="danger" onclick="return confirm('Are you sure you want to empty the cart?')">Empty Cart</button>
            </div>
        </form>

        <div class="actions" style="margin-top: 30px;">
            <a href="product_page.php"><button>Continue Shopping</button></a>
            <a href="checkout.php"><button>Checkout</button></a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>

<?php include 'includes/footer.php'; ?>
