<?php
session_start();

include("api/connection.php");
$con = connection();


// Corrected query
$result = $con->query("SELECT gallery_path, gallery_name FROM master_gallery WHERE gallery_page = 'index'");

$galleryMap = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $galleryMap[$row['gallery_name']] = $row['gallery_path'];
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Slick Slider CSS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <title>Sports management</title>
    <link rel="stylesheet" href="view/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        
        .banner {
    display: flex;
    align-items: center;
    justify-content: center; /* center horizontally */
    flex-direction: column;  /* stack content vertically */
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
    padding: 60px 40px;
    border-radius: var(--border-radius);
    margin-bottom: 40px;
    box-shadow: var(--box-shadow);
    position: relative;
    overflow: hidden;
    text-align: center;
}

.banner-content {
    width: 100%;
    max-width: 700px;
    text-align: center;
    z-index: 1;
}



.banner-img {
    max-width: 45%;
    height: auto;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    transition: var(--transition);
}

.banner-img:hover {
    transform: scale(1.05);
}

/* Responsive */
@media (max-width: 992px) {
    .banner {
        flex-direction: column;
        text-align: center;
    }

    .banner-content {
        max-width: 100%;
    }

    .banner-img {
        max-width: 80%;
        margin-top: 20px;
    }
}


.banner::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.banner::after {
    content: '';
    position: absolute;
    bottom: -80px;
    left: -80px;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 50%;
}

.banner h1 {
    font-size: 42px;
    margin-bottom: 15px;
    font-weight: 700;
    position: relative;
    z-index: 1;
}

.banner p {
    font-size: 18px;
    max-width: 600px;
    position: relative;
    z-index: 1;
    opacity: 0.9;
}


        .slider-container {
            width: 80%;
            margin: auto;
            overflow: hidden;
            position: relative;
        }

        .slider {
            display: flex;
            gap: 20px;
            padding: 20px;
            width: max-content;
            animation: scrollSlider 90s linear infinite;
        }

        .slider-container:hover .slider {
            transform: translate3d(-1710px, 0px, 0px);
            transition: transform 0.5s ease-in-out;
        }

        @keyframes scrollSlider {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .facility__card {
            background: white;
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            min-width: 450px;
            flex: 0 0 auto;
        }

        .facility__card-icon i {
            font-size: 50px;
            color: #007bff;
        }

        .facility__card h5 {
            margin: 20px 0 10px;
            font-size: 22px;
        }

        .slider-buttons {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .banner-btn {
    display: inline-block;
    background-color: var(--accent-color);
    color: white;
    text-decoration: none;
    padding: 12px 25px;
    border-radius: 30px;
    margin-top: 20px;
    text-decoration: none;
    font-weight: 500;
    transition: var(--transition);
    position: relative;
    z-index: 1;
    box-shadow: 0 4px 15px rgba(255, 159, 28, 0.3);
     }

    .banner-btn:hover {
    background-color: #3448b5;
    transform: translateY(-3px);
    text-decoration: none;
    color: white;
    /* box-shadow: 0 6px 20px rgba(255, 159, 28, 0.4); */
    }
        .slider-buttons button {
            border: 1px solid #004e98;
            background: transparent;
            color: #004e98;
            font-size: 2rem;
            padding: 0.5rem 1rem;
            cursor: pointer;
            transition: 0.2s transform ease-in-out, 0.2s background-color ease-in-out;
            will-change: transform, background-color;
            position: relative;
            overflow: hidden;
        }

        .slider-buttons button::after {
            content: "";
            position: absolute;
            background-color: #3a6ea5;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            transform: translate(-100%, 0) rotate(10deg);
            transform-origin: top left;
            transition: 0.2s transform ease-out;
            z-index: -1;
        }

        .slider-buttons button:hover::after {
            transform: translate(0, 0);
        }

        .slider-buttons button:hover {
            color: indigo;
            border: 2px solid transparent;
            transform: scale(1.1);
        }

        .sub-title3 {
            color: #004e98;
            margin-top: -40px;
            margin-right: 210px;
            font-size: 15px;
        }

        .title3 {
            font-size: 20px;
            margin-right: 100px;
            font-size: ;
        }

        .text-container-cards p {
            font-size: 16px;
            color: #555;
            width: 150%;
            text-align: left;
            height: 150%;
            margin-right: -40%;
            margin-left: -40%;
            margin-bottom: 20px;
        }

        .custom-social-icons {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 10px;
        }

        .custom-social-icons a {
            width: 40px;
            height: 40px;
            background: #ffffff;
            /* White Background */
            color: #007bff;
            /* Black Icons */
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0;
            /* Square Shape */
            font-size: 16px;
            text-decoration: none;
            /* Removes underline */
            border: 2px solid #b0b0b0;
            /* Grey Border */
            transition: 0.3s;
        }

        .custom-social-icons a:hover {
            text-decoration: none;
            background: #f0f0f0;
            /* Light grey on hover */
            border-color: #888;
            /* Darker grey on hover */
        }

        .custom-social-icons i {
            margin: 0;
            /* Removes default margin */
        }

        .tab_content {
            font-size: 17px;
        }

        .about--tertiary__thumb-experience p {
            font-size: 20px;
            color: #004e98;
            margin-top: 40px;
        }

        .button-container {
            text-align: center;
            margin-bottom: -230px;
            /* Adjust spacing */
            margin-right: ;
        }

        .slider {
            margin-top: 25%;
            display: flex;
            gap: 20px;
            padding: 20px;
            width: max-content;
            white-space: nowrap;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
        }

        /* General Button Styling */
        
        .button-container .cmnn-button {
            border: 2px solid #004e98;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            width: 180px;
            /* Adjust width to fit text */
            height: 50px;
            border-radius: 5px;
            color: black;
            background: white;
            transition: color 0.3s ease-in-out, transform 0.3s ease-in-out, border-color 0.3s ease-in-out;
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            /* Removes underline */
            font-family: inherit;
            z-index: 1;
            /* Higher than background effect */
        }

        /* Background Hover Effect */
        .button-container .cmnn-button::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #004e98;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease-in-out;
            z-index: -1;
        }

        /* Expand Background Effect on Hover */
        .button-container .cmnn-button:hover::before {
            transform: scaleX(1);
        }

        /* Text Color Change on Hover */
        .button-container .cmnn-button:hover {
            color: white;
            border: 2px solid transparent;
            transform: scale(1.05);
        }

        /* last btn */
        /* General Button Styling */
        
        .button-container1 button {
            margin-top: 240px;

            border: 2px solid #004e98;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            width: 180px;
            /* Adjust width to fit text */
            height: 50px;
            border-radius: 5px;
            color: black;
            background: white;
            transition: color 0.3s ease-in-out, transform 0.3s ease-in-out, border-color 0.3s ease-in-out;
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: inherit;
            z-index: 1;
            /* Higher than background effect */
        }

        /* Background Hover Effect */
        .button-container1 button::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #004e98;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease-in-out;
            z-index: -1;
        }

        /* Expand Background Effect on Hover */
        .button-container1 button:hover::before {
            transform: scaleX(1);
        }

        /* Text Color Change on Hover */
        .button-container1 button:hover {
            color: white;
            border: 2px solid transparent;
            transform: scale(1.05);
        }

        /* about us bttn  read more*/

        .about--secondary__tabs-btn-wrapper {
    display: flex;
    /* gap: 15px; */
    margin-right: 10px;
    /* margin-bottom: 20px; */
    /* margin-left: 100px; */
}
.about--secondary__tabs-btn {
    padding: 10px 20px;
    margin-right: 20px;
    background: transparent; /* Background color removed */
    color: #004e98; /* Updated text color */
    font-size: 15px;
    text-align: center;
    font-weight: 600;
    border-radius: 5px;
    transition: all 0.3s ease-in-out;
    text-decoration: none;
    border: none; /* Remove border */
}

.about--secondary__tabs-btn:hover,
.about--secondary__tabs-btn-active {
    background: transparent; /* No background on hover */
    color: #004e98; /* Keep text color consistent */
    border: none; /* Ensure no border */
}


.about--secondary__tabs-content {
    font-size: 1rem;
    line-height: 1.6;
    color: #555;
}

        .section__content-cta {
            margin-top:80px;
    margin-bottom: 30px;
    text-align: center;
    padding-left: 110px;
}
.section__content-cta .cmnn-button {
    width: 240px;                         /* explicitly set width */
    min-width: 240px;                     /* ensure no shrinking below 240px */
    max-width: 100%;                      /* responsive on smaller screens */
    border: 2px solid #004e98;
    font-size: 16px;
    border-radius: 5px;
    margin-bottom: 10px;
    color: black;
    font-weight: 800;
    text-decoration: none;
    padding: 20px -30px;  
    padding-bottom: 30px;                 /* equal padding top and bottom */
    position: relative;
    overflow: hidden;
    transition: color 0.3s ease-in-out, transform 0.3s ease-in-out;
    display: inline-block;
    background: rgb(254, 254, 254);
    z-index: 0;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transform: translateX(-10px);
}




/* Create diagonal expanding effect from top-left and bottom-right */
.section__content-cta .cmnn-button::before,
.section__content-cta .cmnn-button::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 0%;
    background: #004e98;
    transition: width 0.3s ease-in-out, height 0.3s ease-in-out;
    z-index: -1;
}

/* Top-left corner effect */
.section__content-cta .cmnn-button::before {
   

    top: 0;
    left: 0;
}

/* Bottom-right corner effect */
.section__content-cta .cmnn-button::after {
    

    bottom: 0;
    right: 0;
}

/* On hover, both pseudo-elements expand diagonally */
.section__content-cta .cmnn-button:hover::before,
.section__content-cta .cmnn-button:hover::after {
    width: 100%;
    height: 100%;
}

/* Change text color when hovered */
.section__content-cta .cmnn-button:hover {
    color: rgb(251, 249, 249);
    border: 2px solid transparent;
    transform: scale(1.05);
}
    </style>
</head>

<body>
    <!-- Loading overlay -->
    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- <?php
    // if (isset($_SESSION['userEmail'])) {
    // echo "<p>Session active: " . $_SESSION['userEmail'] . "</p>";
    // } else {
    // echo "<p>No session found</p>";
    // }
    ?> -->
  



    <?php
    include 'view/header.php';
    ?>
    
    <main>
        <section class="banner aos-init aos-animate" data-aos="fade-up">
            
            <div class="banner-content">
                <h1  class="text-center">Welcom to Sport World</h1>
                <p>Your fitness journey starts here! Explore top-quality sportswear and accessories made to move with you — every step, every goal, every victory.</p>
                <a href="join_event.php" class="banner-btn">Joint Event<i class="fas fa-arrow-right"></i></a>
                
                <?php
                    $redirectPage = 'login_sport.php';
                    if (isset($_SESSION['userEmail'])){
                        $redirectPage = 'subscribe.php'; // Default to upgrade page
                        if (isset($_SESSION['userType']) && $_SESSION['userType'] === 'Prime') {
                            $redirectPage = 'add_training.php'; // If prime, go to new_event
                        }
                    }
                ?>
                <a href="<?php echo $redirectPage; ?>" class="banner-btn">
                    Join Trening <i class="fas fa-arrow-right"></i>
                </a>
            </div>

        </section>
<h5 class="facility underline">Facility</h5>
        <h2 class="facility-title">Our Best Facility</h2>
        <p class="xlr pp ">Experience world-class sports facilities designed for athletes and enthusiasts alike. From
            state-of-the-art golf courses to well-maintained cricket and soccer fields, we provide the perfect
            environment for sports lovers to train, compete, and enjoy</p>
        <div class="button-container">
            <a href="Facility.php" class="cmnn-button">
                <span>See All Facility</span>
            </a>
        </div>


        <!-- cards siders -->
        <div class="slider-container">
            <div class="slider">
                <div class="facility__card">
                    <div class="facility__card-icon">
                        <i class="golftio-ball">⚽</i>
                    </div>
                    <h5>Golf Course</h5>
                    <p>Lorem ipsum dolor sit amet consectetur.</p>
                </div>
                <div class="facility__card">
                    <div class="facility__card-icon">
                        <i class="golftio-shot-great-upper">🏌️</i>
                    </div>
                    <h5>Expert Trainer</h5>
                    <p>Lorem ipsum dolor sit amet consectetur.</p>
                </div>
                <div class="facility__card">
                    <div class="facility__card-icon">
                        <i class="golftio-gym">💪</i>
                    </div>
                    <h5>Fitness Center</h5>
                    <p>Lorem ipsum dolor sit amet consectetur.</p>
                </div>
                <div class="facility__card">
                    <div class="facility__card-icon">
                        <i class="golftio-flag">🏁</i>
                    </div>
                    <h5>Golf Club</h5>
                    <p>Lorem ipsum dolor sit amet consectetur.</p>
                </div>
                <div class="facility__card">
                    <div class="facility__card-icon">
                        <i class="golftio-gym">🏊</i>
                    </div>
                    <h5>Swimming Pool</h5>
                    <p>Lorem ipsum dolor sit amet consectetur.</p>
                </div>
                <div class="facility__card">
                    <div class="facility__card-icon">
                        <i class="golftio-ball">⚽</i>
                    </div>
                    <h5>Golf Course</h5>
                    <p>Lorem ipsum dolor sit amet consectetur.</p>
                </div>
                <div class="facility__card">
                    <div class="facility__card-icon">
                        <i class="golftio-shot-great-upper">🏌️</i>
                    </div>
                    <h5>Expert Trainer</h5>
                    <p>Lorem ipsum dolor sit amet consectetur.</p>
                </div>
            </div>
        </div>
        <div class="slider-buttons">
            <button>&#9665;</button>
            <button>&#9655;</button>
        </div>
        <!-- trennig -->

        <section class="container-trening py-5">
            <div class="row justify-content-center">
                <div class="col-lg-7 text-center">
                    <div class="section-header">
                        <h5 class="sub-title2 text-primary">Trainings</h5>
                        <h2 class="title2 fw-bold">Our Professional Golf Training</h2>
                        <p class="text-muted">Golftio Sports Club is a golf club with a history that goes back to the
                            20th century. From a cricket club to soccer tournaments, we offer a wide range of sports
                            experiences.</p>
                    </div>
                </div>
            </div>
            <div class="slider-wrapper">
                <div class="card-container">
                    <!-- Card 1 -->
                    <div class="card">
                        <img src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image02.jpg">
<!-- <img src="<?php echo $row['https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image01.jpg']; ?>" alt="Body_Position" width="200"> -->

                        <div class="card-content">
                            <h3 class="img3">Body Rotation</h3>
                            <p class="secondary-text">We shared how the basic chip shot should be. You can contact us
                                for any question you may have about...</p>
                            <a href="bodyrouting.php">View More</a>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="card">
                        <img src="img/body.jpg" alt="body.jpg">
                        <div class="card-content">
                            <h3 class="img3">Body Position</h3>
                            <p class="secondary-text">We shared how the basic chip shot should be. You can contact us
                                for any question you may have about...</p>
                            <a href="body_position.php">View More</a>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="card">
                        <img src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image04.jpg">
                        <div class="card-content">
                            <h3 class="img3">Chip Shot</h3>
                            <p class="secondary-text">We shared how the basic chip shot should be. You can contact us
                                for any question you may have about...</p>
                            <a href="Chip_Shot.php">View More</a>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="card">
                        <img src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image05.jpg">
                        <div class="card-content">
                            <h3 class="img3">Putt Short</h3>
                            <p class="secondary-text">We shared how the basic chip shot should be. You can contact us
                                for any question you may have about...</p>
                                 <a href="Grip_Types.php">View More</a>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="card">
                        <img src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image06.jpg">
                        <div class="card-content">
                            <!-- <a href="https://softivuslab.com/wp/golftio/trainings/grip-types/" class="cus_title_link" tabindex="0"> -->
                            <h3>Grip Types </h3>
                            <p class="secondary-text">We shared how the basic chip shot should be. You can contact us
                                for any question you may have about...</p>
                            <a href="Grip_Types.php">View More</a>
                        </div>
                    </div>

                    <!-- Extra Card 6 -->
                    <div class="card">
                        <img src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/Image03.jpg">
                        <div class="card-content">
                            <h3>Correct Grip</h3>
                            <p class="secondary-text">We shared how the basic chip shot should be. You can contact us
                                for any question you may have about...</p>
                            <a href="Correct_Grip.php">View More</a>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="slider-controls">
                    <button id="prevBtn">&#10094;</button>
                    <button id="nextBtn">&#10095;</button>
                </div>
            </div>

        </section>

        <!-- about us -->

        <section class="section about--tertiary">
            <div class="container">
                <div class="row section__row align-items-center">
                    <!-- Image and Experience Counter Section -->
                    <div class="col-lg-6 col-xl-6 col-xxl-5 section__col">
                        <div class="about--tertiary__thumb wow fadeInUp" data-wow-duration="0.4s">
                            <img decoding="async"
                                src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/about-three-thumb.png"
                                alt="Image">
                            <div class="about--tertiary__thumb-experience">
                                <h3 class="counter-part">
                                    <span class="odometer odometer-auto-theme" data-odometer-final="30">30</span>
                                    <span>+</span>
                                </h3>
                                <p class="counter_text">Years <br> of experience</p>
                            </div>
                        </div>
                    </div>
                    <!-- Content Section -->
                    <div class="col-lg-6 col-xl-6 col-xxl-6 offset-xxl-1 section__col">
                        <div class="section__content">
                            <h5 class="sub-title">About Us</h5>
                            <h2 class="title">We are here to bring golf closer to you.</h2>
                            <!-- Tabs Section -->
                            <div class="about--secondary__tabs">
                                <div class="about--secondary__tabs-btn-wrapper">
                                    <a href="#0"
                                        class="about--secondary__tabs-btn about--secondary__tabs-btn-active">Our
                                        Mission</a>
                                    <a href="#1" class="about--secondary__tabs-btn">Our Vision</a>
                                    <a href="#2" class="about--secondary__tabs-btn">Our Goal</a>
                                </div>
                                <hr>
                                <!-- Tabs Content -->
                                <div class="about--secondary__tabs-content-wrapper">
                                    <div class="about--secondary__tabs-content" id="0">
                                        <p class="tab_content">
                                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                            Lorem Ipsum has been the industry's standard dummy text ever since the
                                            1500s,
                                            when an unknown printer took a galley of type and scrambled it to make a
                                            type specimen book.
                                        </p>
                                    </div>
                                    <div class="about--secondary__tabs-content" id="1" style="display: none;">
                                        <p class="tab_content">
                                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                            Lorem Ipsum has been the industry's standard dummy text ever since the
                                            1500s,
                                            when an unknown printer took a galley of type and scrambled it to make a
                                            type specimen book.
                                        </p>
                                    </div>
                                    <div class="about--secondary__tabs-content" id="2" style="display: none;">
                                        <p class="tab_content">
                                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                            Lorem Ipsum has been the industry's standard dummy text ever since the
                                            1500s,
                                            when an unknown printer took a galley of type and scrambled it to make a
                                            type specimen book.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <!-- Call to Action -->
                            <div class="section__content-cta">
                                <a href="aboutus.php" class="cmnn-button">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ouver teem  -->

        <section class="content-section-cards">
            <!-- Card Slider -->
            <div class="slider-wrapper-cards">
                <div class="card-container-cards">
                    <div class="card-cards">
                        <img decoding="async"
                            src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/three-2.png" alt="Team">
                        <div class="card-content-teem">
                            <h5 class="team_name">Robert Fox</h5>
                            <p class="team_deg secondary-text">Golfer</p>
                            <div class="custom-social-icons">
                                <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                                <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                                <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-cards">
                        <img decoding="async"
                            src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/one-2.png" alt="Team">
                        <div class="card-content-teem">
                            <h5 class="team_name">Jerome Bell</h5>
                            <p class="team_deg secondary-text">Golfer</p>
                            <div class="custom-social-icons">
                                <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                                <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                                <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="card-cards">
                        <img decoding="async"
                            src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/two-2.png" alt="Team">
                        <div class="card-content-teem">
                            <h5 class="team_name">Jerome Bell</h5>
                            <p class="team_deg secondary-text">Golfer</p>
                            <div class="custom-social-icons">
                                <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                                <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                                <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side Content -->
            <div class="text-container-cards">
                <h5 class="sub-title3">Our Team</h5>
                <h2 class="title3">Meet Our Experts</h2>
                <p class="xlr pp section__content-text2">Our professional team will make sure that you find the right
                    course and the best trainer to receive maximum efficiency. All our trainers are professional golf
                    players with the highest...</p>
            </div>

            <!-- Move button below -->
            <div class="button-container1">
                <a href="aboutus.php"> <button>About Us</button></a>
                
            </div>
        </section>

        <!-- Newsletter section -->
        <section class="newsletter" data-aos="fade-up">
            <h2>Subscribe to Our Newsletter</h2>
            <p>Stay updated with our latest products, exclusive offers, and style tips. Join our community today!</p>
            <form class="newsletter-form">
                <input type="email" placeholder="Enter your email address" required>
                <button type="submit">Subscribe</button>
            </form>
        </section>
    </main>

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

    <!-- Back to top button -->
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

   
    <!-- Image zoom container -->
    <!-- <div class="zoom-container" id="zoomContainer">
        <span class="zoom-close" id="zoomClose"><i class="fas fa-times"></i></span>
        <img id="zoomedImage" src="/placeholder.svg" alt="Zoomed product image">
    </div> -->

    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="java/script.js"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/themes/odometer-theme-default.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/odometer.min.js"></script>
    <script src="js/comman.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">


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

</html>