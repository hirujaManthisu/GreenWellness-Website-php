<?php
session_start();
require_once './connection.php';

// Static admin credentials
$valid_admin = ['username' => 'admin', 'password' => 'admin123'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($role === 'admin') {
        // Static admin login
        if ($username === $valid_admin['username'] && $password === $valid_admin['password']) {
            $_SESSION['admin_user'] = $username;
            header("Location: ../dashboardadmin.php");
            exit();
        } else {
            echo "Invalid admin credentials.";
            exit();
        }

    } elseif ($role === 'therapist') {
        // Therapist login from database
        $stmt = $conn->prepare("SELECT * FROM Therapist WHERE name = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($therapist = $result->fetch_assoc()) {
            if (password_verify($password, $therapist['password'])) {
                $_SESSION['name'] = $username;
                $_SESSION['therapist_id'] = $therapist['therapist_id'];
                header("Location: ../therapistdashobord.php");
                exit();
            } else {
                echo "Incorrect password.";
                exit();
            }
        } else {
            echo "Therapist not found.";
            exit();
        }
        

    } else {
        echo "Please select a role.";
        exit();
    }

} else {
    header("Location: ../adminLogin.php");
    exit();
}
?>
