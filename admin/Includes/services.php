<?php
session_start();
require_once './connection.php';

//add services

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['sname'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';

    if (!empty($name) && !empty($description) && !empty($price)) {
        $stmt = $conn->prepare("INSERT INTO Service (name, description, price) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $name, $description, $price);

        if ($stmt->execute()) {
            echo "<script>alert('service added succesfully.'); window.history.back();</script>";
        } else {
            echo "Database error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "<script>alert('Please fill in all fields.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert(Invalid request method.);</script>";
}
?>
