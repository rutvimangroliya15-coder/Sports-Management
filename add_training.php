<?php
session_start();
include 'api/connection.php';
$conn = connection();

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $master_user_id = $_SESSION['userId'];
    $mentor_id = $_POST['mentor_id'];
    $sport_id = $_POST['sport_id'];
    $ground_id = $_POST['ground_id'];
    $trening_from = $_POST['trening_from'];
    $trening_to = $_POST['trening_to'];
    $isActive = 1;

    $stmt = $conn->prepare("INSERT INTO trening (master_user_id, mentor_id, sport_id, ground_id, trening_from, trening_to, created_on, updated_on, isActive) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW(), ?)");
    $stmt->bind_param("iiiissi", $master_user_id, $mentor_id, $sport_id, $ground_id, $trening_from, $trening_to, $isActive);

    if ($stmt->execute()) {
        header("Location: index.php");  // Redirect to index.php
        exit(); // Always call exit after redirect
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}

// Fetch sports and grounds
$sports = $conn->query("SELECT mater_sports_id as id, master_sports_name as sport_name FROM master_sports");
$grounds = $conn->query("SELECT master_ground_id as id, master_ground_name as ground_name FROM master_ground");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Training</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
    function fetchMentors(sportId) {
        if (sportId === "") {
            document.getElementById("mentor_id").innerHTML = "<option value=''>-- Select Mentor --</option>";
            return;
        }
        fetch("api/get_mentors_by_sport.php?sport_id=" + sportId)
            .then(res => res.json())
            .then(data => {
                let options = "<option value=''>-- Select Mentor --</option>";
                data.forEach(row => {
                    options += `<option value='${row.id}'>${row.name}</option>`;
                });
                document.getElementById("mentor_id").innerHTML = options;
            });
    }
    </script>
</head>
<body class="bg-light">
<div class="container mt-5 p-4 bg-white shadow rounded">
    <h2 class="mb-4 text-primary">Add Training Session</h2>
    <?= $message ?>

    <form method="POST">
        <div class="mb-3">
            <label for="sport_id" class="form-label">Select Sport</label>
            <select class="form-select" name="sport_id" id="sport_id" required onchange="fetchMentors(this.value)">
                <option value="">-- Select Sport --</option>
                <?php while ($row = $sports->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['sport_name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="mentor_id" class="form-label">Select Mentor</label>
            <select class="form-select" name="mentor_id" id="mentor_id" required>
                <option value="">-- Select Mentor --</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="ground_id" class="form-label">Select Ground</label>
            <select class="form-select" name="ground_id" required>
                <option value="">-- Select Ground --</option>
                <?php while ($row = $grounds->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['ground_name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="trening_from" class="form-label">Training From</label>
            <input type="date" name="trening_from" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="trening_to" class="form-label">Training To</label>
            <input type="date" name="trening_to" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Add Training</button>
    </form>
</div>
</body>
</html>

<?php $conn->close(); ?>
