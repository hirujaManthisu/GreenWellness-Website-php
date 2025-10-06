<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<?php if (!$isLoggedIn): ?>
    <script>
        alert('Please log in to submit an inquiry.');
        window.location.href = 'login.php';
    </script>
<?php endif; ?>


<!DOCTYPE html>
<html lang="en">
<head>
   <title>Contact Us - GreenLife Wellness Center</title>
    <link rel="stylesheet" href="Styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Lato&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>
<body>
<!-- navbar section -->
<section class = "NavBar-container">
        <div class = "Logo">\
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
        <div class="ContactHeroClass">
            <div class="HeroOverlayContent">
                <h1 class = "HeroTextMain">Get In Touch With Us</h1>
                <p class = "HeroP">We're here to support your wellness journey</p>
         </div>
        </div>
    </section>

    <!-- Contact Info Section -->
    <section class="ContactInfo-Container">
        <h2 class="SectionTitle">Contact Information</h2>
        <p class="SectionSub">Multiple ways to reach us for your convenience</p>
        <div class="ContactCards">
            <div class="ContactCard">
                <div class="ContactIcon">📍</div>
                <h3>Visit Us</h3>
                <p>123 Wellness Avenue<br>Colombo 03, Sri Lanka<br>Near Liberty Plaza</p>
            </div>
            <div class="ContactCard">
                <div class="ContactIcon">📞</div>
                <h3>Call Us</h3>
                <p>+94 11 234 5678<br>+94 77 123 4567<br>Mon-Sat: 8AM - 8PM</p>
            </div>
            <div class="ContactCard">
                <div class="ContactIcon">✉️</div>
                <h3>Email Us</h3>
                <p>info@greenlifewellness.lk<br>appointments@greenlifewellness.lk<br>support@greenlifewellness.lk</p>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="ContactForm-Container">
        <div class="FormContent">
            <div class="FormText">
                <h2 class="SectionTitle">Send Us a Message</h2>
                <p class="SectionSub">Have questions about our services? We'd love to hear from you!</p>
                <div class="FormFeatures">
                    <div class="Feature">
                        <span class="FeatureIcon">✓</span>
                        <p>Quick response within 24 hours</p>
                    </div>
                    <div class="Feature">
                        <span class="FeatureIcon">✓</span>
                        <p>Personalized consultation available</p>
                    </div>
                    <div class="Feature">
                        <span class="FeatureIcon">✓</span>
                        <p>Free initial wellness assessment</p>
                    </div>
                </div>
            </div>
            <div class="ContactForm">
                <form id="contactForm" action="./Includes/contact_process.php" method="POST">
                    <div class="FormGroup">
                        <label for="fullName">Full Name *</label>
                        <input type="text" id="fullName" name="fullName" required>
                    </div>
                    <div class="FormGroup">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="FormGroup">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    <div class="FormGroup">
                        <label for="service">Service Interest</label>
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
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Tell us about your wellness goals or any questions you have..."></textarea>
                    </div>
                 
                    <button type="submit" class="SubmitBtn">Send Message</button>
                </form>
            </div>
        </div>
    </section>
    <!-- FAQ Section -->
    <section class="FAQ-Container">
        <h2 class="SectionTitle">Frequently Asked Questions</h2>
        <div class="FAQList">
            <div class="FAQItem">
                <div class="FAQQuestion">
                    <h3>Do I need to book an appointment in advance?</h3>
                    <span class="FAQToggle">+</span>
                </div>
                <div class="FAQAnswer">
                    <p>Yes, we recommend booking appointments in advance to ensure availability. You can book online through our website, call us directly, or visit our center. Walk-ins are welcome subject to availability.</p>
                </div>
            </div>
            <div class="FAQItem">
                <div class="FAQQuestion">
                    <h3>What should I bring to my first visit?</h3>
                    <span class="FAQToggle">+</span>
                </div>
                <div class="FAQAnswer">
                    <p>Please bring a valid ID, any medical records relevant to your wellness goals, and comfortable clothing. We'll provide everything else you need for your treatment.</p>
                </div>
            </div>
            <div class="FAQItem">
                <div class="FAQQuestion">
                    <h3>Do you offer group sessions or packages?</h3>
                    <span class="FAQToggle">+</span>
                </div>
                <div class="FAQAnswer">
                    <p>Yes! We offer group yoga sessions, couple's massage packages, and family wellness programs. Contact us for special group rates and customized packages.</p>
                </div>
            </div>
            <div class="FAQItem">
                <div class="FAQQuestion">
                    <h3>What are your payment options?</h3>
                    <span class="FAQToggle">+</span>
                </div>
                <div class="FAQAnswer">
                    <p>We accept cash, credit/debit cards, and bank transfers. We also offer flexible payment plans for comprehensive wellness programs.</p>
                </div>
            </div>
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

    <script>
        // FAQ Toggle Functionality
        document.querySelectorAll('.FAQQuestion').forEach(question => {
            question.addEventListener('click', () => {
                const faqItem = question.parentElement;
                const answer = faqItem.querySelector('.FAQAnswer');
                const toggle = question.querySelector('.FAQToggle');
                
                faqItem.classList.toggle('active');
                
                if (faqItem.classList.contains('active')) {
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                    toggle.textContent = '-';
                } else {
                    answer.style.maxHeight = '0';
                    toggle.textContent = '+';
                }
            });
        });

      
    </script>
</body>
</html>