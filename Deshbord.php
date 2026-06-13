<?php
session_start();
include 'api/connection.php';

$conn = connection();

$eventQuery = "SELECT COUNT(*) AS total_active_events FROM event_management WHERE isActive = 1";
$eventResult = $conn->query($eventQuery);
$totalActiveEvents = ($eventResult) ? $eventResult->fetch_assoc()['total_active_events'] : 0;

// Count active users
$userQuery = "SELECT COUNT(*) AS total_active_users FROM user_master WHERE isActive = 1 AND user_type != 'Admin'";
$userResult = $conn->query($userQuery);
$totalActiveUsers = ($userResult) ? $userResult->fetch_assoc()['total_active_users'] : 0;

// Count prime users
$primeQuery = "SELECT COUNT(*) AS total_prime_users FROM user_master WHERE isActive = 1 AND user_type = 'Prime'";
$primeResult = $conn->query($primeQuery);
$totalPrimeUsers = ($primeResult) ? $primeResult->fetch_assoc()['total_prime_users'] : 0;

// Count Total Trener
$primeQuery = "SELECT COUNT(*) AS total_trener FROM trening WHERE isActive = 1";
$primeResult = $conn->query($primeQuery);
$totalTrener = ($primeResult) ? $primeResult->fetch_assoc()['total_trener'] : 0;


// Count Total Trener
$primeQuery = "SELECT COUNT(*) AS total_ground FROM master_ground WHERE isActive = 1";
$primeResult = $conn->query($primeQuery);
$totalGround = ($primeResult) ? $primeResult->fetch_assoc()['total_ground'] : 0;

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Font Awesome -->

  <style>
    body {
      background-color: #f5f6fa;
      font-family: 'Segoe UI', sans-serif;
    }

    .dashboard-container {
      padding: 40px 30px;
    }

    .admin-welcome {
      position: fixed;
      top: 15px;
      right: 30px;
      font-size: 1rem;
      color: #007bff;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .dashboard-title {
      text-align: center;
      font-size: 2rem;
      font-weight: bold;
      margin-bottom: 40px;
      color: #333;
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
      gap: 25px;
    }

    .dashboard-card {
      border-radius: 15px;
      color: #fff;
      padding: 25px;
      text-align: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s ease;
    }

    .dashboard-card:hover {
      transform: scale(1.03);
    }

    .dashboard-icon {
      font-size: 2rem;
      margin-bottom: 15px;
    }

    .dashboard-label {
      font-size: 1.1rem;
      margin-bottom: 8px;
    }

    .dashboard-number {
      font-size: 1.8rem;
      font-weight: bold;
    }
  </style>
</head>

<body>

  <?php if (isset($_SESSION['admin'])): ?>
    <div class="admin-welcome">
      <i class="fas fa-user-circle fa-lg"></i>
      <span>Welcome, <?= $_SESSION['admin']; ?></span>
    </div>
  <?php endif; ?>

  <div class="dashboard-container">
    <h2 class="dashboard-title">Dashboard</h2>

    <div class="card-grid">

      <div class="dashboard-card bg-primary">
        <div class="dashboard-icon"><i class="fas fa-calendar-alt"></i></div>
        <div class="dashboard-label">Total Events</div>
        <div class="dashboard-number"><?= $totalActiveEvents ?></div>
      </div>

      <div class="dashboard-card bg-info">
        <div class="dashboard-icon"><i class="fas fa-users"></i></div>
        <div class="dashboard-label">Total Users</div>
        <div class="dashboard-number"><?= $totalActiveUsers?></div>
      </div>

      <div class="dashboard-card bg-success">
        <div class="dashboard-icon"><i class="fas fa-star"></i></div>
        <div class="dashboard-label">Total Prime Users</div>
        <div class="dashboard-number"><?= $totalPrimeUsers ?></div>
      </div>

      <div class="dashboard-card bg-danger">
        <div class="dashboard-icon"><i class="fas fa-chalkboard-teacher"></i></div>
        <div class="dashboard-label">Total Trainers</div>
        <div class="dashboard-number"><?= $totalTrener ?></div>
      </div>

      <div class="dashboard-card bg-warning text-dark">
        <div class="dashboard-icon"><i class="fas fa-map-marker-alt"></i></div>
        <div class="dashboard-label">Total Grounds</div>
        <div class="dashboard-number"><?= $totalGround?></div>
      </div>

    </div>
  </div>

</body>

</html>
