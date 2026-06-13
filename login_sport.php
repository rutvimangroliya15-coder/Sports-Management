<?php
session_start();

$error = "";
if (isset($_SESSION['login_error'])) {
    $error = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="view/css/style.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <!-- <link rel="stylesheet" href="css/style.css"> -->
    <title>Login - Sports Management System</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script type="text/javascript" src="js/index.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="stylesheet" href="view/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #eef2f3, #d9e2ec);
            /* display: flex; */
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            width: 400px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
            margin-top: 50px;
            transition: 0.3s;
            margin-bottom: 60px;
        }

        .login-container:hover {
            transform: translateY(-5px);
            box-shadow: 0px 12px 30px rgba(0, 0, 0, 0.25);
        }

        .login-heading {
            font-size: 26px;
            font-weight: 700;
            color: #222;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-label {
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
            color: #444;
        }

        .form-input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
            background: #f8f9fa;
        }

        .form-input:focus {
            border-color: #0056b3;
            outline: none;
            background: #fff;
            box-shadow: 0 0 5px rgba(0, 91, 187, 0.3);
        }

        .btn {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            transition: 0.3s;
            cursor: pointer;
            border: 20x solid #0056b3;
        }


        .login-btn {
            background-color: #0056b3;
            color: white;
        }

        .forgot-btn {
            margin-top: 4px;
            background-color: #0056b3;
            color: white;
        }

        .error_span {
            color: red;
            font-size: 12px;
        }

        .forgot-password {
            margin-top: 15px;
            font-size: 14px;
            color: #007bff;
            cursor: pointer;
            transition: 0.3s;
        }

        .forgot-password:hover {
            text-decoration: underline;
            color: #003c80;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 15px 0;
            width: 100%;
            margin-top: auto;
        }
    </style>
</head>

<body>

    <!-- Loading overlay -->
    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>
    <?php include 'view/header.php'; ?>

    <div class="wrapper">
        <div class="login-container">
            <h2 class="login-heading">Login</h2>
            <form id="myform" name="myform" method="post" action="api/login.php">
        <div class="form-group">
            <label for="userEmail" class="form-label">Email Address</label>
            <input type="email" class="form-input" id="userEmail" name="userEmail" placeholder="Enter your email">
            <span class="error_span"><?php if ($error === "email") echo "This email is not registered."; ?></span>
        </div>
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-input" id="password" name="password" placeholder="Enter your password">
            <span class="error_span"><?php if ($error === "password") echo "Wrong password. Please try again."; ?></span>
        </div>
        <button type="submit" class="btn login-btn">Login</button>
    </form>


            <!-- forgotPasswordSection -->
            <p class="forgot-password" onclick="showForgotPassword()">Forgot Password?</p>
            <div id="forgotPasswordSection" style="display:none;">
                <label for="resetEmail">Enter your email</label>
                <input type="email" class="form-input" id="resetEmail" placeholder="Enter email">
                <button class="btn forgot-btn">Submit</button>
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

    <script>
        function showForgotPassword() {
            document.getElementById('forgotPasswordSection').style.display = 'block';
        }
    </script>



    <!-- Make sure the required AOS and other scripts are properly loaded -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="java/script.js"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/themes/odometer-theme-default.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/odometer.min.js"></script>
    <script src="js/comman.js"></script>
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



    // Toggle dark mode
    darkModeToggle.addEventListener('click', () => {
        document.body.classList.toggle('dark');
        const icon = darkModeToggle.querySelector('i');
        if (document.body.classList.contains('dark')) {
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
        } else {
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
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


</html>