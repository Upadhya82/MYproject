<?php
// db.php
$host = "localhost";
$user = "root";
$pass = ""; // Default XAMPP password is empty
$db_name = "event_db";

$conn = new mysqli($host, $user, $pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session on every page that includes this one
session_start();
?>
