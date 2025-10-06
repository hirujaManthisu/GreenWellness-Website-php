<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard - GreenLife</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Admin.css">
</head>
<body>
    <div class="dashboard">

        <button class="logout-btn" onclick="logout()">Logout</button>

        <div class="dashboard-header">
            <h1 class="dashboard-title">Admin Dashboard</h1>
            <p class="dashboard-subtitle">Manage appointments, therapists and monitor user activity</p>
        </div>

        <div class="content-container">

            </div>

            <div class="admin-tabs">
                <button class="tab-btn active" onclick="showTab('appointments')">All Appointments</button>
                <button class="tab-btn" onclick="showTab('therapists')">Manage Therapists</button>
                <button class="tab-btn" onclick="showTab('users')">User Registrations</button>
                <button class="tab-btn" onclick="showTab('services')">add services</button>
                
            </div>

            <!-- Appointments Tab -->
            <div id="appointments" class="tab-content active">
                <h2 class="section-title">All Appointments</h2>
                <table class="data-table">
                <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Client Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Service</th>
                            <th>Therapist</th>
                            <th>Status</th>
                            <th>Health Conditions</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        // Enable error reporting for debugging
                        error_reporting(E_ALL);
                        ini_set('display_errors', 1);
                        
                        try {
                            // Connect to DB
                            if (file_exists('./Includes/connection.php')) {
                                include './Includes/connection.php';
                            } else {
                                throw new Exception("Connection file not found");
                            }

                            // Check if connection exists
                            if (!isset($conn) || !$conn) {
                                throw new Exception("Database connection failed");
                            }

                            // Query to get appointments
                            $query = "SELECT 
                                        aID,
                                        date,
                                        time,
                                        full_name,
                                        email,
                                        phone_number,
                                        health_conditions,
                                        notes,
                                        status,
                                        sID,
                                        therapist_id
                                    FROM Appointment 
                                    ORDER BY date DESC, time DESC";

                            $result = mysqli_query($conn, $query);

                            if (!$result) {
                                throw new Exception("Query failed: " . mysqli_error($conn));
                            }

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    // Get service name separately
                                    $service_name = 'N/A';
                                    if ($row['sID']) {
                                        $service_query = "SELECT name FROM Service WHERE sID = " . intval($row['sID']);
                                        $service_result = mysqli_query($conn, $service_query);
                                        if ($service_result && mysqli_num_rows($service_result) > 0) {
                                            $service_row = mysqli_fetch_assoc($service_result);
                                            $service_name = $service_row['name'];
                                        }
                                    }
                                    
                                    // Get therapist name separately
                                    $therapist_name = 'Unassigned';
                                    if ($row['therapist_id']) {
                                        $therapist_query = "SELECT name FROM Therapist WHERE therapist_id = " . intval($row['therapist_id']);
                                        $therapist_result = mysqli_query($conn, $therapist_query);
                                        if ($therapist_result && mysqli_num_rows($therapist_result) > 0) {
                                            $therapist_row = mysqli_fetch_assoc($therapist_result);
                                            $therapist_name = $therapist_row['name'];
                                        }
                                    }
                                    
                                    // Format date and time
                                    $formatted_date = $row['date'] ? date('Y-m-d', strtotime($row['date'])) : 'N/A';
                                    $formatted_time = $row['time'] ? date('h:i A', strtotime($row['time'])) : 'N/A';
                                    
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($formatted_date) . "</td>";
                                    echo "<td>" . htmlspecialchars($formatted_time) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['full_name'] ?? 'N/A') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['email'] ?? 'N/A') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['phone_number'] ?? 'N/A') . "</td>";
                                    echo "<td>" . htmlspecialchars($service_name) . "</td>";
                                    echo "<td>" . htmlspecialchars($therapist_name) . "</td>";
                                    
                                    // Status button - 0 = pending, 1 = confirmed
                                    echo "<td>";
                                    if ($row['status'] == 0) {
                                        echo "<button onclick='confirmAppointment(" . $row['aID'] . ")'>Pending</button>";
                                    } else {
                                        echo "<span>Confirmed</span>";
                                    }
                                    echo "</td>";
                                    
                                    echo "<td>" . htmlspecialchars($row['health_conditions'] ?? 'None') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['notes'] ?? 'None') . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='10' style='text-align: center; padding: 20px;'>No appointments found</td></tr>";
                            }

                            mysqli_close($conn);
                            
                        } catch (Exception $e) {
                            echo "<tr><td colspan='10' style='text-align: center; padding: 20px; color: red;'>Error: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Therapists Tab -->
            <div id="therapists" class="tab-content">
                <h2 class="section-title">Manage Therapists</h2>

                <div class="add-therapist-form">
                    <h3 style="color: 
#21502c; margin-bottom: 20px;">Add New Therapist</h3>
                    <form id="addTherapistForm" method="POST" action="./Includes/addTherapist.php">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="therapistName">Full Name</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="therapistEmail">Email</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="therapistPassword">Password</label>
                                <input type="password" id="password" name="password" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="therapistPhone">Phone</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                            <div class="form-group">
                                <label for="therapistSpecialization">Specialization</label>
                                <select id="speciality" name="speciality" required>
        <option value="">Select Specialization</option>

        <?php
                                    // Connect to DB for services
                                    try {
                                        if (file_exists('./Includes/connection.php')) {
                                            include './Includes/connection.php';
                                        }
                                        
                                        if (isset($conn) && $conn) {
                                            $query = "SELECT sID, name FROM Service";
                                            $result = mysqli_query($conn, $query);
                                            
                                            if ($result) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo '<option value="' . htmlspecialchars($row['sID']) . '">' . htmlspecialchars($row['name']) . '</option>';
                                                }
                                            }
                                        }
                                    } catch (Exception $e) {
                                        // Handle error silently for dropdown
                                    }
                                    ?>

    </select>
                            </div>
                        </div>
                        <button type="submit" class="add-btn">Add Therapist</button>
                    </form>
                </div>

                <h3 style="color: 
#21502c; margin-bottom: 20px;">Current Therapists</h3>
                <div class="therapist-grid">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Specialization</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            // Connect to DB
                            if (file_exists('./Includes/connection.php')) {
                                include './Includes/connection.php';
                            } else {
                                throw new Exception("Connection file not found");
                            }

                            if (!isset($conn) || !$conn) {
                                throw new Exception("Database connection failed");
                            }

                            // Query to get therapists with service names
                            $query = "SELECT 
                                        t.therapist_id,
                                        t.name,
                                        t.email,
                                        t.phone,
                                        t.speciality,
                                        t.sID,
                                        s.name as speciality
                                    FROM Therapist t
                                    LEFT JOIN Service s ON t.sID = s.sID
                                    ORDER BY t.therapist_id";

                            $result = mysqli_query($conn, $query);

                            if (!$result) {
                                throw new Exception("Query failed: " . mysqli_error($conn));
                            }

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['therapist_id']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['name'] ?? 'N/A') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['email'] ?? 'N/A') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['phone'] ?? 'N/A') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['service_name'] ?? $row['speciality'] ?? 'N/A') . "</td>";
                                    echo "<td>";
                                    echo "<button onclick='openEditModal(" . json_encode($row) . ")' style='background: #007bff; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; margin-right: 5px;'>Edit</button>";
                                    echo "<button onclick='deleteTherapist(" . $row['therapist_id'] . ")' style='background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;'>Delete</button>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align: center; padding: 20px;'>No therapists found</td></tr>";
                            }

                        } catch (Exception $e) {
                            echo "<tr><td colspan='6' style='text-align: center; padding: 20px; color: red;'>Error: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background-color: rgba(0,0,0,0.5); align-items: center; justify-content: center;">
    <div style="background: white; padding: 20px; border-radius: 10px; width: 400px;">
        <h3>Edit Therapist</h3>
        <form id="editTherapistForm">
            <input type="hidden" id="edit_id" name="therapist_id">
            <label>Name:</label>
            <input type="text" id="edit_name" name="name" required><br><br>
            <label>Email:</label>
            <input type="email" id="edit_email" name="email"><br><br>
            <label>Phone:</label>
            <input type="text" id="edit_phone" name="phone"><br><br>
            
            <button type="submit">Save Changes</button>
            <button type="button" onclick="closeEditModal()">Cancel</button>
        </form>
    </div>
</div>

                </div>
            </div>

            <!-- Users Tab -->
            <div id="users" class="tab-content">
                <h2 class="section-title">User Registrations</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                        <th>uID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Date of Birth</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                try {
                            // Connect to DB
                            if (file_exists('./Includes/connection.php')) {
                                include './Includes/connection.php';
                            } else {
                                throw new Exception("Connection file not found");
                            }

                            if (!isset($conn) || !$conn) {
                                throw new Exception("Database connection failed");
                            }

                            // Query to get therapists with service names
                            $query = "SELECT 
                            u.uID,
                            u.first_name,
                            u.email,
                            u.phone_number,
                            u.dob
                          FROM User u
                          ORDER BY u.uID";
                

                            $result = mysqli_query($conn, $query);

                            if (!$result) {
                                throw new Exception("Query failed: " . mysqli_error($conn));
                            }

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['uID']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['first_name'] ?? 'N/A') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['email'] ?? 'N/A') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['phone_number'] ?? 'N/A') . "</td>";
                                    echo "<td>" . htmlspecialchars($row['dob'] ?? 'N/A') . "</td>";
                                    echo "<td>";
                                    echo "<button onclick='deleteUser(" . $row['uID'] . ")' style='background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;'>Delete</button>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align: center; padding: 20px;'>No therapists found</td></tr>";
                            }

                        } catch (Exception $e) {
                            echo "<tr><td colspan='6' style='text-align: center; padding: 20px; color: red;'>Error: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
                        }
                        ?>
                        </tbody>
                        </table>
            </div>

            <!-- User Logins Tab -->
            <div id="services" class="tab-content">
                <h2 class="section-title">Add services</h2>

                <form id="addServiceForm" method="POST" action="./Includes/services.php">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="serviceName">serviceName</label>
                                <input type="text" id="name" name="sname" required>
                            </div>
                            <div class="form-group">
                                <label for="serviceDescription">service description</label>
                                <input type="text" id="description" name="description" required>
                            </div>
                            <div class="form-group">
                                <label for="servicePrice">Price</label>
                                <input type="number" id="price" name="price" required>
                            </div>
                        </div>

                        <button type="submit" class="add-btn">Add Service</button>
                    </form>

            </div>

            
        </div>
    </div>

    <script>
        // Tab functionality for admin
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });

            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab
            document.getElementById(tabName).classList.add('active');

            // Add active class to clicked button
            event.target.classList.add('active');
        }

        function confirmAppointment(appointmentId) {
            if (confirm('Confirm this appointment?')) {
                // Send AJAX request to update status
                var xhr = new XMLHttpRequest();
                xhr.open('POST', './Includes/confirm_appointment.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            // Reload the page to show updated status
                            location.reload();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    }
                };
                
                xhr.send('appointment_id=' + appointmentId);
            }
        }

        // edit therapist
        function openEditModal(data) {
    document.getElementById('edit_id').value = data.therapist_id;
    document.getElementById('edit_name').value = data.name;
    document.getElementById('edit_email').value = data.email;
    document.getElementById('edit_phone').value = data.phone;

    document.getElementById('editModal').style.display = 'flex';
}


function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

document.getElementById('editTherapistForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('./Includes/update_therapist.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(response => {
        alert(response.message);
        if (response.success) {
            closeEditModal();
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
});


        function deleteTherapist(therapistId) {
            if (confirm('Are you sure you want to delete this therapist?')) {
                // Send AJAX request to delete therapist
                var xhr = new XMLHttpRequest();
                xhr.open('POST', './Includes/delete_therapist.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            // Reload the page to show updated list
                            location.reload();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    }
                };
                
                xhr.send('therapist_id=' + therapistId);
            }
        }

        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                // Send AJAX request to delete therapist
                var xhr = new XMLHttpRequest();
                xhr.open('POST', './Includes/delete_user.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            // Reload the page to show updated list
                            location.reload();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    }
                };
                
                xhr.send('uID=' + userId);
            }
        }

        // Logout functionality
        function logout() {
            // Redirect to login page or handle logout
            window.location.href = './admin.php';
        }
    </script>
    <style>

        /* Modal background */
#editModal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

/* Modal box */
#editModal > div {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    width: 100%;
    max-width: 400px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    font-family: 'Lato', sans-serif;
}

/* Heading */
#editModal h3 {
    margin-bottom: 20px;
    font-size: 20px;
    color: #21502c;
}

/* Form inputs */
#editTherapistForm input[type="text"],
#editTherapistForm input[type="email"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
    transition: border-color 0.2s;
}

#editTherapistForm input:focus {
    border-color: #21502c;
    outline: none;
}

/* Buttons */
#editTherapistForm button {
    padding: 10px 15px;
    margin-right: 10px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.3s;
}

#editTherapistForm button[type="submit"] {
    background-color: #21502c;
    color: #fff;
}

#editTherapistForm button[type="submit"]:hover {
    background-color: #1b3e24;
}

#editTherapistForm button[type="button"] {
    background-color: #ccc;
    color: #333;
}

#editTherapistForm button[type="button"]:hover {
    background-color: #bbb;
}

    </style>
</body>
</html>