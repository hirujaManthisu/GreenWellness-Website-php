<?php
session_start();

if (isset($_SESSION['registration_errors']) && !empty($_SESSION['registration_errors'])) {
    echo '<script>';
    foreach ($_SESSION['registration_errors'] as $error) {
        echo 'alert("' . addslashes($error) . '");';
    }
    echo '</script>';
    unset($_SESSION['registration_errors']);
}

$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - GreenLife Wellness Center</title>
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

<!-- Registration Section -->
<section class="Register-Container">
    <div class="RegisterGrid">
        <div class="RegisterForm-Section">
            <div class="RegisterForm-Card">
                <h2 class="RegisterTitle">Create Account</h2>
                <p class="RegisterSubtitle">Join GreenLife Wellness Center today</p>
                
                <form class="RegisterForm" method="POST" action="./includes/signup.inc.php">
                    <div class="FormRow">
                        <div class="FormGroup">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" placeholder="Enter your first name" required>
                        </div>
                        
                        <div class="FormGroup">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" placeholder="Enter your last name" required>
                        </div>
                    </div>
                    
                    <div class="FormGroup">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                    </div>
                    
                    <div class="FormGroup">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
                    </div>
                    
                   <div class="FormRow">
                        <div class="FormGroup">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Create a password" required>
                        </div>
                        
                        <div class="FormGroup">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                        </div>
                    </div> 
                    <div class="FormGroup">
                        <label for="date_of_birth">Date of Birth</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" required>
                    </div>
                    
                    <div class="FormGroup">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" placeholder="Enter your address" rows="3"></textarea>
                    </div>
                    <button type="submit" class="RegisterBtn">Create Account</button>
                </form>
                
                <div class="RegisterFooter">
                    <p>Already have an account? <a href="login.php" class="LoginLink">Sign in here</a></p>
                </div>
            </div>
        </div>
        
        <div class="RegisterHero-Section">
            <div class="RegisterHero-Content">
                <h2>Start Your Wellness Journey</h2>
                <p>Join thousands of satisfied clients</p>
                <div class="RegisterHero-Features">
                    <div class="HeroFeature">
                        <span class="FeatureIcon">🌿</span>
                        <p>Holistic wellness programs</p>
                    </div>
                    <div class="HeroFeature">
                        <span class="FeatureIcon">👨‍⚕️</span>
                        <p>Certified wellness experts</p>
                    </div>
                    <div class="HeroFeature">
                        <span class="FeatureIcon">🏥</span>
                        <p>Comprehensive health services</p>
                    </div>
                    <div class="HeroFeature">
                        <span class="FeatureIcon">📱</span>
                        <p>Easy online appointment booking</p>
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