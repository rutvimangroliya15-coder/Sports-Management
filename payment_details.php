<?php
// Database connection
include 'api/connection.php';

$conn = connection();

// Fetch payment details with event and user info
$sql = "SELECT p.id, p.payment_id, p.order_id, p.signature,  p.user_id, p.amount, p.currency, p.payment_status, p.created_at,
                p.description , u.email AS user_name
        FROM payment_details p
        LEFT JOIN user_master u ON p.user_id = u.user_master_id ";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Payment Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <h2 class="text-center mb-4">Payment Details</h2>

  <?php if ($result && $result->num_rows > 0): ?>
    <table class="table table-striped table-bordered table-hover">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Payment ID</th>
          <th>Order ID</th>
          <th>Description</th>
          <th>User</th>
          <th>Amount (₹)</th>
          <th>Currency</th>
          <th>Status</th>
          <th>Created At</th>
        </tr>
      </thead>
      <tbody>
        <?php 
          $count = 1;
          while($row = $result->fetch_assoc()): 
        ?>
          <tr>
            <td><?= $count++ ?></td>
            <td><?= htmlspecialchars($row['payment_id']) ?></td>
            <td><?= htmlspecialchars($row['order_id']) ?></td>
            <td><?= htmlspecialchars($row['description'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['user_name'] ?? '-') ?></td>
            <td><?= number_format($row['amount'], 2) ?></td>
            <td><?= htmlspecialchars($row['currency']) ?></td>
            <td>
              <?php if ($row['payment_status'] == 'Success'): ?>
                <span class="badge bg-success">SUCCESS</span>
              <?php else: ?>
                <span class="badge bg-danger"><?= htmlspecialchars($row['payment_status']) ?></span>
              <?php endif; ?>
            </td>
            <td><?= date("d-m-Y h:i A", strtotime($row['created_at'])) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="alert alert-warning text-center">
      No payment records found.
    </div>
  <?php endif; ?>

</div>

</body>
</html>

<?php
$conn->close();
?>
