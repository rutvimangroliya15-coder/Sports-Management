<?php
session_start();
include 'api/connection.php';

$con = connection();
$user_id = $_SESSION['userId'] ?? 0;

// Fetch ground types from master_sports table
$query = "SELECT master_sports_name as sportsName , mater_sports_id as id FROM master_sports";
$result = mysqli_query($con, $query);

$groundTypes = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $groundTypes[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Ground</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

    <h2 class="text-center">Create New Ground</h2>
    <form id="groundForm" enctype="multipart/form-data" class="form-container">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">

        <div class="floating-label-group">
            <input type="text" name="ground_name" class="floating-input" placeholder=" " required>
            <label class="floating-label">Ground Name</label>
        </div>

        <div class="floating-label-group">
            <input type="text" name="location" class="floating-input" placeholder=" " required>
            <label class="floating-label">Location</label>
        </div>
        <!-- Dropdown for Ground Type -->
        <div class="floating-label-group">
            <select name="ground_type" class="floating-select" required>
                <option value="">Select Ground Type</option>
                <?php foreach ($groundTypes as $groundType): ?>
                    <option value="<?= $groundType['id']; ?>"><?= $groundType['sportsName']; ?></option>
                <?php endforeach; ?>
            </select>
            <label class="floating-label">Ground Type</label>
        </div>

        <button type="submit" class="btn btn-primary">Create Ground</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<script>
// jQuery AJAX Submit
$('#groundForm').on('submit', function(e) {
    e.preventDefault();

    var formData = new FormData(this);

    $.ajax({
        type: 'POST',
        url: '../api/create_ground.php',  // PHP file to handle the form submission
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
                    $('#groundForm')[0].reset();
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
