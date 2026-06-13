<?php
session_start();
include 'api/connection.php';

$conn = connection();

// Fetch active events
$sql = "SELECT event_id, event_name, ground_id, user_id, parisipate_no, mater_sports_id,
               event_price, created_on, updated_on, isActive, event_type, DATE(event_from) AS event_from, DATE(event_to) AS event_to, event_img
        FROM event_management 
        WHERE isActive = 1";

$result = $conn->query($sql);
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view/css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Event</title>

    <!-- CSS File -->
    <link rel="stylesheet" href="view/css/style.css">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            padding: 0px;
            background-color:rgb(178, 202, 243);
        }
        .event-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            background-color: white;
        }
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
        }
        .event-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .card-body {
            padding: 1.5rem;
        }
        .btn-join {
            background-color: #007bff;
            border: none;
            width: 100%;
            margin-top: 10px;
        }
        .btn-join:hover {
            background-color: #0056b3;
        }
        h2.title {
            font-weight: bold;
            margin-bottom: 30px;
            color: #333;
        }
    


    </style>
</head>
<body>
    <!-- loding  -->
    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>


<?php
    include "view/header.php";
?>
<div class="container py-5">
    <h2 class="text-center title">Available Events</h2>
    <div class="row g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card event-card">
                        <?php if (!empty($row['event_img'])): ?>
                            <img src="uploads/<?= htmlspecialchars($row['event_img']) ?>" alt="<?= htmlspecialchars($row['event_name']) ?>" class="event-img">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x200?text=No+Image" class="event-img" alt="No Image">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['event_name']) ?></h5>
                            <p class="card-text mb-2">
                                <i class="fas fa-calendar-alt"></i> <strong>Date:</strong> <?= htmlspecialchars($row['event_from']) ?> to <?= htmlspecialchars($row['event_to']) ?><br>
                                <i class="fas fa-users"></i> <strong>Participants:</strong> <?= htmlspecialchars($row['parisipate_no']) ?><br>
                                <i class="fas fa-trophy"></i> <strong>Type:</strong> <?= htmlspecialchars($row['event_type']) ?><br>
                                <i class="fas fa-rupee-sign"></i> <strong>Entry Fee:</strong> ₹<?= htmlspecialchars($row['event_price']) ?>
                            </p>
                            <?php
                    if (isset($_SESSION['userEmail'])) {
                        $redirectPage = "payment.php?event_id=" . urlencode($row['event_id']); 
                    } else {
                        $redirectPage = "login_sport.php";
                    }
                ?>
                <a href="<?= $redirectPage ?>" class="btn btn-primary btn-join">Join Now</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p class="text-muted">No active events available at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
</div>


<footer>
            <div class="footer-container">
                <div class="footer-section" data-aos="fade-up" data-aos-delay="100">
                    <h3>About Us</h3>
                    <p>HimanshuShop offers premium products designed with quality and elegance in mind for discerning
                        customers around the world.</p>
                    <div class="social-icons">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>

                <div class="footer-section" data-aos="fade-up" data-aos-delay="200">
                    <h3>Customer Service</h3>
                    <ul>
                        <li><a href="#"><i class="fas fa-envelope"></i> Contact Us</a></li>
                        <li><a href="#"><i class="fas fa-question-circle"></i> FAQs</a></li>
                        <li><a href="#"><i class="fas fa-truck"></i> Shipping & Returns</a></li>
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> Order Tracking</a></li>
                    </ul>
                </div>

                <div class="footer-section" data-aos="fade-up" data-aos-delay="300">
                    <h3>Information</h3>
                    <ul>
                        <li><a href="#"><i class="fas fa-shield-alt"></i> Privacy Policy</a></li>
                        <li><a href="#"><i class="fas fa-file-alt"></i> Terms & Conditions</a></li>
                        <li><a href="#"><i class="fas fa-briefcase"></i> Careers</a></li>
                        <li><a href="#"><i class="fas fa-newspaper"></i> Blog</a></li>
                    </ul>
                </div>

                <div class="footer-section" data-aos="fade-up" data-aos-delay="400">
                    <h3>Stay Connected</h3>
                    <p>Subscribe to receive updates on new products and special promotions.</p>
                    <div class="subscribe-form">
                        <input type="email" placeholder="Your email">
                        <button><i class="fas fa-paper-plane"></i></button>
                    </div>
                </div>
            </div>

            <div class="copyright">
                © 2025 <a href="#">HimanshuShop</a>. All rights reserved. Designed with <i class="fas fa-heart"
                    style="color: #e74c3c;"></i> By Himanshu Santani.
            </div>
        </footer>

        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="java/script.js"></script>
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/themes/odometer-theme-default.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/odometer.min.js"></script>
<script src="js/comman.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // AOS initialization (if using AOS library)
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // DOM elements
        const loadingOverlay = document.querySelector('.loading-overlay');

        // Check if the loading overlay element exists
        if (loadingOverlay) {
            // Remove loading overlay when page is loaded
            window.addEventListener('load', () => {
                setTimeout(() => {
                    // Fade out the loading overlay
                    loadingOverlay.style.transition = 'opacity 0.5s ease';
                    loadingOverlay.style.opacity = '0';

                    // After the fade out, hide the overlay element
                    setTimeout(() => {
                        loadingOverlay.style.display = 'none';
                    }, 500); // This delay should match the fade-out duration
                }, 1000); // This delay allows for any final page rendering
            });
        }
    });
    // Show/hide back to top button on scroll
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTop.classList.add('visible');
            document.querySelector('header').classList.add('scrolled');
        } else {
            backToTop.classList.remove('visible');
            document.querySelector('header').classList.remove('scrolled');
        }
    });



    // Toggle dark mode
    darkModeToggle.addEventListener('click', () => {
        document.body.classList.toggle('dark');
        const icon = darkModeToggle.querySelector('i');

        // Change background color and icon when dark mode is enabled
        if (document.body.classList.contains('dark')) {
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
            document.body.style.backgroundColor = '#121212'; // Set dark background color
            darkModeToggle.style.backgroundColor = '#44423'; // Darker background for the toggle button
            darkModeToggle.style.color = '#fffff'; // Set font color of the toggle button to white
            document.body.style.color = 'white';
        } else {
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
            document.body.style.backgroundColor = ''; // Reset background color
            darkModeToggle.style.backgroundColor = '#333'; // Default background for the toggle button
            darkModeToggle.style.color = ''; // Reset font color
            document.body.style.color = 'black';

        }
    });



    // Toggle mobile menu
    mobileMenuBtn.addEventListener('click', () => {
        navLinks.classList.toggle('active');
        const icon = mobileMenuBtn.querySelector('i');
        if (navLinks.classList.contains('active')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
        } else {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
    });



</script>

</body>
</html>
