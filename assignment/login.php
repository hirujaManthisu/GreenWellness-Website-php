<?php
session_start();

if (isset($_SESSION['login_error'])) {
    echo '<script>alert("' . addslashes($_SESSION['login_error']) . '");</script>';
    unset($_SESSION['login_error']);
}

if (isset($_GET['success']) && $_GET['success'] === 'registration') {
    echo '<script>alert("Registration successful! Please log in.");</script>';
}

$isLoggedIn = isset($_SESSION['user_id']);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - GreenLife Wellness Center</title>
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

<!-- Login Section -->
<section class="Login-Container">
    <div class="LoginGrid">
        <div class="LoginForm-Section">
            <div class="LoginForm-Card">
                <h2 class="LoginTitle">Login</h2>
                <p class="LoginSubtitle">Welcome back! Please sign in to your account</p>
                
                <form class="LoginForm" method="POST" action="./includes/login.inc.php">
                    <div class="FormGroup">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                    
                    <div class="FormGroup">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <button type="submit" class="LoginBtn">Login</button>
                </form>
                
                <div class="LoginFooter">
                    <p>Don't have an account? <a href="register.php" class="RegisterLink">Sign up now</a></p>
                </div>
            </div>
        </div>
        
        <div class="LoginHero-Section">
            <div class="LoginHero-Content">
                <h2>Every new friend is a new adventure.</h2>
                <p>Let's get connected</p>
                <div class="LoginHero-Features">
                    <div class="HeroFeature">
                        <span class="FeatureIcon">🧘</span>
                        <p>Access personalized wellness programs</p>
                    </div>
                    <div class="HeroFeature">
                        <span class="FeatureIcon">📅</span>
                        <p>Book appointments with certified therapists</p>
                    </div>
                    <div class="HeroFeature">
                        <span class="FeatureIcon">💬</span>
                        <p>Connect with wellness consultants</p>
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