<?php
include 'api/connection.php';
$conn = connection();
session_start();

if (!isset($_SESSION["userEmail"])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION["userEmail"];
$user_Id = $_SESSION["userId"];

// Get user details
$query = "SELECT * FROM user_master WHERE email = '$user_email'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);

    $query2 = "SELECT * FROM user_details WHERE user_master_id = " . $user['user_master_id'];
    $result2 = mysqli_query($conn, $query2);

    if (mysqli_num_rows($result2) > 0) {
        $user_details = mysqli_fetch_assoc($result2);
    } else {
        echo "User details not found!";
        exit();
    }
} else {
    echo "User not found!";
    exit();
}

// Get event participation history
$event_query = "SELECT em.*, g.master_ground_name as ground_name , ms.master_sports_name as sports 
                FROM join_event je
                JOIN event_management em ON je.event_id = em.event_id
                LEFT JOIN master_ground g ON em.ground_id = g.master_ground_id
                LEFT JOIN master_sports ms ON em.mater_sports_id = ms.mater_sports_id 
                WHERE je.user_id = $user_Id";
$eventsResult = mysqli_query($conn, $event_query);

// Fetch payment history for the user
$payment_query = "SELECT p.id, p.payment_id, p.order_id, p.signature, p.amount, p.payment_status, p.created_at,p.description
                  FROM payment_details p
                  WHERE p.user_id = $user_Id
                  ORDER BY p.created_at DESC";
$paymentResult = mysqli_query($conn, $payment_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; background: linear-gradient(#d9e2ec); min-height: 100vh; color: #1f2937; }
        .sidebar { width: 240px; background: linear-gradient(rgb(253, 253, 255)); color: black; position: fixed; height: 100%; top: 0; left: 0; padding-top: 40px; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1); }
        .sidebar-header { text-align: center; padding: 20px; background-color: rgba(255, 255, 255, 0.94); font-size: 22px; font-weight: 600; }
        .sidebar-nav { list-style: none; padding: 0; }
        .sidebar-nav li { padding: 12px 20px; transition: background-color 0.3s ease, transform 0.2s ease; }
        .sidebar-nav li a { display: flex; align-items: center; gap: 12px; color: black; text-decoration: none; font-size: 16px; padding: 8px 10px; border-radius: 8px; }
        .sidebar-nav li:hover { background-color: #e0e7ff; transform: translateX(4px); }
        .main-content { margin-left: 240px; padding: 40px 30px; background-color: #f9fafb; flex-grow: 1; }
        .profile-info, .event-history, .payment-history { background-color: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.06); margin-bottom: 30px; }
        .event-history table, .payment-history table { width: 100%; border-collapse: collapse; }
        .event-history th, .event-history td, .payment-history th, .payment-history td { padding: 14px 12px; text-align: left; font-size: 15px; }
        .event-history th, .payment-history th { background-color: #3b82f6; color: white; font-weight: 600; }
        .event-history tr:nth-child(even), .payment-history tr:nth-child(even) { background-color: #f3f4f6; }
        .event-history tr:hover, .payment-history tr:hover { background-color: #e0e7ff; transition: 0.3s; }
        @media (max-width: 768px) {
            .sidebar { width: 60px; }
            .main-content { margin-left: 60px; padding: 20px; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <img width="200" src="https://www.logomaker.com/api/main/images/1j+ojlxEOMkX9Wyqfhe43D6kh...6HqxZGmBjEwWJqZ1MJqk0oi1182KM8oKBudFkbghhIx0FSZJo...hTI+D9lUyU9o...jiJOIlAU3Z5yw=="" alt="Logo" style="opacity: 1;">
    </div>
    <ul class="sidebar-nav">
        <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
        <li><a href="#participation"><i class="fas fa-trophy"></i> Participation</a></li>
        <li><a href="#payment"><i class="fas fa-credit-card"></i> Payment</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
<h1>
  <!-- <i class="fas fa-user fa-2x me-1"></i> -->
  Welcome <?= htmlspecialchars($user_details['first_name'] . " " . $user_details['last_name']) ?>
</h1>


    <!-- Profile Info -->
    <section class="profile-info">
        <h4><i class="fas fa-user"></i> Profile</h4>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Full Name:</strong> <?= htmlspecialchars($user_details['first_name'] . " " . $user_details['last_name']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($user_details['phone_no']) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($user_details['address']) ?></p>
        <p><strong>Date of Birth:</strong> <?= date("d-m-Y", strtotime($user_details['dob'])) ?></p>
    </section>

    <!-- Event Participation History -->
    <section class="event-history" id="participation">
        <h3>Participation History</h3>
        <table>
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Type</th>
                    <th>Participants</th>
                    <th>Ground Name</th>
                    <th>From</th>
                    <th>To</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($eventsResult) > 0): ?>
                    <?php while ($event = mysqli_fetch_assoc($eventsResult)): ?>
                        <tr>
                            <td><?= htmlspecialchars($event['event_name']) ?></td>
                            <td><?= htmlspecialchars($event['event_type']) ?></td>
                            <td><?= htmlspecialchars($event['parisipate_no']) ?></td>
                            <td><?= htmlspecialchars($event['ground_name']) ?></td>
                            <td><?= htmlspecialchars($event['event_from']) ?></td>
                            <td><?= htmlspecialchars($event['event_to']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6">No events registered yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

    <!-- Payment History -->
    <section class="payment-history" id="payment">
        <h3>Payment Details</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Payment ID</th>
                    <th>Order ID</th>
                    <th>Description</th>
                    <th>Amount (₹)</th>
                    <th>Status</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($paymentResult && mysqli_num_rows($paymentResult) > 0): 
                    $count = 1;
                    while ($payment = mysqli_fetch_assoc($paymentResult)): ?>
                    <tr>
                        <td><?= $count++ ?></td>
                        <td><?= htmlspecialchars($payment['payment_id']) ?></td>
                        <td><?= htmlspecialchars($payment['order_id']) ?></td>
                        <td><?= htmlspecialchars($payment['description'] ?? '-') ?></td>
                        <td><?= number_format($payment['amount'], 2) ?></td>
                        <td>
                            <?php if ($payment['payment_status'] == 'Success'): ?>
                                <span style="color: green; font-weight: bold;">SUCCESS</span>
                            <?php else: ?>
                                <span style="color: red; font-weight: bold;"><?= htmlspecialchars($payment['payment_status']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= date("d-m-Y h:i A", strtotime($payment['created_at'])) ?></td>
                    </tr>
                <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7">No payment records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

</div>

</body>
</html>
