<?php
session_start();
require_once './connection.php';

function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_phone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return strlen($phone) >= 10;
}

function validate_password($password) {
    return strlen($password) >= 8 &&
           preg_match('/[A-Z]/', $password) &&
           preg_match('/[a-z]/', $password) &&
           preg_match('/[0-9]/', $password);
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = sanitize_input($_POST['first_name']);
    $last_name = sanitize_input($_POST['last_name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $date_of_birth = sanitize_input($_POST['date_of_birth']);
    $address = sanitize_input($_POST['address']);

    // Validation
    if (empty($first_name)) $errors[] = "First name is required.";
    if (empty($last_name)) $errors[] = "Last name is required.";
    if (empty($email) || !validate_email($email)) $errors[] = "Valid email is required.";
    if (empty($phone) || !validate_phone($phone)) $errors[] = "Valid phone number is required.";
    if (empty($password) || !validate_password($password)) {
        $errors[] = "Password must be at least 8 characters, with uppercase, lowercase, and number.";
    }
    if ($password !== $confirm_password) $errors[] = "Passwords do not match.";
    if (empty($date_of_birth)) {
        $errors[] = "Date of birth is required.";
    } else {
        $dob_date = new DateTime($date_of_birth);
        $today = new DateTime();
        if ($today->diff($dob_date)->y < 13) {
            $errors[] = "You must be at least 13 years old to register.";
        }
    }

    // Check for existing email
    if (empty($errors)) {
        $check_sql = "SELECT uID FROM User WHERE email = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows > 0) $errors[] = "Email already exists.";
        $stmt->close();
    }

    // Insert if no errors
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO User (first_name, last_name, email, phone_number, password, dob, address)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("sssssss", $first_name, $last_name, $email, $phone, $hashed_password, $date_of_birth, $address);
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                header("Location: ../login.php?success=registration");
                exit();
            } else {
                $errors[] = "Failed to register. Try again.";
            }
            $stmt->close();
        } else {
            $errors[] = "Database error. Try again later.";
        }
    }

    // Store errors in session and redirect
    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        header("Location: ../register.php");
        exit();
    }
}

$conn->close();
?>
