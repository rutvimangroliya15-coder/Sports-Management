<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Sports Management Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap and Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    body {
      margin: 0;
      padding: 0;
    }

    .header-bar {
      height: 60px;
      background-color: #ffffff;
      padding: 0 20px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      position: fixed;
      top: 0;
      left: 280px;
      right: 0;
      z-index: 1000;
      display: flex;
      justify-content: flex-end;
      align-items: center;
    }

    .profile-dropdown {
      position: relative;
      display: inline-block;
    }

    .profile-image {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      cursor: pointer;
    }

    .dropdown-menu {
      position: absolute;
      top: 50px;
      right: 0;
      background-color: #fff;
      border-radius: 6px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
      display: none;
      min-width: 160px;
      z-index: 9999;
    }

    .dropdown-menu a {
      padding: 10px 15px;
      display: block;
      color: #333;
      text-decoration: none;
    }

    .dropdown-menu a:hover {
      background-color: #f1f1f1;
    }

    .sidebar-container {
      width: 280px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      background-color: rgb(237, 244, 246);
      padding: 20px;
      padding-top: 70px;
      overflow-y: auto;
      box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
    }

    .sidebar-nav {
      list-style-type: none;
      padding: 0;
    }

    .sidebar-nav a {
      color: black;
      text-decoration: none;
      padding: 10px;
      display: flex;
      align-items: center;
      border-radius: 4px;
      transition: all 0.3s;
    }

    .sidebar-nav a:hover,
    .sidebar-nav a.active {
      background-color: rgb(172, 214, 255);
    }

    .main-content {
      margin-left: 280px;
      padding: 90px 30px 30px 30px;
    }

    .collapse a {
      padding-left: 25px !important;
      font-size: 0.95rem;
    }
  </style>

  <script>
    $(document).ready(function () {
      // Sidebar dynamic content loader
      $(".sidebar-nav a[data-page]").click(function (e) {
        e.preventDefault();
        $(".sidebar-nav a").removeClass("active");
        $(this).addClass("active");

        let page = $(this).data("page");
        if (page) {
          $("#main-content").load(page + ".php");
        }
      });

      // Load default page
      $("#main-content").load("../Deshbord.php");

      // Profile dropdown toggle
      $(".profile-image").click(function () {
        $(".dropdown-menu").toggle();
      });

      // Close dropdown if clicked outside
      $(document).click(function (e) {
        if (!$(e.target).closest('.profile-dropdown').length) {
          $(".dropdown-menu").hide();
        }
      });
    });
  </script>
</head>

<body>

  <?php if ($_SESSION["userRole"] == "ADMIN") : ?>
    <div class="header-bar">
      <div class="profile-dropdown me-4">
        <img src="https://www.w3schools.com/howto/img_avatar.png" class="profile-image" alt="Profile">
        <div class="dropdown-menu">
          <a href="#">My Profile</a>
          <a href="../logout.php">Logout</a>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <div class="sidebar-container">
    <img width="200"
      src="https://www.logomaker.com/api/main/images/1j+ojlxEOMkX9Wyqfhe43D6kh...6HqxZGmBjEwWJqZ1MJqk0oi1182KM8oKBudFkbghhIx0FSZJo...hTI+D9lUyU9o...jiJOIlAU3Z5yw=="
      style="opacity: 1;">
    <ul class="sidebar-nav mt-4">
      <li><a href="#" data-page="../Deshbord"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>

      <li>
        <a href="#eventSubmenu" data-bs-toggle="collapse" aria-expanded="false">
          <i class="fas fa-calendar-check me-2"></i>Event Management <i class="fas fa-caret-down ms-auto"></i>
        </a>
        <ul class="collapse list-unstyled ps-3" id="eventSubmenu">
          <li><a href="#" data-page="../view_event">View All Events</a></li>
          <li><a href="#" data-page="../new_event">Create Event</a></li>
        </ul>
      </li>

      <li>
        <a href="#groundSubmenu" data-bs-toggle="collapse" aria-expanded="false">
          <i class="fas fa-map-marker-alt me-2"></i>Ground Management <i class="fas fa-caret-down ms-auto"></i>
        </a>
        <ul class="collapse list-unstyled ps-3" id="groundSubmenu">
          <li><a href="#" data-page="../view_ground">View All Grounds</a></li>
          <li><a href="#" data-page="../create_ground_form">Create Ground</a></li>
        </ul>
      </li>

      <li><a href="#" data-page="user_management"><i class="fas fa-users me-2"></i>User Management</a></li>
      <li><a href="#" data-page="../register_mentor"><i class="fas fa-chalkboard-teacher me-2"></i>Manage Trainer</a></li>
      <li><a href="#" data-page="../view_training"><i class="fas fa-dumbbell me-2"></i>Manage Training</a></li>
      <!-- <li><a href="#" data-page="feedback"><i class="fas fa-comment-dots me-2"></i>Feedback</a></li> -->
      <li><a href="#" data-page="../payment_details"><i class="fas fa-university me-2"></i>Payment</a></li>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
    </ul>
  </div>

  <div class="main-content" id="main-content">
    <!-- Dynamic content loads here -->
  </div>

</body>

</html>
