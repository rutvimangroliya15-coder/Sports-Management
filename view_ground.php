<?php
session_start();
include 'api/connection.php';
$conn = connection();

// Fetch ground list
$sql = "SELECT 
          master_ground_id,
          master_ground_name,
          master_ground_location,
          master_ground_type,
          created_on,
          updated_on
        FROM master_ground
        WHERE isActive = 1";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Grounds</title>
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
    .search-bar-container {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
    }
    #searchInput {
      width: 250px;
    }
  </style>
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="header-actions">
    <h2>Ground List</h2>
    <div class="search-bar-container">
      <input type="text" id="searchInput" class="form-control" placeholder="Search grounds...">
      <button id="searchBtn" class="btn btn-primary">Search</button>
    </div>
  </div>

  <?php
    if (isset($_GET['message'])) {
        echo '<div class="alert alert-info">' . htmlspecialchars($_GET['message']) . '</div>';
    }
  ?>

  <table class="table table-bordered table-hover bg-white shadow-sm" id="groundTable">
    <thead class="table-primary">
      <tr>
        <th>Ground Name</th>
        <th>Location</th>
        <th>Type</th>
        <th>Created On</th>
        <th>Updated On</th>
        <th class="text-center">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php 
        if ($result && $result->num_rows > 0): 
          while ($row = $result->fetch_assoc()): 
      ?>
        <tr id="row-<?= $row['master_ground_id'] ?>">
          <td><?= htmlspecialchars($row['master_ground_name']) ?></td>
          <td><?= htmlspecialchars($row['master_ground_location']) ?></td>
          <td><?= htmlspecialchars($row['master_ground_type']) ?></td>
          <td><?= htmlspecialchars($row['created_on']) ?></td>
          <td><?= htmlspecialchars($row['updated_on']) ?></td>
          <td class="table-actions">
            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#groundModal<?= $row['master_ground_id'] ?>">View</button>
            <a href="edit_ground.php?id=<?= $row['master_ground_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="#" class="btn btn-danger btn-sm deleteBtn">Delete</a>
          </td>
        </tr>

        <!-- Modal for Viewing Ground Details -->
        <div class="modal fade" id="groundModal<?= $row['master_ground_id'] ?>" tabindex="-1" aria-labelledby="groundModalLabel<?= $row['master_ground_id'] ?>" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="groundModalLabel<?= $row['master_ground_id'] ?>">Ground Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <p><strong>Ground ID:</strong> <?= htmlspecialchars($row['master_ground_id']) ?></p>
                <p><strong>Name:</strong> <?= htmlspecialchars($row['master_ground_name']) ?></p>
                <p><strong>Location:</strong> <?= htmlspecialchars($row['master_ground_location']) ?></p>
                <p><strong>Type:</strong> <?= htmlspecialchars($row['master_ground_type']) ?></p>
                <p><strong>Created On:</strong> <?= htmlspecialchars($row['created_on']) ?></p>
                <p><strong>Updated On:</strong> <?= htmlspecialchars($row['updated_on']) ?></p>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; else: ?>
        <tr>
          <td colspan="6" class="text-center text-muted">No grounds found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Search Functionality on Button Click
document.getElementById('searchBtn').addEventListener('click', function () {
  const searchValue = document.getElementById('searchInput').value.toLowerCase().trim();
  const rows = document.querySelectorAll('#groundTable tbody tr');

  let found = false;

  rows.forEach(row => {
    const rowText = row.textContent.toLowerCase();
    const isVisible = rowText.includes(searchValue);
    row.style.display = isVisible ? '' : 'none';
    if (isVisible) found = true;
  });

  if (!found) {
    document.querySelector('#groundTable tbody').innerHTML = `
      <tr>
        <td colspan="6" class="text-center text-muted">No matching grounds found.</td>
      </tr>
    `;
  }
});

// Delete functionality (can be connected to backend delete logic)
document.querySelectorAll('.deleteBtn').forEach(button => {
  button.addEventListener('click', function () {
    if (confirm('Are you sure you want to delete this ground?')) {
      const row = this.closest('tr');
      row.remove();  // Remove the row from the table
      alert('Ground deleted successfully!');  // Alert or further backend deletion logic
    }
  });
});
</script>

</body>
</html>
