<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view/css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About us</title>

    <!-- CSS File -->
    <link rel="stylesheet" href="view/css/style.css">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>
<style>
    /* Back to top button */
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background-color: var(--primary-color);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: var(--transition);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        z-index: 99;
    }

    .back-to-top.visible {
        opacity: 1;
        visibility: visible;
    }

    .back-to-top:hover {
        background-color: var(--secondary-color);
        transform: translateY(-5px);
    }

    /* Loading animation */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        transition: opacity 0.5s ease, visibility 0.5s ease;
    }

    .loading-spinner {
        width: 50px;
        height: 50px;
        border: 3px solid rgba(58, 110, 165, 0.2);
        border-radius: 50%;
        border-top-color: var(--primary-color);
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    #h2-aboutus {
        color: white;
        text-align: center;
        align-items: center;
        justify-content: center;
        padding-top: 100px;
        font-size: 40px;
    }

    /* .banner--inner__breadcrumb {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 5px;
        /* Space between elements 
        font-size: 19px;
        /* Adjust as needed 
    } */

    .banner--inner__breadcrumb a {
        text-decoration: none;
        color: rgb(249, 249, 249);
        /* Link color */
    }

    .banner--inner__breadcrumb .golf,
    .banner--inner__breadcrumb .current-item {
        font-weight: bold;
    }

    .banner--inner__breadcrumb span {
        display: inline-flex;
        align-items: center;
        color: white;
    }



    /* /* .banner--inner__breadcrumb>span:last-child::after {
        content: ""; 
    } */

    /* btn */
    /* Centering the CTA Section */
    .section__content-cta {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    /* Stylish Read More Button */
    #about-cmn-button {
        display: inline-block;
        border: 1px solid #004e98;
        background: transparent;
        color: #004e98;
        font-size: 1.5rem;
        padding-top: 10px;
        padding-left: 30px;
        padding-right: 30px;
        padding-bottom: 10px;
        text-decoration: none;
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s transform ease-in-out, 0.2s background-color ease-in-out;
        position: relative;
        overflow: hidden;
        border-radius: 6px;
    }

    /* Background Effect on Hover */
    #about-cmn-button::after {
        content: "";
        position: absolute;
        /* background-color: #3a6ea5; */
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        transform: translate(-100%, 0) rotate(10deg);
        transform-origin: top left;
        transition: 0.2s transform ease-out;
        z-index: -1;
    }

    /* Hover Effects */
    #about-cmn-button:hover::after {
        transform: translate(0, 0);
    }

    #about-cmn-button:hover {
        color: white;
        border: 2px solid transparent;
        transform: scale(1.1);
    }

    .xlrpp {
        margin-top: 30px;
        font-size: 18px;
        text-align: left;
        margin-right: 200px;
    }

    .about__features {
        display: flex;
        margin-top: 20px;
        margin-top: 50px;
        flex-direction: column;
        gap: 20px;
    }

    .about__feature {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .feature-content {
        flex: 1;
        margin-right: 110px;
        font-size: 16px;
    }

    .about__experience {
        position: absolute;
        margin-right: 20px;
        margin-left: -10px;
        right: -1px;
        /* Thoda adjust karne ke liye */
        bottom: -50px;
        /* Bottom me shift kiya */
        background-color: #3a6ea5;
        padding: 30px;
        border-radius: 50%;
        /* Round shape */
        width: 250px;
        /* Size bada kiya */
        height: 250px;
        /* Size bada kiya */
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.2);
        /* Shadow thoda enhance kiya */
    }

    .counter-part {
        color: white;
        font-size: 54px;
    }

    footer {
        margin-bottom: -60px;
        margin-left: -48px;
        margin-right: 900px;
    }

    footer {
        background-color: var(--dark-gray);
        color: var(--white);
        padding-right: 200px;
        padding-left: 100px;
        margin-top: 60px;
        position: relative;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
    }

    .footer-section h3 {
        font-size: 20px;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 12px;
        font-weight: 600;
    }

    .footer-section h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 3px;
        background-color: var(--accent-color);
        border-radius: 10px;
    }

    .footer-section p {
        color: #bbb;
        margin-bottom: 20px;
        line-height: 1.7;
    }

    .footer-section ul {
        list-style: none;
    }

    .footer-section ul li {
        margin-bottom: 12px;
    }

    .footer-section ul li a {
        color: #bbb;
        text-decoration: none;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .footer-section ul li a:hover {
        color: var(--white);
        transform: translateX(5px);
    }

    .sub-title3 {
        color: #004e98;
        margin-top: -40px;
        margin-left: -570px;
        font-size: 15px;
    }

    .title3 {
        font-size: 20px;
        margin-left: -460px;
        font-size: ;
    }

    /* General Button Styling */
    .button-container1 button {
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

    .sub-title3 {
        color: #004e98;
        margin-top: -40px;
        margin-right: -90px;
        font-size: 15px;
    }

    .title3 {
        font-size: 20px;
        margin-right: -90px;
        font-size: ;
    }

    .text-container-cards p {
        font-size: 16px;
        color: #555;
        width: 150%;
        text-align: left;
        height: 150%;
        margin-right: -40%;
        margin-left: -55%;
        margin-bottom: 20px;
    }
</style>

<body>
<!-- loding  -->
    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    <?php include 'view/header.php'; ?>

    <!-- Banner Section -->
    <section class="banner--inner">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-12">
                    <div class="banner--inner__content">
                        <h2 id="h2-aboutus">About Us</h2>
                    </div>
                </div>
                <div class="col-12">
                    <div class="banner--inner__breadcrumb d-flex justify-content-start">
                        <span property="itemListElement" typeof="ListItem">
                            <!-- <a property="item" typeof="WebPage" title="Go to Golftio."
                                href="https://softivuslab.com/wp/golftio" class="home"> -->
                            <!-- <span property="name" class="golf">Golftio</span> -->
                            </a>
                            <meta property="position" content="1">
                        </span>
                        <span property="itemListElement" typeof="ListItem">
                            <!-- <span property="name" class="post post-page current-item">About Us</span> -->
                            <meta property="url" content="https://softivuslab.com/wp/golftio/about-us/">
                            <meta property="position" content="2">
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <div class="about__section">
        <div class="about__section-left">
            <h5 class="about-sub-title">About Us</h5>
            <h2 class="about-title">We Are The Best Golf Club In Your Local Area</h2>
            <p class="xlrpp">
                We offer a lot of courses of varying difficulty and beautiful scenery that golfers of all skill levels
                can enjoy.
                You will learn golf from professionals with our competent and experienced staff. You will have great fun
                with our magnificent illuminated field.
            </p>

            <!-- Features Section -->
            <div class="about__features">
                <div class="about__feature">
                    <div class="feature-icon">
                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22"
                            fill="none">
                            <path
                                d="M10.8778 20.4828C12.3416 20.4828 13.533 19.2914 13.533 17.8277C13.533 16.3639 12.3416 15.1725
                                 10.8778 15.1725C9.41405 15.1725 8.22266 16.3639 8.22266 17.8277C8.22266 19.2914 9.41405 20.4828 10.8778 20.4828ZM11.2572 
                                 16.6897C11.4665 16.6897 11.6365 16.8597 11.6365 17.069C11.6365 17.2784 11.4665 17.4484 11.2572 17.4484C11.0478 17.4484 10.8778 17.2784 10.8778 17.069C10.8778 16.8597 11.0478 16.6897 11.2572 
                                 16.6897ZM10.1192 15.9311C10.3286 15.9311 10.4985 16.101 10.4985 16.3104C10.4985 16.5198 10.3286 16.6898 10.1192 16.6898C9.90982 16.6898 9.73988 16.5198 9.73988 16.3104C9.73988 
                                 16.101 9.90982 15.9311 10.1192 15.9311ZM9.3606 17.069C9.56998 17.069 9.73993 17.2389 9.73993 17.4483C9.73993 17.6577 9.56998 17.8277 9.3606 17.8277C9.15121 17.8277 8.98127 17.6577 8.98127 17.4483C8.98127 17.2389 9.15121 17.069 9.3606 17.069Z"
                                fill="#0E7A31"></path>
                            <path
                                d="M7.46369 17.8276V0H6.70508V19.2762C7.05441 19.2178 7.39958 19.1715 7.72503 19.1343C7.55736 18.7318 7.46369 18.2903 7.46369 17.8276Z"
                                fill="#0E7A31"></path>
                            <path
                                d="M11.8724 7.0905L12.328 7.31845C12.6789 7.49367 13.0714 7.58623 13.4629 7.58623C14.1308 7.58623 14.7844 7.3154 15.2566 6.84317C16.2106 5.88922 17.465 5.25195 18.7975 5.04257L18.4095 4.65451C17.8541 4.09927 17.1156 3.79316 16.33 3.79316C15.172 3.79316 14.0659 3.24011 13.3714 2.31384L12.6583 1.36289C12.3746 0.984726 11.9228 0.758667 11.4498 0.758667C11.1505 0.758667 10.8608 0.84628 10.6119 1.01244L10.3494 1.18732C10.0267 1.40277 9.64922 1.51732 9.25932 1.51732C8.88609 1.51732 8.53143 1.4096 8.22266 1.21693V8.0157L9.37688 7.24609C10.1071 6.75822 11.0876 6.69828 11.8724 7.0905Z"
                                fill="#0E7A31"></path>
                            <path
                                d="M5.94623 17.2067L5.03323 16.1108L5.30518 17.7415L3.48335 16.8308L4.70357 18.9656H3.20117L4.38805 19.9544C4.80111 19.7288 5.35528 19.5565 5.94627 19.4238C5.94623 19.4237 5.94623 17.2067 5.94623 17.2067Z"
                                fill="#0E7A31"></path>
                            <path
                                d="M13.6176 19.8546C12.9948 20.694 11.9999 21.2414 10.8767 21.2414C9.75362 21.2414 8.75868 20.6941 8.13624 19.8546C5.51102 20.1144 4.48802 20.6553 4.42773 20.8689C4.5404 21.2547 6.85418 22 10.8768 22C14.8994 22 17.2132 21.2547 17.3258 20.8552C17.2659 20.6549 16.2425 20.1144 13.6176 19.8546Z"
                                fill="#0E7A31"></path>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h5 class="cart_title">Professional Team</h5>
                        <p class="secondary-text">Modern & latest equipment with expert coaching</p>
                    </div>
                </div>

                <div class="about__feature">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="30" viewBox="0 0 18 30" fill="none">
                            <path
                                d="M3.82263 4.49309L4.85283 4.02571L4.40788 3.33678C4.08607 2.83873 3.42163 2.69591 2.92358 3.01749C2.6368 3.20288 2.46857 3.5018 2.43835 3.8172C2.72606 3.85039 3.01056 3.94995 3.26805 4.12207L3.82263 4.49309Z"
                                fill="#0E7A31"></path>
                            <path
                                d="M0.654718 6.73338L0.612833 6.75215C0.31872 6.88582 0.188486 7.23235 0.321924 7.52646C0.454904 7.81988 0.801203 7.95126 1.096 7.81737L1.64555 7.56811L1.17428 7.25294C0.962106 7.11104 0.788156 6.9332 0.654718 6.73338V6.73338Z"
                                fill="#0E7A31"></path>
                            <path
                                d="M14.0871 1.92343L15.0527 1.48512C15.1081 1.6545 15.1862 1.8273 15.2832 1.98866C15.7398 2.74718 16.4967 3.12918 16.974 2.84194C17.4509 2.55492 17.4677 1.70714 17.0113 0.948625C16.6494 0.347581 16.0994 -0.0167988 15.649 0.00059616C15.3393 0.0214244 14.1484 0.608735 12.7417 1.24938C13.2464 1.36382 13.7055 1.59911 14.0871 1.92343V1.92343Z"
                                fill="#0E7A31"></path>
                            <path
                                d="M8.87848 4.28664C8.88626 3.76021 9.02245 3.26445 9.25842 2.8298L4.53796 4.97145L5.68237 5.7366L8.87848 4.28664Z"
                                fill="#0E7A31"></path>
                            <path
                                d="M17.5661 28.0608L12.6822 16.4963L14.0138 9.76424C14.1827 8.91028 13.6275 8.08127 12.7737 7.91235L9.89121 7.34221C9.53873 7.2724 9.19037 7.32115 8.88687 7.46031L11.4948 8.12796L7.37397 7.84209L2.81784 4.79521C2.32506 4.46562 1.65833 4.59792 1.32874 5.0907C0.999149 5.58371 1.13144 6.25021 1.62445 6.5798L6.41793 9.78552C6.57357 9.88944 6.7537 9.951 6.94023 9.96405L11.346 10.2698L7.54883 10.6969L6.33828 16.817C6.33828 16.817 6.34423 20.3828 6.33873 28.6037C6.33873 29.3746 6.96358 29.9997 7.73468 29.9997C8.50556 29.9997 9.1304 29.3746 9.1304 28.6037V17.3693L10.1016 17.5613L14.9944 29.1469C15.2953 29.8594 16.1154 30.1887 16.8234 29.8896C17.5333 29.5898 17.8661 28.7708 17.5661 28.0608V28.0608Z"
                                fill="#0E7A31"></path>
                            <path
                                d="M14.452 4.33401C14.452 5.66542 13.3726 6.74483 12.0412 6.74483C10.7098 6.74483 9.63037 5.66542 9.63037 4.33401C9.63037 3.00261 10.7098 1.92343 12.0412 1.92343C13.3726 1.92343 14.452 3.00261 14.452 4.33401Z"
                                fill="#0E7A31"></path>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h5 class="cart_title">Professional Trainings</h5>
                        <p class="secondary-text">Modern & latest equipment with expert coaching</p>
                    </div>
                </div>

                <div class="about__feature">
                    <div class="feature-icon">
                        <!-- SVG Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                            <g clip-path="url(#clip0_172_7037)">
                                <path
                                    d="M20.7007 17.1045C20.1607 16.1652 18.9614 15.8415 18.0221 16.3815L14.0569 18.661C11.4098 14.0299 11.797 14.7073 11.7575 14.6383L19.7849 0.651851L18.6511 0L10.9966 13.3147L3.34215 0L2.2083 0.651851L10.2357 14.6383C10.1962 14.7073 10.5834 14.0299 7.93632 18.661L3.97116 16.3815C3.03184 15.8414 1.83259 16.1651 1.29261 17.1045C0.752584 18.0438 1.07633 19.2431 2.01565 19.783L5.41725 21.7386C6.35657 22.2786 7.55582 21.9548 8.0958 21.0155C11.3574 15.3359 10.9648 16.0194 10.9966 15.9641C11.0284 16.0195 10.6359 15.3359 13.8975 21.0155C14.4374 21.9548 15.6367 22.2786 16.576 21.7386L19.9776 19.783C20.917 19.2431 21.2407 18.0439 20.7007 17.1045Z"
                                    fill="#0E7A31"></path>
                                <path
                                    d="M10.9212 6.39959C11.6435 6.39959 12.2291 5.81403 12.2291 5.0917C12.2291 4.36937 11.6435 3.78381 10.9212 3.78381C10.1988 3.78381 9.61328 4.36937 9.61328 5.0917C9.61328 5.81403 10.1988 6.39959 10.9212 6.39959Z"
                                    fill="#0E7A31"></path>
                            </g>
                            <defs>
                                <clipPath id="clip0_172_7037">
                                    <rect width="22" height="22" fill="white"></rect>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h5 class="cart_title">Practice Facilities</h5>
                        <p class="secondary-text">Modern & latest equipment with expert coaching</p>
                    </div>
                </div>
            </div>

            <div class="section__content-cta">
                <a href="/wp/golftio/about-us/" id="about-cmn-button">Read More</a>
            </div>
        </div>

        <div class="col-lg-6 col-xl-5 offset-xl-1 section__col">
            <div class="about__thumb wow fadeInUp" data-wow-duration="0.4s"
                style="visibility: visible; animation-duration: 0.4s; animation-name: fadeInUp;">

                <!-- Main Image -->
                <img decoding="async"
                    src="https://softivuslab.com/wp/golftio/wp-content/uploads/2024/02/about-thumb.png" alt="Image"
                    class="unset">

                <!-- Experience Counter (Right Side) -->
                <div class="about__experience">
                    <div class="counter_icon about__experience-thumb">
                        <i aria-hidden="true" class="golftio-ball"></i>
                    </div>
                    <h3 class="counter-part">
                        <span class="odometer odometer-auto-theme" data-odometer-final="30">30</span>+
                    </h3>



                    <p class="counter_text">Years of experience</p>
                </div>

            </div>
        </div>

        <!-- meet uver teem -->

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
                <button>View More</button>
            </div>
        </section>


        <!-- Back to top button -->
        <div class="back-to-top" id="backToTop">
            <i class="fas fa-arrow-up"></i>
        </div>

        <!-- Dark mode toggle
    <div class="dark-mode-toggle" id="darkModeToggle">
        <i class="fas fa-moon"></i>
    </div> -->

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



</body>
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


</html>