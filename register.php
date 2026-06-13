<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us - Sports Management System</title>
    <link rel="stylesheet" href="view/css/style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script type="text/javascript" src="js/index.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, rgb(246, 247, 247), #d9e2ec);
            /* display:flex; */
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        #myform {
            border-radius: 12px;
            /* Rounded corners */
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            /* max-width: 570px; */
            width: 110%;
            margin: 50px auto;
            text-align: center;
            padding: 40px;
            margin
        }

        #myform:hover {
            transform: translateY(-5px);
            box-shadow: 0px 12px 30px rgba(0, 0, 0, 0.25);
        }

        .wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }


        .form-container {
            background-color: rgb(250, 238, 238);
            padding: 40px;
            max-width: 450px;
            margin: 50px auto;
            text-align: center;
            transition: 0.3s;
        }



        .form-container h2 {
            text-align: center;
            color: #222;
            margin-bottom: 20px;
            font-weight: 700;
        }

        label {
            font-size: 14px;
            font-weight: 600;
            color: #444;
            display: block;
            text-align: left;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            box-sizing: border-box;
            transition: all 0.3s ease-in-out;
            background: #f8f9fa;
        }

        input:focus,
        textarea:focus {
            border-color: #0056b3;
            outline: none;
            background: #fff;
            box-shadow: 0 0 5px rgba(0, 91, 187, 0.3);
        }

        .error_span {
            color: red;
            font-size: 12px;
        }

        button {
            width: 100%;
            margin-top: 23px !important;
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
        }

        button:hover {
            background: linear-gradient(135deg, #0056b3, #003c80);
            transform: scale(1.05);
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
    <div class="container">
        <div class="col-lg-2"></div>
        <div class="col-lg-8">
            <h2 class="text-center">Sign Up </h2>
            <form id="myform" name="myform" method="post">

                <div class="row">
                    <div class="col-md-6">
                        <label for="fname">First Name:</label>
                        <input type="text" id="fname" name="fname">
                        <span id="firstnameError" class="error_span"></span>
                    </div>
                    <div class="col-md-6">
                        <label for="lname">Last Name:</label>
                        <input type="text" id="lname" name="lname">
                        <span id="lastnameError" class="error_span"></span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label for="userEmail">Email:</label>
                        <input type="email" id="userEmail" name="userEmail">
                        <span id="userEmailError" class="error_span"></span>
                    </div>
                    <div class="col-md-6">
                        <label for="txtPhoneNo">Phone Number:</label>
                        <input type="tel" id="txtPhoneNo" name="txtPhoneNo">
                        <span id="txtPhoneNoError" class="error_span"></span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label for="date">Date of Birth:</label>
                        <input type="date" id="date" name="date">
                        <span id="dateError" class="error_span"></span>
                    </div>
                    <div class="col-md-6">
                        <label for="address">Address:</label>
                        <textarea id="address" name="address" rows="2"></textarea>
                        <span id="addressError" class="error_span"></span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password">
                        <span id="passwordError" class="error_span"></span>
                    </div>
                    <div class="col-md-6">
                        <label for="Conpassword">Confirm Password:</label>
                        <input type="password" id="Conpassword" name="Conpassword">
                        <span id="conpasswordError" class="error_span"></span>
                    </div>
                </div>

                <button type="button" onclick="signUp()">Register</button>
            </form>
        </div>
        <div class="col-lg-2"></div>
    </div>

    <!-- Back to top button -->
    <div class="back-to-top visible" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- Dark mode toggle -->
    <div class="dark-mode-toggle" id="darkModeToggle">
        <i class="fas fa-moon"></i>
    </div>

    <!-- Image zoom container -->
    <div class="zoom-container" id="zoomContainer">
        <span class="zoom-close" id="zoomClose"><i class="fas fa-times"></i></span>
        <!-- <img id="zoomedImage" src="/placeholder.svg" alt="Zoomed product image"> -->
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

    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="java/script.js"></script>
    <link rel="stylesheet"ref="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/themes/odometer-theme-default.min.css" />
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
});    // Show/hide back to top button on scroll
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