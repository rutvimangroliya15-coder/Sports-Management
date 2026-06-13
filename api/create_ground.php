<?php
session_start();
include 'connection.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Form data
    $master_ground_name = $_POST['ground_name'] ?? '';
    $master_ground_location = $_POST['location'] ?? '';
    $master_ground_type = $_POST['ground_type'] ?? '';
    $isActive = 1;  // Assuming the ground is active by default

    // Validate form data
    if (!$master_ground_name || !$master_ground_location || !$master_ground_type) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    $con = connection();
    $stmt = $con->prepare("INSERT INTO `master_ground`(`master_ground_name`, `master_ground_location`, `master_ground_type`, `created_on`, `updated_on`, `isActive`) 
        VALUES (?, ?, ?, now(), now(), ?)");

    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Prepare statement failed.']);
        exit;
    }

    $stmt->bind_param("sssi", $master_ground_name, $master_ground_location, $master_ground_type, $isActive);

    if ($stmt->execute()) {
        echo json_encode(['status' => 201, 'message' => 'Ground created successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
