<?php
session_start();

// Include the database connection
include('../api/connection.php');
$con = connection();

// Initialize messages
$success_message = "";
$error_message = "";

// Check if ID is provided in URL
if (isset($_GET['id'])) {
    $ground_id = $_GET['id'];

    // Fetch ground details
    $sql = "SELECT * FROM master_ground WHERE master_ground_id = $ground_id";
    $result = mysqli_query($con, $sql);
    $ground = mysqli_fetch_assoc($result);

    if (!$ground) {
        $error_message = "Ground not found!";
    }
} else {
    $error_message = "Invalid ground ID!";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ground_name = $_POST['master_ground_name'];
    $location = $_POST['master_ground_location'];
    $type = $_POST['master_ground_type'];

    // Validate form inputs
    if (!empty($ground_name) && !empty($location) && !empty($type)) {
        $update_sql = "UPDATE master_ground SET 
                        master_ground_name = '$ground_name', 
                        master_ground_location = '$location', 
                        master_ground_type = '$type' 
                        WHERE master_ground_id = $ground_id";

        if (mysqli_query($con, $update_sql)) {
            $success_message = "Ground updated successfully!";  // Removed the close button part

            // Refresh ground data after update
            $sql = "SELECT * FROM master_ground WHERE master_ground_id = $ground_id";
            $result = mysqli_query($con, $sql);
            $ground = mysqli_fetch_assoc($result);
        } else {
            $error_message = "Error updating ground!";
        }
    } else {
        $error_message = "Please fill all the fields!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Ground</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .form-card {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .form-card h2 {
      font-weight: bold;
      margin-bottom: 25px;
      color: #333;
    }
    .btn-primary {
      background-color: #0d6efd;
      border: none;
    }
    .btn-primary:hover {
      background-color: #084298;
    }
    .btn-secondary:hover {
      background-color: #6c757d;
    }
    .alert {
      position: relative;
      padding-right: 35px;
    }
    .alert .close {
      position: absolute;
      top: 0;
      right: 10px;
      font-size: 24px;
      cursor: pointer;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="form-card">
    <h2>Edit Ground</h2>

    <!-- Show success or error message -->
    <?php if (!empty($success_message)): ?>
      <div class="alert alert-success">
        <?= htmlspecialchars($success_message) ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($error_message)): ?>
      <div class="alert alert-danger">
        <?= htmlspecialchars($error_message) ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($ground)): ?>
    <!-- Ground edit form -->
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Ground ID</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($ground['master_ground_id']) ?>" readonly>
      </div>
      <div class="mb-3">
        <label for="master_ground_name" class="form-label">Ground Name</label>
        <input type="text" class="form-control" id="master_ground_name" name="master_ground_name" value="<?= htmlspecialchars($ground['master_ground_name']) ?>" required>
      </div>
      <div class="mb-3">
        <label for="master_ground_location" class="form-label">Location</label>
        <input type="text" class="form-control" id="master_ground_location" name="master_ground_location" value="<?= htmlspecialchars($ground['master_ground_location']) ?>" required>
      </div>
      <div class="mb-3">
        <label for="master_ground_type" class="form-label">Type</label>
        <input type="text" class="form-control" id="master_ground_type" name="master_ground_type" value="<?= htmlspecialchars($ground['master_ground_type']) ?>" required>
      </div>
      <button type="submit" class="btn btn-primary">Update Ground</button>
      <a href="dashboard.php" class="btn btn-secondary ms-2">Back</a>
    </form>
    <?php endif; ?>
  </div>
</div>

<script>
  // Close button functionality for success message
  document.querySelectorAll('.alert .close').forEach(function(closeButton) {
    closeButton.addEventListener('click', function() {
      this.parentElement.style.display = 'none';
    });
  });
</script>

</body>
</html>
