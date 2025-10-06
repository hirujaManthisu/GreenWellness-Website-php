<?php
require_once './connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['therapist_id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    

    if ($id === 0 || empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Invalid input.']);
        exit;
    }

    $sql = "UPDATE Therapist SET name = ?, email = ?, phone = ? WHERE therapist_id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $phone, $id);
        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                echo json_encode(['success' => true, 'message' => 'Therapist updated successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'No changes were made.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Execution failed: ' . mysqli_stmt_error($stmt)]);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(['success' => false, 'message' => 'SQL prepare failed: ' . mysqli_error($conn)]);
    }

    mysqli_close($conn);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
