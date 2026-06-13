<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view/css/css.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <title>Training</title>
</head>
<style>
    body {
        background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        margin-top: 65px;
    }

    .cus_title_link :hover {
        color: white;
    }

    .f_container {
        background: #ffffff;
        margin-bottom: 60px;
        margin-left: auto;
        margin-right: auto;
        margin-top: 7%;
        padding: 30px 60px;
        width: 600px;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }



    .text-center {
        margin-top: 20px;
        padding-top: -10px;
        padding-bottom: 30px;
    }

    .form-group {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .form-group label {
        width: 40%;
        text-align: left;
        font-weight: bold;
    }

    .form-group input,
    .form-group select {
        width: 55%;
    }

    .form-control {
        padding-left: 3%;
    }

    .form-control:hover {
        border-color: #007bff;
    }

    /* form btn */
    /* Button styling */
    .btn-tre {
        background: white;
        color: rgb(18, 53, 181);
        border: 1px solid #004e98;
        width: 120px;
        height: 50px;
        font-size: 18px;
        cursor: pointer;
        border-radius: 8px;
        margin: 10px;
        transition: color 0.3s ease-in-out, border-color 0.3s ease-in-out, transform 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    /* Pseudo elements for hover effect */
    .btn-tre::before,
    .btn-tre::after {
        content: "";
        position: absolute;
        width: 0;
        height: 0;
        background: #004e98;
        transition: all 0.4s ease-in-out;
        z-index: -1;
        /* Pseudo-elements below the text */
    }

    /* Top-left effect */
    .btn-tre::before {
        top: 0;
        left: 0;
    }

    /* Bottom-right effect */
    .btn-tre::after {
        bottom: 0;
        right: 0;
    }

    /* Hover Effect - Expand from both sides */
    .btn-tre:hover::before,
    .btn-tre:hover::after {
        width: 150%;
        height: 150%;
    }

    /* Hover effect with visible white text */
    .btn-tre:hover {
        color: white !important;
        border: 2px solid transparent;
        transform: scale(1.05);
    }

    /* Text visibility fix */
    .btn-tre span {
        position: relative;
        z-index: 2;
    }

    /* Active click effect */
    .btn-tre:active {
        transform: scale(0.98);
    }

    .custom-card-link:hover {
        color: white;
        text-decoration: none;
    }

    /*Responsive Design */
    /* For small screens: less than 768px (Mobile) */
    @media screen and (max-width: 768px) {
        .btn-tre {
            width: 100%;
            /* Full width on small screens */
            font-size: 16px;
            /* Smaller font */
            height: 45px;
            /* Slightly smaller height */
            margin: 5px;
            /* Less margin */
        }
    }

    /* For medium screens: between 768px and 1200px (Tablets) */
    @media screen and (min-width: 769px) and (max-width: 1200px) {
        .btn-tre {
            width: 150px;
            /* Larger width */
            font-size: 17px;
            /* Slightly smaller font */
            height: 55px;
            /* Slightly larger height */
        }
    }

    /* For large screens: 1200px+ (Desktops) */
    @media screen and (min-width: 1201px) {
        .btn-tre {
            width: 180px;
            /* Wider button */
            font-size: 18px;
            /* Standard font size */
            height: 60px;
            /* Taller button */
        }
    }
    .form-group {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        /* Allows wrapping for smaller elements */
    }

    #members_field {
        display: flex;
        flex-direction: row;
        /* Ensures label and input are side by side */
        align-items: center;
        gap: 10px;
        /* Adds spacing between label and input */
    }

    #members_field label {
        width: 40%;
        /* Matches other labels */
        text-align: left;
        font-weight: bold;
    }

    #group_members {
        width: 55%;
        /* Matches other input fields */
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        transition: border-color 0.3s ease-in-out;
    }

    #group_members:hover {
        border-color: #007bff;
    }

    .error_span {
        color: red;
        font-size: 12px;
    }

    /* ===== Responsive Styles ===== */
    @media (max-width: 768px) {
        .f_container {
            width: 90%;
            padding: 20px;
        }

        .form-group {
            flex-direction: column;
            align-items: flex-start;
        }

        .form-group label,
        .form-group input,
        .form-group select {
            width: 100%;
        }
    }
</style>

<body>

    <!-- Loading overlay -->
    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    <?php
    include 'view/header.php';
    ?>

    <div class="trening-coun">
        <h2 class="trennig-titel">Training</h2>
    </div>
    <?php if (isset($_SESSION['userEmail'])) { ?>
    <!-- form for trening -->
    <div class="body">
        <div class="f_container">
            <h2 class="text-center"> Joint Trening</h2>
            <form id="myform" name="myform" method="post">

                <!-- Event Type -->
                <div class="form-group">
                    <label>Event Type:</label><br>
                    <select class="form-control" style="margin-right:15px;" id="event_type" name="event_type">
                        <option value="">Select Event Type</option>
                        <option value="indoor">Indoor</option>
                        <option value="outdoor">Outdoor</option>
                    </select>
                    <span id="eventtypeError" class="error_span"></span><br>
                </div>

                <!-- Event Name -->
                <div class="form-group">
                    <label for="event_name">Event Name:</label>
                    <select class="form-control" id="event_name" name="event_name">
                        <option value="">Select a Sport</option>
                        <option value="Cricket">Cricket</option>
                        <option value="Football">Football</option>
                        <option value="Basketball">Basketball</option>
                        <option value="Volleyball">Volleyball</option>
                        <option value="Badminton">Badminton</option>
                        <option value="Tennis">Tennis</option>
                        <option value="Table Tennis">Table Tennis</option>
                        <option value="Kabaddi">Kabaddi</option>
                        <option value="Chess">Chess</option>
                        <option value="Athletics">Athletics</option>
                        <option value="Kho Kho">Kho Kho</option>
                        <option value="Carrom">Carrom</option>
                    </select>
                    <span id="eventnamedError" class="error_span"></span><br>
                </div>

                <!-- Event Participation -->
                <div class="form-group">
                    <label>Event Participation:</label>
                    <select class="form-control" style="margin-right:15px;" name="event_participation"
                        id="event_participation" onchange="toggleMembersField()">
                        <option value="">Event Participation</option>
                        <option value="single">Single</option>
                        <option value="group">Group</option>
                    </select>
                    <span id="eventpartisipetError" class="error_span"></span><br>
                </div>

                <!-- Group Members Field (Only appears if 'Group' selected) -->
                <div class="form-group" id="members_field" style="display: none;">
                    <label>Number of Members:</label>
                    <input type="number" name="group_members" id="group_members" min="2"
                        placeholder="Enter number of members">
                    <span id="membersError" class="error_span"></span>
                </div>

                <!-- User Name -->
                <div class="form-group">
                    <label for="user_name">Your Name:</label>
                    <input type="text" class="form-control" id="user_name" name="user_name"
                        placeholder="Enter your name">
                    <span id="nameError" class="error_span"></span><br>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label>Email:</label><br>
                    <input type="email" class="form-control" name="user_email" id="user_email"
                        placeholder="Enter your email">
                    <span id="emailError" class="error_span"></span><br>
                </div>

                <!-- Phone Number -->
                <div class="form-group">
                    <label>Phone Number:</label>
                    <input type="text" class="form-control" name="user_phone" id="user_phone"
                        placeholder="Enter your phone number">
                    <span id="phonedError" class="error_span"></span><br>
                </div>

                <!-- Gender -->
                <div class="form-group">
                    <label>Gender:</label><br>
                    <select class="form-control" style="margin-right:15px;" id="gender" name="gender">
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                    <span id="genderError" class="error_span"></span><br>
                </div>

                <!-- Event Date & Time -->
                <div class="form-group">
                    <label>Event Date & Time:</label>
                    <input type="datetime-local" class="form-control" name="event_datetime" id="event_datetime">
                    <span id="dateError" class="error_span"></span>
                </div>

                <!-- Submit Button -->
                <button type="button" class="btn-tre" onclick="treningEvent()">Submit</button>
            </form>



        </div>
        <?php }?>
    <div class="custom-card-container">
        <!-- Card 1 -->
        <div class="custom-card">
            <img fetchpriority="high" decoding="async" width="830" height="551"
                src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image01.jpg"
                class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt=""
                srcset="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image01.jpg 836w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image01-300x198.jpg 300w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image01-768x506.jpg 768w"
                sizes="(max-width: 836px) 100vw, 836px">
            <div class="custom-card-content">
                <h5>
                    <a href="body_position.php" class="cus_title_link">
                        Body Position </a>
                </h5>
                <p class="secondary-text">We shared how the basic chip shot should be. You can contact us for any
                    question you may have about...</p>
                <a href="body_position.php" class="custom-card-link">View More</a>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="custom-card">
            <img fetchpriority="high" decoding="async" width="200" height="150"
                src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image02.jpg"
                class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt=""
                srcset="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image02.jpg 836w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image02-300x198.jpg 300w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image02-768x506.jpg 768w"
                sizes="(max-width: 836px) 100vw, 836px">
            <div class="custom-card-content">
                <h5>
                    <a href="bodyrouting.php" class="cus_title_link">
                        Body Rotation </a>
                </h5>
                <p class="secondary-text">We shared how the basic chip shot should be. You can contact us for any
                    question you may have about...</p>
                <a href="bodyrouting.php" class="custom-card-link">View More</a>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="custom-card">
            <img decoding="async" width="836" height="551"
                src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image03.jpg"
                class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="Example Image" srcset="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image03.jpg 836w, 
                https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image03-300x198.jpg 300w, 
                https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image03-768x506.jpg 768w"
                sizes="(max-width: 836px) 100vw, 836px">
            <div class="custom-card-content">
                <h5>
                    <a href="Correct_Grip.php" class="cus_title_link">
                        Correct Grip </a>
                </h5>
                <p class="secondary-text">We shared how the basic chip shot should be. You can contact us for any
                    question you may have about...</p>
                <a href="Correct_Grip.php" class="custom-card-link">View More</a>
            </div>
        </div>
    </div>

    <div class="custom-card-container">
        <div class="custom-card">
            <img decoding="async" width="836" height="551"
                src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image04.jpg"
                class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="Example Image">
            <div class="custom-card-content">
                <h5>
                    <a href="Chip_Shot.php" class="cus_title_link">
                        Chip Shot </a>
                </h5>
                <p class="secondary-text">We shared how the basic chip shot should be. You can contact us for any
                    question you may have about...</p>
                <a href="Chip_Shot.php" class="custom-card-link">View More</a>
            </div>
        </div>

        <div class="custom-card">
            <img decoding="async" width="836" height="551"
                src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image05.jpg"
                class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="Example Image">
            <div class="custom-card-content">
                <h5>
                    <a href="Putt_Shot.php" class="cus_title_link">
                        Putt Shot </a>
                </h5>
                <p class="secondary-text">We shared how the basic chip shot should be. You can contact us for any
                    question you may have about...</p>
                <a href="Putt_Shot.php" class="custom-card-link">View More</a>
            </div>
        </div>

        <div class="custom-card">
            <img decoding="async" width="836" height="551"
                src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image06.jpg"
                class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="Example Image">
            <div class="custom-card-content">
                <h5>
                    <a href="Grip_Types.php" class="cus_title_link">
                        Grip Types </a>
                </h5>
                <p class="secondary-text">We shared how the basic chip shot should be. You can contact us for any
                    question you may have about...</p>
                <a href="Grip_Types.php" class="custom-card-link">View More</a>
            </div>
        </div>
    </div>


        <!-- Back to top button -->
        <div class="back-to-top" id="backToTop">
            <i class="fas fa-arrow-up"></i>
        </div>

        <!-- Dark mode toggle -->
        <!-- <div class="dark-mode-toggle" id="darkModeToggle">
        <i class="fas fa-moon"></i>
    </div> -->


    </div>
    <!-- footer -->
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
        // window.addEventListener('scroll', () => {
        //     if (window.scrollY > 300) {
        //         backToTop.classList.add('visible');
        //         document.querySelector('header').classList.add('scrolled');
        //     } else {
        //         backToTop.classList.remove('visible');
        //         document.querySelector('header').classList.remove('scrolled');
        //     }
        // });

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



    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="js/event.js"></script>
    <script src="java/script.js"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/themes/odometer-theme-default.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/odometer.min.js"></script>
    <script src="js/comman.js"></script>
</body>

</html>