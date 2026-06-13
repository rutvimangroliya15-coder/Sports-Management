<?php
session_start();
include '../api/connection.php';

// Connect to the database
$conn = connection();

// Get the event_id from the query string
$event_id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $event_id = $_POST['event_id'];
    $event_name = $_POST['event_name'];
    $ground_id = $_POST['ground_id'];
    $sport_id = $_POST['sport_id'];
    $event_from = $_POST['event_from'];
    $event_to = $_POST['event_to'];
    $participants = $_POST['parisipate_no'];

    // Prepare SQL query to update event with updated_on field
    $sql = "UPDATE event_management SET 
                event_name = ?, 
                ground_id = ?, 
                mater_sports_id = ?, 
                event_from = ?, 
                event_to = ?, 
                parisipate_no = ?, 
                updated_on = NOW()  -- Automatically sets the current date and time
            WHERE event_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siissii", $event_name, $ground_id, $sport_id, $event_from, $event_to, $participants, $event_id);

    if ($stmt->execute()) {
        // Redirect to the same page with a success status
        header("Location: edit_event.php?id=" . $event_id . "&status=success");
        exit();
    } else {
        echo "Error updating event: " . $stmt->error;
    }
}

if ($event_id) {
    // Fetch event details from the database
    $sql = "SELECT 
                e.event_id, e.event_name, e.parisipate_no, 
                e.event_from, e.event_to, 
                g.master_ground_name, g.master_ground_id, 
                s.master_sports_name, s.mater_sports_id
            FROM event_management e
            JOIN master_ground g ON e.ground_id = g.master_ground_id
            JOIN master_sports s ON e.mater_sports_id = s.mater_sports_id
            WHERE e.event_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $event = $result->fetch_assoc();
    } else {
        echo "Event not found.";
        exit;
    }
} else {
    echo "No event ID provided.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Event</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: Arial, sans-serif;
    }
    .container {
      max-width: 900px;
      background-color: #fff;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .alert {
      font-weight: 600;
    }
    .form-label {
      font-weight: 600;
    }
    .btn-primary {
      background-color: #007bff;
      border-color: #007bff;
    }
    .btn-primary:hover {
      background-color: #0056b3;
      border-color: #0056b3;
    }
    .form-control {
      border-radius: 8px;
    }
    .form-select {
      border-radius: 8px;
    }
    .mb-3 {
      margin-bottom: 1.5rem;
    }
    .form-control:focus, .form-select:focus {
      border-color: #007bff;
      box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
    }
    .page-title {
      color: #343a40;
      font-size: 2rem;
      font-weight: bold;
    }
    .form-header {
      color: #007bff;
      font-size: 1.25rem;
      font-weight: 600;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <h2 class="page-title">Edit Event Form</h2>

  <!-- Display Success Message -->
  <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <strong>Success!</strong> The event has been updated successfully.
      <script> window.open("admin/dashboard.php","_self");</script>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if ($event): ?>
    <form method="POST" action="edit_event.php?id=<?= $event['event_id'] ?>" onsubmit="return validateForm()">
      <!-- Hidden Event ID -->
      <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">

      <!-- Event ID Displayed -->
      <div class="mb-3">
        <label class="form-label">Event ID</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($event['event_id']) ?>" disabled>
      </div>

      <!-- Event Name -->
      <div class="mb-3">
        <label class="form-label">Event Name</label>
        <input type="text" name="event_name" class="form-control" value="<?= htmlspecialchars($event['event_name']) ?>">
      </div>

      <!-- Event Dates -->
      <div class="mb-3">
        <label class="form-label">Event Start Date</label>
        <input type="date" id="event_from" name="event_from" class="form-control" value="<?= htmlspecialchars($event['event_from']) ?>" min="">
      </div>

      <div class="mb-3">
        <label class="form-label">Event End Date</label>
        <input type="date" id="event_to" name="event_to" class="form-control" value="<?= htmlspecialchars($event['event_to']) ?>" min="">
      </div>

      <!-- Ground Selection -->
      <div class="mb-3">
        <label class="form-label">Ground</label>
        <select name="ground_id" class="form-select">
          <option value="<?= $event['master_ground_id'] ?>" selected><?= htmlspecialchars($event['master_ground_name']) ?></option>
          <?php
          // Fetch all grounds for dropdown
          $ground_sql = "SELECT * FROM master_ground";
          $ground_result = $conn->query($ground_sql);
          while ($ground = $ground_result->fetch_assoc()) {
            echo "<option value='{$ground['master_ground_id']}'>" . htmlspecialchars($ground['master_ground_name']) . "</option>";
          }
          ?>
        </select>
      </div>

      <!-- Sport Selection -->
      <div class="mb-3">
        <label class="form-label">Sport</label>
        <select name="sport_id" class="form-select">
          <option value="<?= $event['mater_sports_id'] ?>" selected><?= htmlspecialchars($event['master_sports_name']) ?></option>
          <?php
          // Fetch all sports for dropdown
          $sport_sql = "SELECT * FROM master_sports";
          $sport_result = $conn->query($sport_sql);
          while ($sport = $sport_result->fetch_assoc()) {
            echo "<option value='{$sport['mater_sports_id']}'>" . htmlspecialchars($sport['master_sports_name']) . "</option>";
          }
          ?>
        </select>
      </div>

      <!-- Participants -->
      <div class="mb-3">
        <label class="form-label">Participants</label>
        <input type="number" name="parisipate_no" class="form-control" value="<?= htmlspecialchars($event['parisipate_no']) ?>" min="1">
      </div>

      <button type="submit" class="btn btn-primary">Update Event</button>
    </form>
  <?php else: ?>
    <div class="alert alert-warning">Invalid Event ID.</div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Disable past and today’s dates for event_from and event_to fields
document.addEventListener('DOMContentLoaded', function() {
  var today = new Date().toISOString().split('T')[0];
  document.getElementById('event_from').setAttribute('min', today);
  document.getElementById('event_to').setAttribute('min', today);
});

function validateForm() {
  var eventName = document.forms[0]["event_name"].value;
  var eventFrom = document.forms[0]["event_from"].value;
  var eventTo = document.forms[0]["event_to"].value;
  var participants = document.forms[0]["parisipate_no"].value;

  // JavaScript validation
  if (eventName == "" || eventFrom == "" || eventTo == "" || participants == "") {
    alert("All fields must be filled out");
    return false;
  }
  
  return true;
}
</script>

</body>
</html>
