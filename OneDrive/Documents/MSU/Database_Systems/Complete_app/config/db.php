<?php
$host = "localhost";
$user = "dandus3";
$pass = "Bharath@123";
$dbname = "dandus3_ecommerce_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>