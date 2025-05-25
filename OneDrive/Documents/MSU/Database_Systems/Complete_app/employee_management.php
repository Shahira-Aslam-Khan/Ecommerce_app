<?php
session_start();

// Database connection
$servername = "localhost";
$username = "dandus3";
$password = "Bharath@123";
$database = "dandus3_ecommerce_db";

// Create connection
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

if (isset($_POST['submit'])) {
    // Add Employee logic
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $position = $_POST['position'];
    
    // Set role based on position
    $role = ($position === 'business_manager') ? 'business manager' : 'employee';
    
    // Insert into users table
    $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$first_name, $last_name, $email, $password, $role]);
    
    // Get the last inserted user_id
    $user_id = $pdo->lastInsertId();
    
    // Create name by combining first and last name
    $name = $first_name . ' ' . $last_name;
    
    // Set salary based on position
    $salary = ($position === 'business_manager') ? 60000 : 50000;
    
    // Get current timestamp for joined_at
    $joined_at = date('Y-m-d H:i:s');
    
    // Insert into employee_management table
    $stmt = $pdo->prepare("INSERT INTO employee_management (user_id, name, position, salary, joined_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $name, $position, $salary, $joined_at]);
    
    echo "Employee added successfully!";
}

if (isset($_POST['remove'])) {
    // Remove Employee logic
    $user_id = $_POST['user_id'];
    
    // Delete from employee_management table
    $stmt = $pdo->prepare("DELETE FROM employee_management WHERE user_id = ?");
    $stmt->execute([$user_id]);
    
    echo "Employee removed successfully!";
}
?>
