<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Contact Us</title>
    <link rel="stylesheet" href="view/css/css.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


</head>

<body class="contact-page">

    <!-- Loading overlay -->
    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>
    <?php include 'view/header.php'; ?>



    <div class="u-container">
    <h2 class="u-heading">Contact Us</h2>
    <!-- <p class="u-subtext">We are committed to providing the best service and ensuring customer satisfaction.</p> -->
        <div class="u-shape u-expanded-width u-shape-1"></div>

        <!-- Form + Get in Touch in One Row -->
        <div class="form-contact-container">
            <!-- Contact Form -->
            <div class="u-form">
                <form>
                    <div class="u-form-row">
                        <div class="u-form-group">
                            <label class="u-label">Email</label>
                            <input type="email" placeholder="Enter a valid email address" class="u-input" required>
                        </div>
                        <div class="u-form-group">
                            <label class="u-label">Name</label>
                            <input type="text" placeholder="Enter your Name" class="u-input" required>
                        </div>
                    </div>
                    <div class="u-form-group">
                        <label class="u-label">Message</label>
                        <textarea placeholder="Enter your message" rows="4" class="u-input" required></textarea>
                    </div>
                    <div class="u-form-submit">
                        <button type="submit" class="u-btn-submit">Submit</button>
                    </div>
                </form>
            </div>

            <!-- Get in Touch Section -->
            <div class="contact-container">
                <h2 class="contact-heading-h2">Get in Touch</h2>
                <h6 class="contact-subheading">We believe sustainability is vitally important.</h6>
                <p class="contact-description">Etiam sit amet convallis erat – class aptent taciti sociosqu ad litora
                    torquent per conubia! Maecenas gravida lacus. Lorem etiam sit amet convallis erat.</p>
                <div class="contact-social-icons">
                    <a href="#" class="contact-facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="contact-twitter"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" class="contact-instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="contact-linkedin"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>

            </div>
        </div>
        <div class="img-map">
            <img src="img/map.png" alt="img">
        </div>
        <div class="u-repeater">
            <div class="u-list-item">
                <div class="u-container-layout">
                    <span class="u-icon"><img src="https://assets.nicepagecdn.com/d2cc3eaa/2385700/images/dacd59ff.png" alt="Office"></span>
                    <h5 class="u-text">Our Main Office</h5>
                    <p class="u-text">SoHo 94 Broadway St, New York, NY 1001</p>
                </div>
            </div>
            <div class="u-list-item">
                <div class="u-container-layout">
                    <span class="u-icon"><img src="https://assets.nicepagecdn.com/d2cc3eaa/2385700/images/3f0dfb56.png" alt="Phone"></span>
                    <h5 class="u-text">Phone Number</h5>
                    <p class="u-text">234-9876-5400 <br> 888-0123-4567 (Toll Free)</p>
                </div>
            </div>
            <div class="u-list-item">
                <div class="u-container-layout">
                    <span class="u-icon"><img src="https://assets.nicepagecdn.com/d2cc3eaa/2385700/images/62f90f45.png" alt="Fax"></span>
                    <h5 class="u-text">Fax</h5>
                    <p class="u-text">1-234-567-8900</p>
                </div>
            </div>
            <div class="u-list-item">
                <div class="u-container-layout">
                    <span class="u-icon"><img src="https://assets.nicepagecdn.com/d2cc3eaa/2385700/images/ddb682c5.png" alt="Email"></span>
                    <h5 class="u-text">Email</h5>
                    <p class="u-text">
                        <a href="mailto:hello@theme.com" class="u-btn">hello@theme.com</a>
                    </p>
                </div>
            </div>
        </div>

    </div>


    <!-- Back to top button -->
    <div class="back-to-top visible" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- Dark mode toggle -->
    <!-- <div class="dark-mode-toggle" id="darkModeToggle">
        <i class="fas fa-moon"></i>
    </div> -->

    <!-- Image zoom container -->
    <!-- <div class="zoom-container" id="zoomContainer">
        <span class="zoom-close" id="zoomClose"><i class="fas fa-times"></i></span> -->
    <!-- <img id="zoomedImage" src="/placeholder.svg" alt="Zoomed product image"> -->
    </div>
    <!-- AOS Animation Library -->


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
    <script src="js/comman.js"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/themes/odometer-theme-default.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/odometer.min.js"></script>
</body>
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
</script>

</html>