<?php
include 'connection.php';
session_start();

$conn = connection();

$user_id = $_SESSION['userId']; // Ensure session is set properly

$event_name = $_POST['event_name'];
$ground_id = $_POST['ground_id'];
$sports_id = $_POST['mater_sports_id'];
$event_type = $_POST['event_type'];
$participate_no = isset($_POST['participate_no']) ? $_POST['participate_no'] : null;
$team_name = isset($_POST['team_name']) ? $_POST['team_name'] : null;
$event_from = $_POST['event_from'];
$event_to = $_POST['event_to'];
$created_on = date("Y-m-d H:i:s");

$sql = "INSERT INTO event_management (
    event_name, ground_id, user_id, parisipate_no, teem_name,
    mater_sports_id, event_type, event_from, event_to, created_on, updated_on, isActive
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("siiiissssss", $event_name, $ground_id, $user_id, $participate_no, $team_name,
                                  $sports_id, $event_type, $event_from, $event_to, $created_on, $created_on);

if ($stmt->execute()) {
    echo "Event registered successfully!";
} else {
    echo "Error: " . $stmt->error;
}
?>