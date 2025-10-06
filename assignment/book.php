<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Appointment - GreenLife Wellness Center</title>
    <link rel="stylesheet" href="Styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Lato&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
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

<!-- Hero Section -->
<section class="HeroSection-container">
    <div class="AppointmentHeroClass">
        <div class="HeroOverlayContent">
            <h1 class="HeroTextMain">Book Your Wellness Appointment</h1>
            <p class="HeroP">Schedule your path to better health and wellness</p>
        </div>
    </div>
</section>

<!-- Appointment Booking Section -->
<section class="Appointment-Container">
    <div class="AppointmentContent">
        <h2 class="SectionTitle">Schedule Your Appointment</h2>
        <p class="SectionSub">Choose your preferred service, therapist, and convenient time slot</p>
        
        <div class="AppointmentGrid">
            <!-- Appointment Form -->
            <div class="AppointmentForm-Section">
                <div class="AppointmentForm-Card">
                    

                    <form class="AppointmentForm" method="POST" action="./Includes/addAppoinment.php">
    <?php if ($isLoggedIn && isset($_SESSION['user_id'])): ?>
        <input type="hidden" name="uID" value="<?= htmlspecialchars($_SESSION['user_id']) ?>">
    <?php endif; ?>

    <div class="FormGroup">
        <label for="client_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required>
    </div>

    <div class="FormRow">
        <div class="FormGroup">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="FormGroup">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone_number" name="phone_number" placeholder="Enter your phone number" required>
        </div>
    </div>

    <div class="FormGroup">
        <label for="service_type">Select Service</label>
        <select id="sID" name="sID" required>
            <option value="">Choose your service</option>
            <?php
            include './Includes/connection.php';
            $query = "SELECT sID, name FROM Service";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<option value="' . htmlspecialchars($row['sID']) . '">' . htmlspecialchars($row['name']) . '</option>';
            }
            ?>
        </select>
    </div>

    <div class="FormGroup">
        <label for="therapist">Select Therapist</label>
        <select id="therapist_id" name="therapist_id" required>
            <option value="">Choose your therapist</option>
            <?php
            $query = "SELECT therapist_id, name FROM Therapist";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<option value="' . htmlspecialchars($row['therapist_id']) . '">' . htmlspecialchars($row['name']) . '</option>';
            }
            ?>
        </select>
    </div>

    <div class="FormRow">
        <div class="FormGroup">
            <label for="appointment_date">Preferred Date</label>
            <input type="date" id="date" name="date" required>
        </div>

        <div class="FormGroup">
            <label for="appointment_time">Preferred Time</label>
            <select id="time" name="time" required>
                <option value="">Select time slot</option>
                <option value="09:00">09:00 AM</option>
                <option value="09:30">09:30 AM</option>
                <option value="10:00">10:00 AM</option>
                <option value="10:30">10:30 AM</option>
                <option value="11:00">11:00 AM</option>
                <option value="11:30">11:30 AM</option>
                <option value="14:00">02:00 PM</option>
                <option value="14:30">02:30 PM</option>
                <option value="15:00">03:00 PM</option>
                <option value="15:30">03:30 PM</option>
                <option value="16:00">04:00 PM</option>
                <option value="16:30">04:30 PM</option>
                <option value="17:00">05:00 PM</option>
            </select>
        </div>
    </div>

    <div class="FormGroup">
        <label for="health_conditions">Health Conditions / Special Requirements</label>
        <textarea id="health_conditions" name="health_conditions" placeholder="Please mention any health conditions, allergies, or special requirements" rows="4"></textarea>
    </div>

    <div class="FormGroup">
        <label for="additional_notes">Additional Notes</label>
        <textarea id="notes" name="notes" placeholder="Any additional information you'd like to share" rows="3"></textarea>
    </div>


    <button type="submit" class="AppointmentBtn">Book Appointment</button>
</form>

                </div>
            </div>
            
            <!-- Appointment Info Section -->
            <div class="AppointmentInfo-Section">
                <div class="InfoCard">
                    <h3>📅 Booking Information</h3>
                    <div class="InfoList">
                        <div class="InfoItem">
                            <span class="InfoIcon">⏰</span>
                            <div>
                                <h4>Operating Hours</h4>
                                <p>Monday - Friday: 9:00 AM - 6:00 PM<br>
                                Saturday: 9:00 AM - 4:00 PM<br>
                                Sunday: Closed</p>
                            </div>
                        </div>
                        
                        <div class="InfoItem">
                            <span class="InfoIcon">📞</span>
                            <div>
                                <h4>Contact Information</h4>
                                <p>Phone: +94 11 234 5678<br>
                                Email: appointments@greenlifewellness.lk</p>
                            </div>
                        </div>
                        
                        <div class="InfoItem">
                            <span class="InfoIcon">📍</span>
                            <div>
                                <h4>Location</h4>
                                <p>123 Wellness Street,<br>
                                Colombo 03, Sri Lanka</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="ServicesCard">
                    <h3>🌿 Our Services</h3>
                    <div class="ServicesList">
                        <div class="ServiceItem">
                            <span class="ServiceIcon">💆</span>
                            <div>
                                <h4>Massage Therapy</h4>
                                <p>Duration: 60-90 minutes<br>Price: Starting from Rs. 3,500</p>
                            </div>
                        </div>
                        
                        <div class="ServiceItem">
                            <span class="ServiceIcon">🌸</span>
                            <div>
                                <h4>Aromatherapy</h4>
                                <p>Duration: 45-60 minutes<br>Price: Starting from Rs. 2,800</p>
                            </div>
                        </div>
                        
                        <div class="ServiceItem">
                            <span class="ServiceIcon">✨</span>
                            <div>
                                <h4>Facial Treatment</h4>
                                <p>Duration: 60-75 minutes<br>Price: Starting from Rs. 4,200</p>
                            </div>
                        </div>
                        
                        <div class="ServiceItem">
                            <span class="ServiceIcon">🔥</span>
                            <div>
                                <h4>Hot Stone Therapy</h4>
                                <p>Duration: 75-90 minutes<br>Price: Starting from Rs. 4,800</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="PolicyNote">
                        <h4>📋 Cancellation Policy</h4>
                        <p>Please provide at least 24 hours notice for cancellations. Late cancellations may incur a fee.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer Section -->
<section class="FooterContainer">
    <div class="FooterContent">
        <p>2025 GreenLife Wellness Center. All Rights Reserved</p>
        <div class="FooterLinks">
            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="contact.php">Contact Us</a>
        </div>
    </div>
</section>

</body>
</html>