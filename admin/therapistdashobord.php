<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Therapist Dashboard - GreenLife</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Admin.css">


</head>
<body>
    <div class="dashboard">
        <button class="logout-btn" onclick="logout()">Logout</button>
        
        <div class="dashboard-header">
            <h1 class="dashboard-title">Therapist Dashboard</h1>
            <p class="dashboard-subtitle">Manage your appointments and client sessions</p>
        </div>
        
        <div class="content-container">
            
            <h2 class="section-title">All Therapist Appointments</h2>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Client Name</th>
                        <th>Service</th>
                        <th>Therapist</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    
                <?php
session_start();
require_once './Includes/connection.php';

// Make sure therapist is logged in and their ID is stored in session
if (!isset($_SESSION['therapist_id'])) {
    echo "<tr><td colspan='6' style='text-align: center;'>Therapist not logged in</td></tr>";
    exit;
}

$therapistId = $_SESSION['therapist_id'];

// Fetch confirmed appointments for this therapist
$sql = "SELECT 
            a.date,
            a.time,
            a.full_name,
            s.name AS service_name,
            t.name AS therapist_name,
            a.status
        FROM Appointment a
        JOIN Service s ON a.sID = s.sID
        JOIN Therapist t ON a.therapist_id = t.therapist_id
        WHERE a.status = 1 AND a.therapist_id = ?
        ORDER BY a.date DESC, a.time ASC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $therapistId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td data-label='Date'>" . htmlspecialchars($row['date']) . "</td>";
        echo "<td data-label='Time'>" . date('g:i A', strtotime($row['time'])) . "</td>";
        echo "<td data-label='Client Name'>" . htmlspecialchars($row['full_name']) . "</td>";
        echo "<td data-label='Service'>" . htmlspecialchars($row['service_name']) . "</td>";
        echo "<td data-label='Therapist'>" . htmlspecialchars($row['therapist_name']) . "</td>";
        echo "<td data-label='Status'><span class='status-badge status-confirmed'>Confirmed</span></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6' style='text-align: center;'>No confirmed appointments</td></tr>";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>

                    
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Logout functionality
        function logout() {
            // Redirect to login page or handle logout
            window.location.href = './admin.php';
        }

        // Add some interactivity for mobile responsiveness
        document.addEventListener('DOMContentLoaded', function() {
            // Handle table responsiveness
            const table = document.querySelector('.data-table');
            const rows = table.querySelectorAll('tbody tr');
            
            // Add click handlers for mobile view
            rows.forEach(row => {
                row.addEventListener('click', function() {
                    // Add any click functionality here
                    console.log('Row clicked:', this);
                });
            });
        });
    </script>
</body>
</html>