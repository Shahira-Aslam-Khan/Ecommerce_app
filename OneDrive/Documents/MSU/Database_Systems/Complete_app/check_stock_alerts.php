<?php
$host = 'localhost';            
$username = 'dandus3';
$password = 'Bharath@123';               
$dbname = 'dandus3_ecommerce_db';      

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$low_stock_threshold = 10;

$query = "SELECT p.product_id, p.pname, p.stock_level, c.category AS category_name
          FROM products p
          LEFT JOIN categories c ON p.category_id = c.category_id
          WHERE p.stock_level < ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $low_stock_threshold);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<h1>Low Stock Alerts</h1>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Stock Level</th>
                </tr>
            </thead>
            <tbody>";

    while ($row = $result->fetch_assoc()) {
        $product_id = $row['product_id'];
        $pname = $row['pname'];
        $category_name = $row['category_name'];
        $stock_level = $row['stock_level'];
        $today = date('Y-m-d');
        $alert_message = "Low stock alert for product '$pname' in category '$category_name' with stock level $stock_level";

        // Check if alert already exists for today
        $check_sql = "SELECT 1 FROM stock_alerts WHERE product_id = ? AND alert_date = ? LIMIT 1";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("is", $product_id, $today);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows == 0) {
            // Insert alert entry using prepared statement
            $insert_sql = "INSERT INTO stock_alerts (product_id, alert_message, alert_date) VALUES (?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("iss", $product_id, $alert_message, $today);
            
            if (!$insert_stmt->execute()) {
                echo "<p style='color:red;'>Insert failed for product ID $product_id: " . $insert_stmt->error . "</p>";
            }

            $insert_stmt->close();
        }

        $check_stmt->close();

        // Display the alert
        echo "<tr>
                <td>$product_id</td>
                <td>$pname</td>
                <td>$category_name</td>
                <td>$stock_level</td>
              </tr>";
    }

    echo "</tbody></table>";
} else {
    echo "<h2>No low stock products found!</h2>";
}

$stmt->close();
$conn->close();
?>
