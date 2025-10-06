<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <title>GreenLife Wellness Center</title>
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

<!-- Hero section -->
    <section class="HeroSection-container">
        <div class="HeroClass">
            <div class="HeroOverlayContent">
                <h1 class = "HeroTextMain">Welcome to the GreenLife Wellenss Center</h1>
                <p class = "HeroP">Relax. Rejuvenate. Refresh.</p>
                <div class = HeroBtn>
                    <button class = "HeroSecBtn" type = "Button">Join With Us</button>
                </div>
         </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class = "Services-Container">
        <h2 class= "SectionTitle"> Our Services</h2>
        <p class = SectionSub>Personalized treatments crafted for your comfort and care.</p>
        <div class = "ServicesCards">
            <div class = "ServiceCard">
                <img src="./images/messagetherapy.jpg" alt="Massage Therapy">
                <h3>Massage Therapy</h3>
                <p>Relax your body with our professional massage treatments tailored to your needs.</p>
                <button class = "ServicesBtn">LearnMore</button>
            </div>
            <div class = "ServiceCard">
                <img src="./images/aromatherapy.jpg" alt="Massage Therapy">
                <h3>Aromatherapy</h3>
                <p>Rejuvenate your senses with calming scents that promote wellness and clarity.</p>
                <button class = "ServicesBtn">LearnMore</button>
            </div>
            <div class = "ServiceCard">
                <img src="./images/facialtreatment.jpg" alt="Massage Therapy">
                <h3>Facial Treatment</h3>
                <p>Nourish your skin with organic facial care for a fresh and glowing look.</p>
                <button class = "ServicesBtn">LearnMore</button>
            </div>
            <div class = "ServiceCard">
                <img src="./images/hotstone.jpg" alt="Hot Stone Therapy">
                <h3>Hot Stone Therapy</h3>
                <p>Experience deep relaxation as heated stones melt away tension and promote inner balance.</p>
                <button class = "ServicesBtn">LearnMore</button>
            </div>
        </div>
    </section>
    <!-- client Review Section -->
     <section class = "ReviewContainer">
        <h2 class = "SectionTitle">What Our Client Say</h2>
        <div class = "ReviewSection">
            <div class ="ReviewCard">
                <div class = "Stars">⭐⭐⭐⭐⭐</div>
                <p>“Absolutely peaceful experience! The staff was kind and professional.”</p>
                <h3>Anjali P.</h3>
            </div>
            <div class = "ReviewCard">
                <div class = "Stars">⭐⭐⭐⭐⭐</div>
                <p>“The aroma therapy was divine. I left feeling completely renewed.”</p>
                <h3>- kavindu S.</h3>
            </div>
            <div class = "ReviewCard">
                <div class = "Stars">⭐⭐⭐⭐⭐</div>
                <p>“Highly recommend their massage therapy. Perfect for stress relief!”</p>
                <h3>- Thrushi G.</h3>
            </div>
            <div class = "ReviewCard">
                <div class = "Stars">⭐⭐⭐⭐⭐</div>
                <p>GreenLife Wellness Center is a true escape from the stress of everyday life.</p>
                <h3>- Dilani R</h3>
            </div>
        </div>
     </section>
     <!-- Footer Section -->
      <section class= "FooterContainer">
        <div class = "FooterContent">
            <p>2025 GreenLife Wellenss Center. All Rights Reserved</p>
            <div class = "FooterLinks">
                <a href="#">Home</a>
                <a href="#">About US</a>
                <a href="#">Contac Us</a>
            </div>
        </div>
      </section>
</body>
</html>