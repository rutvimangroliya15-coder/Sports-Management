<?php
include 'connection.php';
$conn = connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $event_id = $_POST['id'];

    $sql = "UPDATE event_management SET isActive = 0 WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $event_id);

    if ($stmt->execute()) {
        echo true;
    } else {
        echo false;
    }
} else {
    echo 'invalid';
}
?>
