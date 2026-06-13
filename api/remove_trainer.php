<?php
include 'connection.php';
$conn = connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mentor_id'])) {
    $mentor_id = $_POST['mentor_id'];

    // Update isActive to false for the given mentor ID
    $sql = "UPDATE mentor_details SET isActive = 0 WHERE mentor_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $mentor_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Unable to remove trainer.']);
    }

    $stmt->close();
}
?>
