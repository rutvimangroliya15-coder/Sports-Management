<?php
session_start();
include 'api/connection.php';
$conn = connection();

// Fetch sports categories for dropdown
$sports_result = $conn->query("SELECT mater_sports_id, master_sports_name FROM master_sports WHERE isActive = 1");
$sports = [];
if ($sports_result && $sports_result->num_rows > 0) {
    while ($row = $sports_result->fetch_assoc()) {
        $sports[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trainer Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between mb-3">
        <h2>Trainer List</h2>
        <button class="btn btn-primary" id="createTrainerBtn" data-bs-toggle="modal" data-bs-target="#registrationModal">Create Trainer</button>
    </div>

    <!-- Success/Error Message -->
    <div id="globalMessage"></div>

    <!-- Trainer List Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover" id="trainerTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Sport Category</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="trainerList">
                    <?php
                    $result = $conn->query("
                        SELECT m.*, s.master_sports_name
                        FROM mentor_details m
                        LEFT JOIN master_sports s ON m.master_sport_id = s.mater_sports_id
                        WHERE m.isactive = 1
                    ");
                    if ($result && $result->num_rows > 0) {
                        $count = 1;
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$count}</td>
                                    <td>{$row['mentor_name']}</td>
                                    <td>{$row['mentor_email']}</td>
                                    <td>{$row['mentor_phone']}</td>
                                    <td>{$row['mentor_address']}</td>
                                    <td>{$row['master_sports_name']}</td>
                                    <td>
                                        <button class='btn btn-danger removeTrainerBtn' data-mentor-id='{$row['mentor_id']}'>Remove</button>
                                    </td>
                                  </tr>";
                            $count++;
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>No active trainers found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="registrationModal" tabindex="-1" aria-labelledby="registrationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="registrationModalLabel">Register Trainer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="modalMessage"></div>

        <form id="mentorForm">
            <div class="mb-3">
                <label for="mentor_name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="mentor_name" name="mentor_name" required>
            </div>

            <div class="mb-3">
                <label for="mentor_email" class="form-label">Email</label>
                <input type="email" class="form-control" id="mentor_email" name="mentor_email" required>
            </div>

            <div class="mb-3">
                <label for="mentor_phone" class="form-label">Phone Number</label>
                <input type="text" class="form-control" id="mentor_phone" name="mentor_phone" required>
            </div>

            <div class="mb-3">
                <label for="mentor_address" class="form-label">Address</label>
                <textarea class="form-control" id="mentor_address" name="mentor_address" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label for="master_sport_id" class="form-label">Sport Category</label>
                <select class="form-select" id="master_sport_id" name="master_sport_id" required>
                    <option value="">-- Select Sport Category --</option>
                    <?php foreach ($sports as $sport): ?>
                        <option value="<?= $sport['mater_sports_id'] ?>"><?= htmlspecialchars($sport['master_sports_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-success">Register</button>
            </div>
        </form>

      </div>
    </div>
  </div>
</div>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $("#mentorForm").on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: '../api/register_trainer.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === "success") {
                    $("#globalMessage").html('<div class="alert alert-success">Trainer added successfully!</div>');
                    $("#modalMessage").html('');
                    $("#mentorForm")[0].reset();
                    $(".btn-close").click();

                    // Add the new trainer row to the table
                    let newRow = `<tr>
                        <td>${response.data.count}</td>
                        <td>${response.data.name}</td>
                        <td>${response.data.email}</td>
                        <td>${response.data.phone}</td>
                        <td>${response.data.address}</td>
                        <td>${response.data.sport}</td>
                        <td>
                            <button class="btn btn-danger removeTrainerBtn" data-mentor-id="${response.data.id}">Remove</button>
                        </td>
                    </tr>`;
                    $("#trainerList").append(newRow);

                    // Scroll to new entry
                    $('html, body').animate({
                        scrollTop: $("#globalMessage").offset().top
                    }, 500);

                } else {
                    $("#modalMessage").html('<div class="alert alert-danger">' + response.message + '</div>');
                }
            },
            error: function() {
                $("#modalMessage").html('<div class="alert alert-danger">An error occurred. Please try again.</div>');
            }
        });
    });

    // Remove Trainer
    $(document).on('click', '.removeTrainerBtn', function() {
        var mentorId = $(this).data('mentor-id');
        
        if (confirm('Are you sure you want to remove this trainer?')) {
            $.ajax({
                url: '../api/remove_trainer.php',
                type: 'POST',
                data: { mentor_id: mentorId },
                dataType: 'json',
                success: function(response) {
                    if (response.status === "success") {
                        // Remove the row from the table
                        $('tr').find(`button[data-mentor-id="${mentorId}"]`).closest('tr').remove();
                        alert('Trainer removed successfully!');
                    } else {
                        alert('Failed to remove trainer: ' + response.message);
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        }
    });
});
</script>

</body>
</html>
