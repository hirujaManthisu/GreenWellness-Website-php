<?php
session_start();
include './connection.php';

//  Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must be logged in to submit an inquiry.'); window.location.href='login.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $service = $_POST['sID'];
    $message = trim($_POST['message']);
    $user_id = $_SESSION['user_id']; // Already validated

    // ✅ Validate required fields
    if (empty($full_name) || empty($email) || empty($service) || empty($message)) {
        echo "<script>alert('Please fill in all required fields.'); window.history.back();</script>";
        exit();
    }

    // ✅ Insert into Inquiry table
    $stmt = $conn->prepare("INSERT INTO Inquiry (UserID, full_name, email, phone_nb, service, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $user_id, $full_name, $email, $phone, $service, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Your inquiry has been submitted successfully!'); window.location.href='contact.php';</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again later.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='contact.php';</script>";
}
?>

