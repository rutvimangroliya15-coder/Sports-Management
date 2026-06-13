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
    <title>Fitnes Center</title>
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
        .golf-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 40px;
    max-width: 1200px;
    margin: 5% auto;
    padding: 0 15px;
    flex-wrap: wrap;
}

.left-content {
    flex: 2;
}

.right-sidebar {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.facility__thumb img {
    width: 80%;
    height: auto;
    border-radius: 10px;
}

.facility__single {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 10px;
    margin-top: 20px;
    text-align: justify;
}

/* Search Box Styling */
.search_box {
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.search_box h5 {
    font-size: 18px;
    margin-bottom: 10px;
    font-weight: 600;
    color: #333;
}

.search_form {
    display: flex;
    align-items: center;
    border: 1px solid #ccc;
    border-radius: 30px;
    overflow: hidden;
    background-color: #f5f5f5;
    padding: 5px 10px;
}

.search_form input[type="text"] {
    flex: 1;
    border: none;
    outline: none;
    padding: 10px 15px;
    font-size: 15px;
    background: transparent;
}

.search_form button {
    background: #004e98;
    border: none;
    color: #fff;
    padding: 10px 16px;
    border-radius: 50%;
    cursor: pointer;
    transition: background 0.3s ease;
}

.search_form button:hover {
    background: #003b75;
}

.search_form i {
    font-size: 16px;
}
/* Sidebar Card Styling */
.sidebar__single {
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.side_heading {
    font-size: 18px;
    margin-bottom: 12px;
    font-weight: 600;
    color: #333;
}

/* Facility Navigation List */
.facility__nav {
    list-style: none;
    padding: 0;
    margin: 0;
}

.facility__nav li {
    margin-bottom: 10px;
}

.facility__nav a {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    font-size: 15px;
    padding: 10px 15px;
    border-radius: 8px;
    transition: all 0.3s ease;
    color: #333;
    background-color: #f7f7f7;
}

.facility__nav a i {
    color: #004e98;
    transition: color 0.3s ease;
}

.facility__nav a:hover {
    background-color: #004e98;
    color: #fff;
    text-decoration: none;
}

.facility__nav a:hover i {
    color: #fff;
}
.facility__single p{
    text-align: justify;
    font-size: 15px;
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
        <h2 class="golf-h2">Fitnes Center</h2>

    </div>
<!-- Main Content -->
<div class="golf-container">
    <!-- Left Side: Image and Content -->
    <div class="left-content">
        <div class="facility__thumb cus_thumbs">
            <img fetchpriority="high" decoding="async" width="856" height="550" src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_03.jpg" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="" srcset="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_03.jpg 856w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_03-300x193.jpg 300w, https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image_03-768x493.jpg 768w" sizes="(max-width: 856px) 100vw, 856px">
        </div>
        <div class="facility__single">
            <h2 class="text-center">Fitnes Center</h2>
            <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione eos odit nihil beatae, assumenda dignissimos? Nam repudiandae laboriosam doloremque corporis magni libero illum pariatur aperiam ab itaque maiores similique nobis officiis, perferendis sunt esse assumenda dolor fugiat. Exercitationem eaque ducimus, commodi ratione quas voluptatum cumque cupiditate repellendus excepturi explicabo voluptates fugit, earum maiores! Laudantium assumenda aliquid voluptatibus ullam inventore quas, magnam sequi itaque asperiores porro nulla minima, esse excepturi reiciendis, repudiandae fugiat cupiditate! Molestiae ex ut aut inventore doloremque nulla eius nihil facilis, autem ea quas. Facere odit omnis illum nihil est, saepe a harum doloremque reiciendis consequatur qui commodi!
            </p>
        </div>
    </div>

    <!-- Right Side: Search + Nav -->
    <div class="right-sidebar">
        <!-- <div class="search_box sidebar__single cus_card">
            <h5 class="side_heading">Search</h5>
            <hr>
            <form action="https://softivuslab.com/wp/golftio/" method="get">
                <div class="search_form">
                    <input type="text" name="s" id="supportSearch" placeholder="Search">
                    <button type="submit">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>
        </div> -->

        <nav class="sidebar__single cus_card">
            <h5 class="side_heading">All Facility</h5>
            <ul class="facility__nav">
                <li><a href="Golf_corse.php"><i class="fa-solid fa-angle-right"></i> Golf Course</a></li>
                <li><a href="Expert_Trainer.php"><i class="fa-solid fa-angle-right"></i> Expert Trainer</a></li>
                <li><a href="Fitnes_Center.php"><i class="fa-solid fa-angle-right"></i> Fitness Center</a></li>
                <li><a href="GOlf_Club.php"><i class="fa-solid fa-angle-right"></i> Golf Club</a></li>
                <li><a href="swimin.php"><i class="fa-solid fa-angle-right"></i> Swimming Pool</a></li>
                <li><a href="Restroom.php"><i class="fa-solid fa-angle-right"></i> Restaurant</a></li>
                <li><a href="Locarroom.php"><i class="fa-solid fa-angle-right"></i> Locker Room</a></li>
                <li><a href="Best_ground.php"><i class="fa-solid fa-angle-right"></i> Best Ground</a></li>
            </ul>
        </nav>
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