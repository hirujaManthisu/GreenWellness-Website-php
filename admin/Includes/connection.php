<?php
// Database configuration
$servername = "localhost";  // Usually localhost for local development
$username = "root";  // Your database username
$password = "";  // Your database password
$dbname = "wellness";  // Your database name

// Create connection using MySQLi
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8 (recommended)
$conn->set_charset("utf8");
?>