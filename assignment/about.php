<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>


<!DOCTYPE html> 
<html lang="en">
<head>
   <title>About Us - GreenLife Wellness Center</title>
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
        <div class="AboutHeroClass">
            <div class="HeroOverlayContent">
                <h1 class = "HeroTextMain">About GreenLife Wellness Center</h1>
                <p class = "HeroP">Your Journey to Holistic Wellness Begins Here</p>
         </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="Story-Container">
        <div class="StoryContent">
            <h2 class="SectionTitle">Our Story</h2>
            <p class="SectionSub">Founded with a vision to transform lives through holistic wellness</p>
            <div class="StoryGrid">
                <div class="StoryText">
                    <p>GreenLife Wellness Center was established in 2015 with a simple yet powerful mission: to provide comprehensive wellness solutions that nurture the mind, body, and spirit. Located in the heart of Colombo, we have been serving our community for over 8 years, helping thousands of individuals discover their path to optimal health and well-being.</p>
                    <p>Our center combines traditional healing practices with modern wellness techniques, creating a unique approach that addresses the whole person. We believe that true wellness goes beyond treating symptoms – it's about creating lasting positive changes in your lifestyle and mindset.</p>
                </div>
                <div class="StoryImage">
                    <img src="./images/ourstory.jpg" alt="Our Story">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="Mission-Container">
        <h2 class="SectionTitle">Our Mission & Vision</h2>
        <div class="MissionCards">
            <div class="MissionCard">
                <div class="MissionIcon">🎯</div>
                <h3>Our Mission</h3>
                <p>To empower individuals on their wellness journey by providing personalized, holistic healthcare solutions that promote physical, mental, and emotional well-being through expert guidance and compassionate care.</p>
            </div>
            <div class="MissionCard">
                <div class="MissionIcon">🌟</div>
                <h3>Our Vision</h3>
                <p>To become Sri Lanka's leading wellness center, recognized for excellence in holistic healthcare, innovation in wellness practices, and our commitment to transforming lives through sustainable health solutions.</p>
            </div>
            <div class="MissionCard">
                <div class="MissionIcon">💚</div>
                <h3>Our Values</h3>
                <p>Compassion, integrity, excellence, and respect for traditional healing wisdom combined with evidence-based modern practices. We prioritize your comfort, privacy, and individual wellness goals.</p>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="Team-Container">
        <h2 class="SectionTitle">Meet Our Expert Team</h2>
        <p class="SectionSub">Dedicated professionals committed to your wellness journey</p>
        <div class="TeamCards">
            <div class="TeamCard">
                <img src="./images/doc1.jpg" alt="Dr. Sunil Perera">
                <h3>Dr. Sunil Perera</h3>
                <p class="TeamRole">Chief Wellness Consultant</p>
                <p>15+ years of experience in Ayurvedic medicine and holistic healing. Specialized in personalized wellness programs and stress management techniques.</p>
            </div>
            <div class="TeamCard">
                <img src="./images/doc2.jpg" alt="Ms. Anuja Silva">
                <h3>Ms. Anuja Silva</h3>
                <p class="TeamRole">Senior Massage Therapist</p>
                <p>Certified in various massage techniques including Swedish, Deep tissue, and Hot stone therapy. Passionate about helping clients achieve deep relaxation.</p>
            </div>
            <div class="TeamCard">
                <img src="./images/doc3.jpg" alt="Dr. Kavitha Fernando">
                <h3>Dr. Kavitha Fernando</h3>
                <p class="TeamRole">Nutrition Specialist</p>
                <p>PhD in Nutrition Science with expertise in creating personalized diet plans. Focuses on natural nutrition and sustainable healthy eating habits.</p>
            </div>
            <div class="TeamCard">
                <img src="./images/doc4.jpg" alt="Mr. Roshan Jayawardena">
                <h3>Mr. Roshan Jayawardena</h3>
                <p class="TeamRole">Yoga & Meditation Instructor</p>
                <p>Certified yoga instructor with 12 years of experience. Specializes in Hatha yoga, meditation practices, and mindfulness training.</p>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="WhyChoose-Container">
        <h2 class="SectionTitle">Why Choose GreenLife?</h2>
        <div class="ChooseGrid">
            <div class="ChooseCard">
                <div class="ChooseIcon">🏆</div>
                <h3>Expert Care</h3>
                <p>Our team consists of certified professionals with extensive experience in their respective fields of wellness and healthcare.</p>
            </div>
            <div class="ChooseCard">
                <div class="ChooseIcon">🌿</div>
                <h3>Holistic Approach</h3>
                <p>We treat the whole person, not just symptoms, combining traditional wisdom with modern wellness practices.</p>
            </div>
            <div class="ChooseCard">
                <div class="ChooseIcon">🏠</div>
                <h3>Comfortable Environment</h3>
                <p>Our center provides a peaceful, welcoming atmosphere designed to promote relaxation and healing.</p>
            </div>
            <!-- <div class="ChooseCard">
                <div class="ChooseIcon">⭐</div>
                <h3>Personalized Programs</h3>
                <p>Every wellness plan is tailored to your individual needs, preferences, and health goals.</p>
            </div> -->
        </div>
    </section>

     <!-- Footer Section -->
      <section class= "FooterContainer">
        <div class = "FooterContent">
            <p>2025 GreenLife Wellness Center. All Rights Reserved</p>
            <div class = "FooterLinks">
                <a href="index.php">Home</a>
                <a href="about.php">About Us</a>
                <a href="contact.php">Contact Us</a>
            </div>
        </div>
      </section>
</body>
</html>