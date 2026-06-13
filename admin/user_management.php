<?php
session_start();
include '../api/connection.php';
$con = connection();

$selected_user = null;

// If "View" button is clicked (via GET)
if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);
    $sql = "SELECT 
        um.user_master_id,
        um.email,
        um.user_rool,
        um.created_on AS um_created_on,
        um.updeted_on AS um_updated_on,
        um.isActive AS um_isActive,
        ud.first_name,
        ud.last_name,
        ud.phone_no,
        ud.dob,
        ud.address,
        ud.created_on AS ud_created_on,
        ud.udeted_on AS ud_updated_on,
        ud.isActive AS ud_isActive
    FROM user_master um
    LEFT JOIN user_details ud ON um.user_master_id = ud.user_master_id
    WHERE um.user_master_id = $user_id";
    $res = $con->query($sql);
    if ($res && $res->num_rows > 0) {
        $selected_user = $res->fetch_assoc();
    }
}

// Fetch all active users for listing
$sql = "SELECT 
    um.user_master_id,
    um.email,
    um.user_rool,
    um.created_on AS um_created_on,
    um.updeted_on AS um_updated_on,
    um.isActive AS um_isActive,
    ud.first_name,
    ud.last_name,
    ud.phone_no,
    ud.dob,
    ud.address,
    ud.created_on AS ud_created_on,
    ud.udeted_on AS ud_updated_on,
    ud.isActive AS ud_isActive
FROM user_master um
LEFT JOIN user_details ud ON um.user_master_id = ud.user_master_id
WHERE um.isActive = 1";

$result = $con->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>User List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .table-actions {
      display: flex;
      gap: 5px;
      justify-content: center;
    }
    .header-actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
    }
  </style>
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="header-actions">
    <h2>User List</h2>
  </div>

  <?php
    if (isset($_GET['message'])) {
        echo '<div class="alert alert-info">' . htmlspecialchars($_GET['message']) . '</div>';
    }
  ?>

  <table class="table table-bordered table-hover bg-white shadow-sm" id="userTable">
    <thead class="table-primary">
      <tr>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Phone Number</th>
        <th>Date of Birth</th>
        <th>Address</th>
        <th>Created On</th>
        <th>Updated On</th>
        <th class="text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php 
        if ($result && $result->num_rows > 0): 
          while ($row = $result->fetch_assoc()): 
      ?>
        <tr>
          <td><?= htmlspecialchars($row['first_name']) ?></td>
          <td><?= htmlspecialchars($row['last_name']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['phone_no']) ?></td>
          <td><?= htmlspecialchars($row['dob']) ?></td>
          <td><?= htmlspecialchars($row['address']) ?></td>
          <td><?= htmlspecialchars($row['um_created_on']) ?></td>
          <td><?= htmlspecialchars($row['um_updated_on']) ?></td>
          <td class="table-actions">
            <!-- View Button that triggers the modal -->
            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?= $row['user_master_id'] ?>">View</button>
            <a href="delete_user.php?id=<?= $row['user_master_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
          </td>
        </tr>

        <!-- Modal Code for Each User -->
        <div class="modal fade" id="viewModal<?= $row['user_master_id'] ?>" tabindex="-1" aria-labelledby="viewModalLabel<?= $row['user_master_id'] ?>" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="viewModalLabel<?= $row['user_master_id'] ?>">User Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <p><strong>User ID:</strong> <?= htmlspecialchars($row['user_master_id']) ?></p> <!-- Added User ID -->
                <p><strong>First Name:</strong> <?= htmlspecialchars($row['first_name']) ?></p>
                <p><strong>Last Name:</strong> <?= htmlspecialchars($row['last_name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone_no']) ?></p>
                <p><strong>DOB:</strong> <?= htmlspecialchars($row['dob']) ?></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($row['address']) ?></p>
                <p><strong>Role:</strong> <?= htmlspecialchars($row['user_rool']) ?></p>
                <p><strong>Created:</strong> <?= htmlspecialchars($row['um_created_on']) ?></p>
                <p><strong>Updated:</strong> <?= htmlspecialchars($row['um_updated_on']) ?></p>
              </div>
              <div class="modal-footer">
                <a href="#" data-bs-dismiss="modal" class="btn btn-secondary">Close</a>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; else: ?>
        <tr>
          <td colspan="9" class="text-center text-muted">No active users found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
