<?php
session_start();
include 'api/connection.php';

$conn = connection();

// Fetch events
$sql = "SELECT 
          e.event_id,
          e.event_name,
          g.master_ground_name,
          DATE(e.event_from) AS event_from,
          DATE(e.event_to) AS event_to,
          s.master_sports_name,
          e.parisipate_no,
          e.user_id,  
          e.teem_name, 
          e.isActive
        FROM event_management e
        JOIN master_ground g ON e.ground_id = g.master_ground_id
        JOIN master_sports s ON e.mater_sports_id = s.mater_sports_id
        WHERE e.isActive = 1";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Events</title>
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

<?php if (isset($_GET['deleted']) && $_GET['deleted'] === 'success'): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    Event deleted successfully!
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="container py-5">
  <div class="header-actions">
    <h2>Event List</h2>
    <div class="search-bar-container">
      <input type="text" id="searchInput" class="form-control" placeholder="Search events...">
      <button id="searchBtn" class="btn btn-primary">Search Event</button>
    </div>
  </div>

  <table class="table table-bordered table-hover bg-white shadow-sm" id="eventTable">
    <thead class="table-primary">
      <tr>
        <th>Event Name</th>
        <th>Ground Name</th>
        <th>Event Date</th>
        <th>Sport Name</th>
        <th>Participants</th>
        <th class="text-center">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr id="row-<?= $row['event_id'] ?>">
            <td><?= htmlspecialchars($row['event_name']) ?></td>
            <td><?= htmlspecialchars($row['master_ground_name']) ?></td>
            <td><?= htmlspecialchars($row['event_from']) ?> - <?= htmlspecialchars($row['event_to']) ?></td>
            <td><?= htmlspecialchars($row['master_sports_name']) ?></td>
            <td><?= htmlspecialchars($row['parisipate_no']) ?></td>
            <td class="table-actions">
              <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#eventModal<?= $row['event_id'] ?>">View</button>
              <a href="edit_event.php?id=<?= $row['event_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
              <button onclick="deleteEvent(<?= $row['event_id'] ?>)" class="btn btn-danger btn-sm">Delete</button>
            </td>
          </tr>

          <!-- Modal -->
          <div class="modal fade" id="eventModal<?= $row['event_id'] ?>" tabindex="-1" aria-labelledby="eventModalLabel<?= $row['event_id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Event Details: <?= htmlspecialchars($row['event_name']) ?></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <p><strong>Event ID:</strong> <?= htmlspecialchars($row['event_id']) ?></p>
                  <p><strong>User ID:</strong> <?= htmlspecialchars($row['user_id']) ?></p>
                  <p><strong>Team Name:</strong> <?= htmlspecialchars($row['teem_name']) ?: 'No team assigned' ?></p>
                  <p><strong>Ground Name:</strong> <?= htmlspecialchars($row['master_ground_name']) ?></p>
                  <p><strong>Event Date:</strong> <?= htmlspecialchars($row['event_from']) ?> - <?= htmlspecialchars($row['event_to']) ?></p>
                  <p><strong>Sport Name:</strong> <?= htmlspecialchars($row['master_sports_name']) ?></p>
                  <p><strong>Participants:</strong> <?= htmlspecialchars($row['parisipate_no']) ?></p>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="6" class="text-center text-muted">No events found.</td>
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
  const rows = document.querySelectorAll('#eventTable tbody tr');

  let found = false;

  rows.forEach(row => {
    const rowText = row.textContent.toLowerCase();
    const isVisible = rowText.includes(searchValue);
    row.style.display = isVisible ? '' : 'none';
    if (isVisible) found = true;
  });

  if (!found) {
    document.querySelector('#eventTable tbody').innerHTML = `
      <tr>
        <td colspan="6" class="text-center text-muted">No matching events found.</td>
      </tr>
    `;
  }
});

// Delete Event
function deleteEvent(eventId) {
  if (confirm('Are you sure you want to delete this event?')) {
    $.ajax({
      url: '../api/delete_event.php',
      method: 'POST',
      data: { id: eventId },
      success: function (response) {
        if (response) {
          $('#row-' + eventId).remove();
          showAlert('Event deleted successfully!', 'success');
        } else {
          showAlert('Failed to delete event.', 'danger');
        }
      },
      error: function () {
        showAlert('Error occurred while deleting the event.', 'danger');
      }
    });
  }
}

// Show Alert
function showAlert(message, type) {
  const alertBox = `
    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
      ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  `;
  $('html, body').animate({ scrollTop: 0 }, 'slow');
  $('.container').prepend(alertBox);
  setTimeout(() => $('.alert').alert('close'), 3000);
}
</script>

</body>
</html>
