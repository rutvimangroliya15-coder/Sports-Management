<?php
include 'connection.php';
$conn = connection();

$sport_id = isset($_GET['sport_id']) ? intval($_GET['sport_id']) : 0;

$result = $conn->query("SELECT mentor_id as id, mentor_name as name FROM mentor_details WHERE master_sport_id = $sport_id");

$mentors = [];
while ($row = $result->fetch_assoc()) {
    $mentors[] = $row;
}

header('Content-Type: application/json');
echo json_encode($mentors);
?>
