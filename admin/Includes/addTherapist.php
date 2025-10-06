<?php
session_start();
require_once './connection.php';

// Enable error reporting (for debugging)
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $speciality = $_POST['speciality'] ?? ''; // This is actually the sID from the form

    if (!empty($name) && !empty($email) && !empty($password) && !empty($phone) && !empty($speciality)) {
        // 1. Verify that the sID exists in the services table and get the service name
        $stmt = $conn->prepare("SELECT name FROM Service WHERE sID = ?");
        $stmt->bind_param("i", $speciality); // speciality is actually the sID
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $serviceName = $row['name']; // Get the actual service name
            $sID = $speciality; // The sID we received from the form

            // 2. Insert into therapist table
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Fixed: Include all 6 required columns and correct parameter count
            $insert = $conn->prepare("INSERT INTO therapist (name, speciality, email, phone, password, sID) VALUES (?, ?, ?, ?, ?, ?)");
            $insert->bind_param("sssssi", $name, $serviceName, $email, $phone, $hashedPassword, $sID);

            if ($insert->execute()) {
                echo "<script>alert('Therapist added successfully.'); window.history.back();</script>";
            } else {
                echo "Error: " . $insert->error;
            }

            $insert->close();
        } else {
            echo "Selected specialization not found in services table.";
        }

        $stmt->close();
    } else {
        echo "Please fill all fields.";
    }
} else {
    echo "Invalid request.";
}
?>