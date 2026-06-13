<?php
session_start();
include 'connection.php';

header('Content-Type: application/json');

$con = connection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_name = $_POST['event_name'] ?? '';
    $ground_id = $_POST['ground_id'] ?? '';
    $user_id = $_POST['user_id'] ?? '';
    $mater_sports_id = $_POST['mater_sports_id'] ?? '';
    $event_type = $_POST['event_type'] ?? '';
    $event_from = $_POST['event_from'] ?? '';
    $event_to = $_POST['event_to'] ?? '';
    $event_price = $_POST['event_price'] ?? '';
    $isActive = 1;

    if (!$event_name || !$ground_id || !$mater_sports_id || !$event_type || !$event_from || !$event_to || !$event_price) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    $event_img = '';
    if (isset($_FILES['event_img']) && $_FILES['event_img']['error'] == 0) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $filename = time() . '_' . basename($_FILES["event_img"]["name"]);
        $targetFile = $targetDir . $filename;
        if (move_uploaded_file($_FILES["event_img"]["tmp_name"], $targetFile)) {
            $event_img = $filename;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Image upload failed.']);
            exit;
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Image is required.']);
        exit;
    }

    $stmt = $con->prepare("INSERT INTO event_management 
        (event_name, ground_id, user_id, mater_sports_id, event_type, event_from, event_to, event_price, event_img, created_on, updated_on, isActive,parisipate_no) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, now(), now(), ?,0)");

    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Prepare statement failed.']);
        exit;
    }

    $stmt->bind_param("siiisssdsi", $event_name, $ground_id, $user_id, $mater_sports_id, $event_type, $event_from, $event_to, $event_price, $event_img, $isActive);

    if ($stmt->execute()) {
        echo json_encode(['status' => 201, 'message' => 'Event created successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
