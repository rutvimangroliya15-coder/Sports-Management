<?php
//  echo '<script>console.log("user is '. $_SESSION["userRole"] .'");</script>';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>heder</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .navbar-inverse {
            background-color: #ecf0f1;
            border: none;
            border-radius: 0;
        }

        .navbar-inverse .navbar-brand {
            color: rgb(37, 112, 163);
            font-size: 22px;
        }

        img {
            margin-left: 50px;
        }

        .navbar-nav {
            margin-left: 210px;
            margin-top: 30px;
            gap: 20px;
        }

        .navbar-inverse .navbar-nav>li>a {
            position: relative;
            font-size: 16px;
            display: inline-block;
            color: black;
        }

        .navbar-inverse .navbar-nav>li>a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -3px;
            width: 0;
            height: 2px;
            background-color: #004e98;
            transition: width 0.3s ease-in-out;
        }

        .navbar-inverse .navbar-nav>li>a:hover::after {
            width: 100%;
        }

        .navbar-inverse .navbar-nav>li>a:focus,
        .navbar-inverse .navbar-nav>li>a:active {
            color: rgb(37, 112, 163) !important;
            background-color: transparent !important;
            outline: none !important;
        }

        .navbar-inverse .navbar-nav>li.dropdown.open>a,
        .navbar-inverse .navbar-nav>li.dropdown.open>a:focus,
        .navbar-inverse .navbar-nav>li.dropdown.open>a:hover {
            background-color: transparent !important;
            color: hsl(210, 29%, 24.3%) !important;
        }

        .navbar-inverse .navbar-nav>li>a:hover {
            color: #004e98;
        }

        .mega-dropdown {
            position: static !important;
        }

        .mega-dropdown-menu {
            width: 700px;
            padding: 15px;
            background-color: #ecf0f1;
            border-radius: 5px;
            right: 0;
            left: auto;
        }

        .dropdown-header {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .mega-dropdown-menu ul li a {
            font-size: 16px;
            color: #333;
            padding: 5px 0;
            display: block;
            transition: color 0.3s ease-in-out;
        }

        .mega-dropdown-menu ul li a:hover {
            color: #004e98;
            text-decoration: underline;
        }

        .mega-dropdown:hover .mega-dropdown-menu,
        .mega-dropdown.open .mega-dropdown-menu {
            display: block;
        }

        @media (max-width: 768px) {
        .navbar-nav {
            margin-left: 0;
            margin-top: 0;
        }

        .mega-dropdown-menu {
            width: 100% !important;
        }

        .navbar-inverse .navbar-nav>li {
            width: 100%;
        }

        .mega-dropdown-menu.row {
            display: block;
        }

        .mega-dropdown-menu ul {
            padding-left: 0;
        }

        .mega-dropdown-menu li.col-sm-4 {
            width: 100%;
        }

        img {
            margin-left: 0;
            width: 150px;
        }
    }
    </style>
</head>

<body>
    <nav class="navbar navbar-inverse">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <img width="200" src="https://www.logomaker.com/api/main/images/1j+ojlxEOMkX9Wyqfhe43D6kh...6HqxZGmBjEwWJqZ1MJqk0oi1182KM8oKBudFkbghhIx0FSZJo...hTI+D9lUyU9o...jiJOIlAU3Z5yw==" style="opacity: 1;">
            </div>
            <div class="collapse navbar-collapse" id="myNavbar">
                <ul class="nav navbar-nav">
                    <li><a href="index.php">Home</a></li>
                    <li class="dropdown mega-dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">Event<span class="caret"></span></a>
                        <ul class="dropdown-menu mega-dropdown-menu row">
                            <li class="col-sm-4">
                                <ul>
                                    <li class="dropdown-header">Cricket</li>
                                    <li><a href="#">Tournaments</a></li>
                                    <li><a href="#">Local Matches</a></li>
                                    <li><a href="#">Training Camps</a></li>
                                </ul>
                            </li>
                            <li class="col-sm-4">
                                <ul>
                                    <li class="dropdown-header">Football</li>
                                    <li><a href="#">Leagues</a></li>
                                    <li><a href="#">Friendly Matches</a></li>
                                    <li><a href="#">Workshops</a></li>
                                </ul>
                            </li>
                            <li class="col-sm-4">
                                <ul>
                                    <li class="dropdown-header">Other Sports</li>
                                    <li><a href="#">Basketball</a></li>
                                    <li><a href="#">Badminton</a></li>
                                    <li><a href="#">Tennis</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li><a href="contectus.php">Contact Us</a></li>
                    <li><a href="Facility.php">Facility</a></li>
                    <li><a href="Trening.php">Training</a></li>
                </ul>

                <!--  Navbar right with session logic -->
                <ul class="nav navbar-nav navbar-right">
                    <?php if (isset($_SESSION['userEmail'])) { ?>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <span class="glyphicon glyphicon-user"></span> <?php echo $_SESSION['userEmail']; ?> <b class="caret"></b>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a href="profile.php">My Profile</a></li>
                                <?php if ($_SESSION["userRole"] == "ADMIN") { ?>
                                    <li><a href="admin/dashboard.php">Admin Penal</a></li>
                                <?php } ?>   
                                <li><a href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php } else { ?>
                        <li><a href="register.php"><span class="glyphicon glyphicon-user"></span> Sign Up</a></li>
                        <li><a href="login_sport.php"><span class="glyphicon glyphicon-log-in"></span> Login</a></li>
                    <?php } ?>
                </ul>

            </div>
        </div>
    </nav>
</body>

</html>
