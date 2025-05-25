<?php
$host = "localhost";
$user = "aslamks1_Shahira2001";
$pass = "Eagleraj@72";
$dbname = "aslamks1_Aloe_DB";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>