<?php
session_start();
?>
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
    <title>Facility </title>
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

       /* General Reset */
/* General Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: #f9f9f9;
    color: #333;
}

/* Section Styling */
.section.facility--main {
    padding: 60px 20px;
    text-align: center;
}

/* Container */
.container {
    max-width: 1200px;
    margin: auto;
}

/* Row - Responsive Grid */
.section__row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

/* Cards */
.section__col {
    flex: 0 0 32%;
    max-width: 32%;
}

.cus_card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease-in-out;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
}

.cus_card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.15);
}

/* Card Image */
.facility--main__card-thumb {
    overflow: hidden;
}

.facility--main__card-thumb img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.cus_card:hover .facility--main__card-thumb img {
    transform: scale(1.1);
}

/* Card Content */
.facility--main__card-content {
    padding: 20px;
}

.facility--main__card-content h5 {
    font-size: 20px;
    margin-bottom: 10px;
}

.facility--main__card-content p {
    font-size: 14px;
    color: #666;
    margin-bottom: 15px;
}

/* View More Button */
.cus_btn_link {
    display: inline-block;
    padding: 10px 15px;
    color: #007bff;
    background: #ffffff;
    border: 2px solid #007bff;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    position: relative;
    overflow: hidden;
    transition: color 0.3s ease-in-out, border-color 0.3s ease-in-out, transform 0.3s ease-in-out;
    z-index: 1;
}

/* Pseudo-elements for Diagonal Effect */
.cus_btn_link::before,
.cus_btn_link::after {
    content: "";
    position: absolute;
    width: 0;
    height: 0;
    background: #007bff;
    transition: width 0.3s ease-in-out, height 0.3s ease-in-out;
    z-index: -1;
}

/* Top-left corner effect */
.cus_btn_link::before {
    top: 0;
    left: 0;
}

/* Bottom-right corner effect */
.cus_btn_link::after {
    bottom: 0;
    right: 0;
}

/* Hover Effects */
.cus_btn_link:hover::before,
.cus_btn_link:hover::after {
    width: 100%;
    height: 100%;
}

.cus_btn_link:hover {
    color: white;
    text-decoration: none;
    border-color: transparent;
    transform: scale(1.05);
}



/* Responsive Design */
@media (max-width: 992px) {
    .section__col {
        flex: 0 0 48%;
        max-width: 48%;
    }
}

@media (max-width: 768px) {
    .section__col {
        flex: 0 0 100%;
        max-width: 100%;
    }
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
        <h2 class="golf-h2">Facility</h2>

    </div>

    <section class="section facility--main box_area wow fadeInUp" data-wow-duration="0.4s" style="visibility: visible; animation-duration: 0.4s; animation-name: fadeInUp;">
                <div class="container">
                    <div class="row section__row justify-content-center">
                                                        <div class="col-sm-10 col-md-6 col-lg-4 col-xxl-3 section__col">
                                    <div class="cus_card facility--main__card">
                                        <div class="facility--main__card-thumb">
                                            <a href="Best_ground.php" class="cus_thumb">
                                                <img fetchpriority="high" decoding="async" width="856" height="550" src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_08.jpg" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="" srcset="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_08.jpg 856w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_08-300x193.jpg 300w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_08-768x493.jpg 768w" sizes="(max-width: 856px) 100vw, 856px">                                            </a>
                                        </div>
                                        <div class="facility--main__card-content cus_cont">
                                            <h5>
                                                <a href="Best_ground.php" class="cus_title_link">
                                                    Best Ground                                                </a>
                                            </h5>
                                            <p class="secondary-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione...</p>
                                            <a href="Best_ground.php" class="cus_btn_link facility--main__card-content__cta">
                                                View More                                                <i class="golftio-long-right-arrow"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                                            <div class="col-sm-10 col-md-6 col-lg-4 col-xxl-3 section__col">
                                    <div class="cus_card facility--main__card">
                                        <div class="facility--main__card-thumb">
                                            <a href="Locarroom.php" class="cus_thumb">
                                                <img decoding="async" width="856" height="550" src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_07.jpg" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="" srcset="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_07.jpg 856w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_07-300x193.jpg 300w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_07-768x493.jpg 768w" sizes="(max-width: 856px) 100vw, 856px">                                            </a>
                                        </div>
                                        <div class="facility--main__card-content cus_cont">
                                            <h5>
                                                <a href="Locarroom.php" class="cus_title_link">
                                                    Locker Room                                                </a>
                                            </h5>
                                            <p class="secondary-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione...</p>
                                            <a href="Locarroom.php" class="cus_btn_link facility--main__card-content__cta">
                                                View More                                                <i class="golftio-long-right-arrow"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                                            <div class="col-sm-10 col-md-6 col-lg-4 col-xxl-3 section__col">
                                    <div class="cus_card facility--main__card">
                                        <div class="facility--main__card-thumb">
                                            <a href="Restroom.php" class="cus_thumb">
                                                <img decoding="async" width="856" height="550" src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_05.jpg" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="" srcset="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_05.jpg 856w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_05-300x193.jpg 300w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_05-768x493.jpg 768w" sizes="(max-width: 856px) 100vw, 856px">                                            </a>
                                        </div>
                                        <div class="facility--main__card-content cus_cont">
                                            <h5>
                                                <a href="Restroom.php" class="cus_title_link">
                                                    Restaurant                                                </a>
                                            </h5>
                                            <p class="secondary-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione...</p>
                                            <a href="Restroom.php" class="cus_btn_link facility--main__card-content__cta">
                                                View More                                                <i class="golftio-long-right-arrow"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                                            <div class="col-sm-10 col-md-6 col-lg-4 col-xxl-3 section__col">
                                    <div class="cus_card facility--main__card">
                                        <div class="facility--main__card-thumb">
                                            <a href="swimin.php" class="cus_thumb">
                                                <img loading="lazy" decoding="async" width="856" height="550" src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_06.jpg" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="" srcset="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_06.jpg 856w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_06-300x193.jpg 300w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_06-768x493.jpg 768w" sizes="(max-width: 856px) 100vw, 856px">                                            </a>
                                        </div>
                                        <div class="facility--main__card-content cus_cont">
                                            <h5>
                                                <a href="swimin.php" class="cus_title_link">
                                                    Swimming Pool                                                </a>
                                            </h5>
                                            <p class="secondary-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione...</p>
                                            <a href="swimin.php" class="cus_btn_link facility--main__card-content__cta">
                                                View More                                                <i class="golftio-long-right-arrow"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                                            <div class="col-sm-10 col-md-6 col-lg-4 col-xxl-3 section__col">
                                    <div class="cus_card facility--main__card">
                                        <div class="facility--main__card-thumb">
                                            <a href="GOlf_Club.php" class="cus_thumb">
                                                <img loading="lazy" decoding="async" width="856" height="550" src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_04.jpg" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="" srcset="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_04.jpg 856w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_04-300x193.jpg 300w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_04-768x493.jpg 768w" sizes="(max-width: 856px) 100vw, 856px">                                            </a>
                                        </div>
                                        <div class="facility--main__card-content cus_cont">
                                            <h5>
                                                <a href="GOlf_Club.php" class="cus_title_link">
                                                    Golf Club                                                </a>
                                            </h5>
                                            <p class="secondary-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione...</p>
                                            <a href="GOlf_Club.php" class="cus_btn_link facility--main__card-content__cta">
                                                View More                                                <i class="golftio-long-right-arrow"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                                            <div class="col-sm-10 col-md-6 col-lg-4 col-xxl-3 section__col">
                                    <div class="cus_card facility--main__card">
                                        <div class="facility--main__card-thumb">
                                            <a href="Fitnes_Center.php" class="cus_thumb">
                                                <img loading="lazy" decoding="async" width="856" height="550" src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_03.jpg" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="" srcset="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_03.jpg 856w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_03-300x193.jpg 300w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_03-768x493.jpg 768w" sizes="(max-width: 856px) 100vw, 856px">                                            </a>
                                        </div>
                                        <div class="facility--main__card-content cus_cont">
                                            <h5>
                                                <a href="Fitnes_Center.php" class="cus_title_link">
                                                    Fitnes Center                                                </a>
                                            </h5>
                                            <p class="secondary-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione...</p>
                                        <a href="Fitnes_Center.php" class="cus_btn_link facility--main__card-content__cta">
                                                View More                                                <i class="golftio-long-right-arrow"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                                            <div class="col-sm-10 col-md-6 col-lg-4 col-xxl-3 section__col">
                                    <div class="cus_card facility--main__card">
                                        <div class="facility--main__card-thumb">
                                            <a href="Expert_Trainer.php" class="cus_thumb">
                                                <img loading="lazy" decoding="async" width="856" height="550" src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_02.jpg" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="" srcset="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_02.jpg 856w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_02-300x193.jpg 300w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_02-768x493.jpg 768w" sizes="(max-width: 856px) 100vw, 856px">                                            </a>
                                        </div>
                                        <div class="facility--main__card-content cus_cont">
                                            <h5>
                                                <a href="Expert_Trainer.php" class="cus_title_link">
                                                    Expert Trainer                                                </a>
                                            </h5>
                                            <p class="secondary-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione...</p>
                                            <a href="Expert_Trainer.php" class="cus_btn_link facility--main__card-content__cta">
                                                View More                                               
                                                 <i class="golftio-long-right-arrow"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                                            <div class="col-sm-10 col-md-6 col-lg-4 col-xxl-3 section__col">
                                    <div class="cus_card facility--main__card">
                                        <div class="facility--main__card-thumb">
                                            <a href="Golf_corse.php" class="cus_thumb">
                                                <img loading="lazy" decoding="async" width="856" height="550" src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_01.jpg" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="" srcset="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_01.jpg 856w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_01-300x193.jpg 300w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_01-768x493.jpg 768w" sizes="(max-width: 856px) 100vw, 856px">                                            </a>
                                        </div>
                                        <div class="facility--main__card-content cus_cont">
                                            <h5>
                                                <a href="Golf_corse.php" class="cus_title_link">
                                                    Golf Course                                                </a>
                                            </h5>
                                            <p class="secondary-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione...</p>
                                            <a href="Golf_corse.php" class="cus_btn_link facility--main__card-content__cta">
                                                View More                                                <i class="golftio-long-right-arrow"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                                                                            </div>
                </div>
            </section>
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