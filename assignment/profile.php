<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);

require_once './Includes/connection.php';

if (!isset($_SESSION['user_id'])) {
    // Not logged in, redirect to login
    header("Location: login.php");
    exit();
}

$uID = $_SESSION['user_id'];

// Fetch user info
$userQuery = "SELECT first_name, last_name, email FROM User WHERE uID = ?";
$userStmt = mysqli_prepare($conn, $userQuery);
mysqli_stmt_bind_param($userStmt, "i", $uID);
mysqli_stmt_execute($userStmt);
$userResult = mysqli_stmt_get_result($userStmt);
$user = mysqli_fetch_assoc($userResult);

// Fetch appointments related to user
$appQuery = "SELECT 
                a.date,
                a.time,
                s.name AS service_name,
                t.name AS therapist_name,
                a.status
            FROM Appointment a
            LEFT JOIN Service s ON a.sID = s.sID
            LEFT JOIN Therapist t ON a.therapist_id = t.therapist_id
            WHERE a.uID = ?
            ORDER BY a.date DESC, a.time ASC";

$appStmt = mysqli_prepare($conn, $appQuery);
mysqli_stmt_bind_param($appStmt, "i", $uID);
mysqli_stmt_execute($appStmt);
$appResult = mysqli_stmt_get_result($appStmt);
$appointments = mysqli_fetch_all($appResult, MYSQLI_ASSOC);

// Status formatting helper
function getStatusText($status) {
    return $status == 1 ? "Confirmed" : "Pending";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Profile - GreenLife</title>
    <link rel="stylesheet" href="Styles.css">
    <style>
        .profile-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background: #f9f9f9;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
            font-family: 'Lato', sans-serif;
        }
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .profile-section {
            margin-bottom: 30px;
        }
        .profile-section h3 {
            color: #21502c;
            margin-bottom: 15px;
        }
        .info-row {
            margin-bottom: 10px;
        }
        .info-label {
            font-weight: bold;
            margin-right: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 10px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #e6f0ea;
            color: #21502c;
        }
        .status-confirmed {
            color: green;
            font-weight: bold;
        }
        .status-pending {
            color: orange;
            font-weight: bold;
        }
    </style>
</head>
<body>
   <!-- navbar section -->
   <section class = "NavBar-container">
        <div class = "Logo">
            <img class ="LogoTop" src="./images/Logo.png" alt="Logo">
        </div>
        <div class = "NavBar">
            <ul>
                <li> <a href="index.php" class = "active">Home</a></li>
                <li>
    <?php if ($isLoggedIn): ?>
        <a href="book.php">Book an Appointment</a>
    <?php else: ?>
        <a href="login.php" onclick="alert('Please login to book an appointment.')">Book an Appointment</a>
    <?php endif; ?>
</li>

                <li> <a href="about.php">About Us</a></li>
                <li> <a href="contact.php">Contact Us</a></li>
                </li>
    <?php if ($isLoggedIn): ?>
        <li><a href="profile.php">Profile</a></li>
    <?php endif; ?>
            </ul>
        </div>
        <div class="TopNavButton">
    <?php if ($isLoggedIn): ?>
        <form method="post" action="./Includes/logout.php">
            <button class="Login" type="submit">Logout</button>
        </form>
    <?php else: ?>
        <button onclick="document.location='login.php'" class="Login" type="button">Join</button>
    <?php endif; ?>
</div>
    </section>
<div class="profile-container">


    <div class="profile-header">
        <h1>Your Profile</h1>
    </div>

    <div class="profile-section">
        <h3>Personal Information</h3>
        <div class="info-row"><span class="info-label">First Name:</span> <?= htmlspecialchars($user['first_name']) ?></div>
        <div class="info-row"><span class="info-label">Last Name:</span> <?= htmlspecialchars($user['last_name']) ?></div>
        <div class="info-row"><span class="info-label">Email:</span> <?= htmlspecialchars($user['email']) ?></div>
    </div>

    <div class="profile-section">
        <h3>Your Appointments</h3>
        <?php if (count($appointments) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Service</th>
                    <th>Therapist</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $app): ?>
                <tr>
                    <td><?= htmlspecialchars($app['date']) ?></td>
                    <td><?= htmlspecialchars(date('g:i A', strtotime($app['time']))) ?></td>
                    <td><?= htmlspecialchars($app['service_name']) ?></td>
                    <td><?= htmlspecialchars($app['therapist_name']) ?></td>
                    <td class="<?= $app['status'] == 1 ? 'status-confirmed' : 'status-pending' ?>">
                        <?= getStatusText($app['status']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No appointments found.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
