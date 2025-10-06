<?php
session_start();
require_once './connection.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Debug: Print POST data (remove this in production)
        // error_log("POST data: " . print_r($_POST, true));
        
        // Sanitize and collect POST data with validation
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone_number = trim($_POST['phone_number'] ?? '');
        $sID = intval($_POST['sID'] ?? 0);
        $therapist_id = intval($_POST['therapist_id'] ?? 0);
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? '';
        $health_conditions = trim($_POST['health_conditions'] ?? '');
        $notes = trim($_POST['notes'] ?? '');
        
        // Handle uID properly - check if user is logged in
        $uID = 0; // Default for guests
        if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
            $uID = intval($_SESSION['user_id']);
        }
        
        // Validate required fields
        if (empty($full_name) || empty($email) || empty($phone_number) || 
            $sID <= 0 || $therapist_id <= 0 || empty($date) || empty($time)) {
            throw new Exception("Please fill in all required fields.");
        }
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Please enter a valid email address.");
        }
        
        // Validate date format and ensure it's not in the past
        $appointment_date = DateTime::createFromFormat('Y-m-d', $date);
        $today = new DateTime();
        $today->setTime(0, 0, 0); // Reset time to start of day
        
        if (!$appointment_date || $appointment_date < $today) {
            throw new Exception("Please select a valid future date.");
        }
        
        // Check if connection exists
        if (!$conn) {
            throw new Exception("Database connection failed: " . mysqli_connect_error());
        }
        
        // Check if the selected service and therapist exist
        $check_service = "SELECT sID FROM Service WHERE sID = ?";
        $stmt_check = mysqli_prepare($conn, $check_service);
        mysqli_stmt_bind_param($stmt_check, "i", $sID);
        mysqli_stmt_execute($stmt_check);
        $result_service = mysqli_stmt_get_result($stmt_check);
        
        if (mysqli_num_rows($result_service) == 0) {
            throw new Exception("Selected service is not valid.");
        }
        mysqli_stmt_close($stmt_check);
        
        $check_therapist = "SELECT therapist_id FROM Therapist WHERE therapist_id = ?";
        $stmt_check = mysqli_prepare($conn, $check_therapist);
        mysqli_stmt_bind_param($stmt_check, "i", $therapist_id);
        mysqli_stmt_execute($stmt_check);
        $result_therapist = mysqli_stmt_get_result($stmt_check);
        
        if (mysqli_num_rows($result_therapist) == 0) {
            throw new Exception("Selected therapist is not valid.");
        }
        mysqli_stmt_close($stmt_check);
        
        // Check for appointment conflicts
        $conflict_check = "SELECT aID FROM Appointment WHERE therapist_id = ? AND date = ? AND time = ?";
        $stmt_conflict = mysqli_prepare($conn, $conflict_check);
        mysqli_stmt_bind_param($stmt_conflict, "iss", $therapist_id, $date, $time);
        mysqli_stmt_execute($stmt_conflict);
        $result_conflict = mysqli_stmt_get_result($stmt_conflict);
        
        if (mysqli_num_rows($result_conflict) > 0) {
            throw new Exception("This time slot is already booked. Please select a different time.");
        }
        mysqli_stmt_close($stmt_conflict);
        
        // Set default status as pending (0 = pending, 1 = confirmed)
        $status = 0; // New appointments start as pending
        
        // Insert data into Appointment table
        $sql = "INSERT INTO Appointment (sID, uID, therapist_id, full_name, email, phone_number, date, time, health_conditions, notes, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            throw new Exception("Prepare statement failed: " . mysqli_error($conn));
        }
        
        $bind_result = mysqli_stmt_bind_param(
            $stmt,
            "iiisssssssi",
            $sID,
            $uID,
            $therapist_id,
            $full_name,
            $email,
            $phone_number,
            $date,
            $time,
            $health_conditions,
            $notes,
            $status
        );
        
        if (!$bind_result) {
            throw new Exception("Parameter binding failed: " . mysqli_stmt_error($stmt));
        }
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            
            // Redirect to success page or show success message
            echo "<script>
                alert('Appointment booked successfully! Your appointment is pending confirmation.');
                window.location.href = '../appointment.php?success=1';
            </script>";
            exit();
        } else {
            throw new Exception("Execute failed: " . mysqli_stmt_error($stmt));
        }
        
    } catch (Exception $e) {
        // Log the error
        error_log("Appointment booking error: " . $e->getMessage());
        
        // Show user-friendly error message
        echo "<script>
            alert('Error: " . addslashes($e->getMessage()) . "');
            window.history.back();
        </script>";
        exit();
    }
} else {
    // Redirect if not POST request
    header("Location: ../index.php");
    exit();
}
?>