<?php
// Direct database connection
$host = 'localhost';            // Database host (XAMPP uses localhost)
$dbname = "dandus3_ecommerce_db"; // <-- Change this
$username = 'dandus3';
$password = 'Bharath@123';// Name of your database

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check if the connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $product_id = $_POST['product_id'];
    $new_stock_level = $_POST['new_stock_level'];
    $action = $_POST['action'];

    // Validate inputs
    if (empty($product_id) || empty($new_stock_level) || empty($action)) {
        echo "All fields are required!";
        exit;
    }

    // Action logic
    if ($action == 'add') {
        // Add the new stock to the current stock level
        $query = "UPDATE products
                  SET stock_level = stock_level + $new_stock_level 
                  WHERE product_id = $product_id";
    } elseif ($action == 'modify') {
        // Modify the stock level to the new value
        $query = "UPDATE products
                  SET stock_level = $new_stock_level 
                  WHERE product_id = $product_id";
    }

    // Execute the query
    if ($conn->query($query) === TRUE) {
        echo "Stock updated successfully!";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>
