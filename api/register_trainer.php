<?php
include 'connection.php';
$conn = connection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mentor_name = $conn->real_escape_string($_POST['mentor_name']);
    $mentor_email = $conn->real_escape_string($_POST['mentor_email']);
    $mentor_phone = $conn->real_escape_string($_POST['mentor_phone']);
    $mentor_address = $conn->real_escape_string($_POST['mentor_address']);
    $master_sport_id = intval($_POST['master_sport_id']);
    $isactive = 1;

    $sport_result = $conn->query("SELECT master_sports_name FROM master_sports WHERE mater_sports_id = $master_sport_id");
    $sport_row = $sport_result->fetch_assoc();
    $sport_name = $sport_row['master_sports_name'] ?? '';

    $insert_sql = "INSERT INTO mentor_details (mentor_name, mentor_email, mentor_address, mentor_phone, created_on, updated_on, isactive, master_sport_id)
            VALUES ('$mentor_name', '$mentor_email', '$mentor_address', '$mentor_phone', now(), now(), '$isactive', '$master_sport_id')";

    if ($conn->query($insert_sql) === TRUE) {
        // Fetch new total count
        $count_result = $conn->query("SELECT COUNT(*) AS total FROM mentor_details WHERE isactive = 1");
        $count_row = $count_result->fetch_assoc();
        $new_count = $count_row['total'];

        echo json_encode([
            "status" => "success",
            "data" => [
                "count" => $new_count,
                "name" => $mentor_name,
                "email" => $mentor_email,
                "phone" => $mentor_phone,
                "address" => $mentor_address,
                "sport" => $sport_name
            ]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database Error: " . $conn->error]);
    }
}
?>
