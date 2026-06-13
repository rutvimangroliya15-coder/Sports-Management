<?php
session_start();
include 'api/connection.php';

$con = connection();

$grounds = $con->query("SELECT master_ground_id, master_ground_name FROM master_ground");
$sports = $con->query("SELECT mater_sports_id, master_sports_name FROM master_sports");
$user_id = $_SESSION['userId'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Event</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <link rel="stylesheet" href="view/css/style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .floating-label-group {
            position: relative;
            margin-bottom: 25px;
        }
        .floating-input, .floating-select {
            width: 100%;
            padding: 16px 12px 6px 12px;
            font-size: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background: #f7f9fc;
            outline: none;
        }
        .floating-input:focus, .floating-select:focus {
            border-color: #3a8dde;
            background-color: #fff;
        }
        .floating-label {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: white;
            padding: 0 4px;
            color: #888;
            font-size: 15px;
            pointer-events: none;
            transition: 0.2s ease;
        }
        .floating-input:focus + .floating-label,
        .floating-input:not(:placeholder-shown) + .floating-label,
        .floating-select:focus + .floating-label,
        .floating-select:not([value=""]) + .floating-label {
            top: 5px;
            font-size: 12px;
            color: #3a8dde;
        }
        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <div id="alert-area"></div> <!-- Alert area to show success or error -->

    <h2 class="text-center">Create New Event</h2>
    <form id="eventForm" enctype="multipart/form-data" class="form-container">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">

        <div class="floating-label-group">
            <input type="text" name="event_name" class="floating-input" placeholder=" " required>
            <label class="floating-label">Event Name</label>
        </div>

        <div class="floating-label-group">
            <select name="ground_id" class="floating-select" required>
                <option value="" disabled selected></option>
                <?php while ($g = $grounds->fetch_assoc()): ?>
                    <option value="<?= $g['master_ground_id'] ?>"><?= $g['master_ground_name'] ?></option>
                <?php endwhile; ?>
            </select>
            <label class="floating-label">Ground</label>
        </div>

        <div class="floating-label-group">
            <select name="mater_sports_id" class="floating-select" required>
                <option value="" disabled selected></option>
                <?php while ($s = $sports->fetch_assoc()): ?>
                    <option value="<?= $s['mater_sports_id'] ?>"><?= $s['master_sports_name'] ?></option>
                <?php endwhile; ?>
            </select>
            <label class="floating-label">Sport</label>
        </div>

        <div class="floating-label-group">
            <select name="event_type" class="floating-select" required>
                <option value="" disabled selected></option>
                <option value="Single">Single</option>
                <option value="Team">Team</option>
            </select>
            <label class="floating-label">Event Type</label>
        </div>

        <div class="floating-label-group">
            <input type="date" name="event_from" class="floating-input" placeholder=" " required>
            <label class="floating-label">Event From</label>
        </div>

        <div class="floating-label-group">
            <input type="date" name="event_to" class="floating-input" placeholder=" " required>
            <label class="floating-label">Event To</label>
        </div>

        <div class="floating-label-group">
            <input type="number" step="0.01" name="event_price" class="floating-input" placeholder=" " required>
            <label class="floating-label">Event Price (₹)</label>
        </div>

        <div class="floating-label-group">
            <input type="file" name="event_img" id="event_img" class="floating-input" required>
            <label class="floating-label">Upload Image</label>
        </div>

        <button type="submit" class="btn btn-primary">Create Event</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<script>
// jQuery AJAX Submit
$('#eventForm').on('submit', function(e) {
    e.preventDefault();

    var formData = new FormData(this);

    $.ajax({
        type: 'POST',
        url: '../api/create_event_action.php',  // PHP file to handle the form submission
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            // Debug: log the raw response for inspection
            console.log("Response from server:", response);

            try {
                var res = response; // Make sure to parse it
                if (res.status == 201) {
                    $('html, body').animate({ scrollTop: 0 }, 'slow');
                    $('#alert-area').html(`<div class="alert alert-success">${res.message}</div>`);
                    $('#eventForm')[0].reset();
                } else {
                    $('html, body').animate({ scrollTop: 0 }, 'slow');
                    $('#alert-area').html(`<div class="alert alert-danger">${res.message}</div>`);
                }
            } catch (e) {
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                console.error("Error parsing response as JSON", e);
                $('#alert-area').html('<div class="alert alert-danger">Error processing request.</div>');
            }

            setTimeout(() => { $('.alert').fadeOut(); }, 3000); // Auto hide alert
        },
        error: function(xhr, status, error) {
            // Handle errors here
            $('html, body').animate({ scrollTop: 0 }, 'slow');
            console.error("AJAX request failed:", status, error);
            $('#alert-area').html('<div class="alert alert-danger">Something went wrong.</div>');
        }
    });
});

</script>

</body>
</html>
