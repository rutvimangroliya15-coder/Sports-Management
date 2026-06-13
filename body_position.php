<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <link rel="stylesheet" href="view/css/css.css">
    <title>Body Position </title>
    <style>
        .golf-class {
            background-color: #004e98;
            height: 300px;
            margin-top: -20px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            width: 100%;
        }

        /* Container Layout */
        .golf-container {
            max-width: 1200px;
            margin: auto;
            display: flex;
            margin-top: 5%;
            gap: 30px;
        }

        /* Sidebar Styling */
        .sidebar {
            background: #f8f9fa;

            display: contents;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            flex: 1;
            transition: all 0.3s;
        }

        .sidebar:hover {
            transform: translateX(-5px);
        }

        .side_heading {
            font-size: 22px;
            color: #004e98;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .sidebar__tab ul {
            list-style: none;
            padding: 0;
        }

        .sidebar__tab ul li {
            margin-bottom: 12px;
        }

        .sidebar__tab ul li a {
            display: flex;
            align-items: center;
            color: #333;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s;
            padding: 10px 15px;
            border-radius: 5px;
        }

        .sidebar__tab ul li a:hover {
            background: #004e98;
            color: #fff;
            transform: translateX(5px);
        }

        .sidebar__tab ul li a i {
            margin-right: 10px;
        }

        /* Main Content Section */
        .main-content {
            flex: 2;
            margin-left: 60px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 10px 10px 10px;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }

       
        .details-thumb img {
            width: 100%;
            max-width: 100%;
            height: auto;
            padding-right: 100px;
            border-radius: 5px;
            border-top-left-radius: 5px;
            border-top-right-radius: 5px;
            border-bottom-right-radius: 5px;
            border-bottom-left-radius: 5px;
            transition: transform 0.3s;
        }

        .training__details-thumb img:hover {
            transform: scale(1.05);
        }

        /* Content Below the Image */
        .training__details-content {
            margin-top: 20px;
        }

        .det_title {
            font-size: 28px;
            color: #004e98;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .training__details-content p {
            font-size: 20px;
            text-align: left;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .social {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social a {
            text-decoration: none;
            color: #fff;
            background: #004e98;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            transition: all 0.3s;
        }

        .social a:hover {
            background: #007bff;
            transform: scale(1.1);
            text-decoration: none;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .golf-container {
                flex-direction: column;
            }

            .sidebar,
            .main-content {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                padding: 15px;
            }

            .main-content {
                padding: 20px;
            }

            .det_title {
                font-size: 22px;
            }

            .training__details-content p {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>


    <!-- Loading overlay -->
    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    <?php
    include 'view/header.php';
    ?>

    <div class="golf-class">
        <h2 class="golf-h2">Body Position</h2>

    </div>

    <div class="golf-container">

        <!-- Sidebar on the left -->
        <div class="sidebar">
            <div class="sidebar__single">
                <h5 class="side_heading">Training Position</h5>
                <div class="sidebar__tab">
                    <ul>
                        <li><a href="body_position.php"><i class="fa-solid fa-angle-right"></i> Body Position</a></li>
                        <li><a href="bodyrouting.php"><i class="fa-solid fa-angle-right"></i> Body Rotation</a></li>
                        <li><a href="Correct_Grip.php"><i class="fa-solid fa-angle-right"></i> Correct Grip</a></li>
                        <li><a href="Chip_Shot.php"><i class="fa-solid fa-angle-right"></i> Chip Shot</a></li>
                        <li><a href="Putt_Shot.php"><i class="fa-solid fa-angle-right"></i> Putt Shot</a></li>
                        <li><a href="Grip_Types.php"><i class="fa-solid fa-angle-right"></i> Grip Types</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main content on the right -->
        <div class="main-content">

            <!-- Image at the top -->
            <div class="details-thumb">
            <img  src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image01.jpg">
            </div>

            <!-- Content below the image -->
            <div class="training__details-content">
                <h2 class="det_title">Body Position</h2>
                <p>
                We shared how the basic chip shot should be. You can contact us for any question you may have about this course. 
                A chip is a low shot that is played along the ground and spends little time in the air. Chip shots are generally
                 hit close to the green where the golfer does not need to carry the ball very far in the air and just wants to 
                 get the ball started and let it roll out towards the hole like a putt.
                At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium 
                voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecat
                i cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum
                 fuga. Et harum quidem rerum facilis est et expedita distinctio.
                </p>
                <p>
                    At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum
                    deleniti
                    atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident,
                    similique
                    sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga.
                </p>

                <hr class="cus_border">

                <!-- Social Media Icons -->
                <div class="social">
                    <a href="https://www.facebook.com"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://www.twitter.com"><i class="fa-brands fa-twitter"></i></a>
                    <a href="https://www.instagram.com" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.linkedin.com"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>

        </div>

         <!-- Back to top button -->
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>


    </div>
    <!-- footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-section" data-aos="fade-up" data-aos-delay="100">
                <h3>About Us</h3>
                <p>HimanshuShop offers premium products designed with quality and elegance in mind for discerning
                    customers around the world.</p>
                <div class="social-icons">
                    <a href="https://facebook.com" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.linkedin.com" class="social-icon"><i class="fab fa-pinterest"></i></a>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

    //next-prev btn

   
    // Toggle mobile menu
    // mobileMenuBtn.addEventListener('click', () => {
    //     navLinks.classList.toggle('active');
    //     const icon = mobileMenuBtn.querySelector('i');
    //     if (navLinks.classList.contains('active')) {
    //         icon.classList.remove('fa-bars');
    //         icon.classList.add('fa-times');
    //     } else {
    //         icon.classList.remove('fa-times');
    //         icon.classList.add('fa-bars');
    //     }
    // });



</script>

</body>

</html>