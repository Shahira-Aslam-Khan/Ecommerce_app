<?php
session_start();

// Ensure only employees can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.html");
    exit;
}

// Database connection
$host = 'localhost';
$dbname = "dandus3_ecommerce_db"; // <-- Change this
$username = 'dandus3';
$password = 'Bharath@123';
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check the action
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action == 'add') {
        // Add new product
        $pname = $conn->real_escape_string($_POST['product_name']);
        $product_description = $conn->real_escape_string($_POST['product_description']);
        $price = floatval($_POST['price']);
        $category_id = intval($_POST['category_id']);
        $image_url = $conn->real_escape_string($_POST['image_url']);
        $stock_level = intval($_POST['stock_level']);

        if (empty($pname) || empty($product_description) || empty($price) || empty($stock_level)) {
            echo "All fields are required!";
            exit;
        }

        $query = "INSERT INTO products (pname, product_description, price, category_id, image_url)
                  VALUES ('$pname', '$product_description', '$price', '$category_id', '$image_url')";

        if ($conn->query($query) === TRUE) {
            $product_id = $conn->insert_id;
            $stock_query = "INSERT INTO inventory_management (product_id, stock_level)
                            VALUES ('$product_id', '$stock_level')";

            if ($conn->query($stock_query) === TRUE) {
                echo "<script>alert('✅ Product added successfully!'); window.location.href='employee_dashboard.php';</script>";
            } else {
                echo "Error updating stock: " . $conn->error;
            }
        } else {
            echo "Error: " . $conn->error;
        }

    } elseif ($action == 'remove') {
        $product_id = intval($_POST['product_id']);

        // Check if product has ever been ordered
        $check_order = $conn->query("SELECT COUNT(*) AS count FROM order_items WHERE product_id = $product_id");
        $order_data = $check_order->fetch_assoc();

        if ($order_data['count'] > 0) {
            // Product ordered before, so just set stock level to 0
            $conn->query("UPDATE inventory_management SET stock_level = 0 WHERE product_id = $product_id");

            echo "<script>alert('⚡ Product was ordered by customers before. Stock level set to 0!'); window.location.href='employee_dashboard.php';</script>";
        } else {
            // Product never ordered ➔ Safe to delete
            $conn->query("DELETE FROM stock_alerts WHERE product_id = $product_id");
            $conn->query("DELETE FROM inventory_management WHERE product_id = $product_id");
            $conn->query("DELETE FROM products WHERE product_id = $product_id");

            echo "<script>alert('✅ Product deleted successfully!'); window.location.href='employee_dashboard.php';</script>";
        }

    } else {
        echo "❌ Invalid action.";
    }
}

$conn->close();
?>
