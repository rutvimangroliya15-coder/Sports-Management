<?php
session_start();
include 'api/connection.php';
$conn = connection();

// Step 2: Search handling
$search = '';
$where = '';
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $where = "
        WHERE 
            user_master.email LIKE '%$search%' OR
            mentor_details.mentor_name LIKE '%$search%' OR
            master_sports.master_sports_name LIKE '%$search%' OR
            master_ground.master_ground_name LIKE '%$search%'
    ";
}

// Step 3: Query with joins
$sql = "
    SELECT 
        trening.trening_id,
        user_master.email AS user_name,
        mentor_details.mentor_name,
        master_sports.master_sports_name,
        master_ground.master_ground_name,
        trening.trening_from,
        trening.trening_to,
        trening.created_on,
        trening.updated_on,
        trening.isActive
    FROM trening
    JOIN user_master ON trening.master_user_id = user_master.user_master_id
    JOIN mentor_details ON trening.mentor_id = mentor_details.mentor_id
    JOIN master_sports ON trening.sport_id = master_sports.mater_sports_id 
    JOIN master_ground ON trening.ground_id = master_ground.master_ground_id 
    $where
    ORDER BY trening.trening_id DESC
";

$result = $conn->query($sql);

// Step 4: Check for query errors
if (!$result) {
    die("Query Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Training Records</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Training Records</h2>

    <!-- Search Form -->
    <!-- <form method="GET" class="form-inline mb-3">
        <input type="text" name="search" class="form-control mr-2" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form> -->

    <!-- Training Table -->
    <table class="table table-bordered table-hover bg-white shadow-sm" id="groundTable">
    <thead class="table-primary">
        <tr>
            <th>#ID</th>
            <th>User</th>
            <th>Mentor</th>
            <th>Sport</th>
            <th>Ground</th>
            <th>From</th>
            <th>To</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['trening_id'] ?></td>
                    <td><?= $row['user_name'] ?></td>
                    <td><?= $row['mentor_name'] ?></td>
                    <td><?= $row['master_sports_name'] ?></td>
                    <td><?= $row['master_ground_name'] ?></td>
                    <td><?= $row['trening_from'] ?></td>
                    <td><?= $row['trening_to'] ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="10" class="text-center">No training records found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>

<?php
$conn->close();
?>
