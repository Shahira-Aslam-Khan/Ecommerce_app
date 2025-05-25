<?php
// Direct database connection

// Database credentials for local XAMPP setup
$host = 'localhost';            // Database host (XAMPP uses localhost)
$dbname = "dandus3_ecommerce_db"; // <-- Change this
$username = 'dandus3';
$password = 'Bharath@123';      // Name of your database

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check if the connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $searchterm = $_POST['searchterm'];
    $searchtype = $_POST['searchtype'];

    // Sanitize input
    $searchterm = $conn->real_escape_string($searchterm);

    // Adjust column name mapping for search
    if ($searchtype == 'name') {
        $searchtype = 'pname'; // Correcting name to pname
    }

    // Prepare and execute the SQL query
    $query = "SELECT p.product_id, p.pname, p.product_description, p.price, c.category AS category_name, p.stock_level
              FROM products p
              LEFT JOIN categories c ON p.category_id = c.category_id
              WHERE p.$searchtype LIKE '%$searchterm%'";

    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='5' cellspacing='0'>
                <thead>
                  <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Stock Level</th>
                  </tr>
                </thead>
                <tbody>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row['product_id'] . "</td>
                    <td>" . $row['pname'] . "</td>
                    <td>" . $row['product_description'] . "</td>
                    <td>$" . $row['price'] . "</td>
                    <td>" . $row['category_name'] . "</td>
                    <td>" . ($row['stock_level'] ?? 'N/A') . "</td>
                  </tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "No products found!";
    }

    $conn->close();
}
?>
