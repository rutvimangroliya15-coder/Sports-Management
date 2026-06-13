<?php
include 'connection.php';
$con = connection();
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_name = $_POST['event_name'];
    $user_name = $_POST['user_name'];
    $user_email = $_POST['user_email'];
    $user_phone = $_POST['user_phone'];
    $event_type = $_POST['event_type'];
    $gender = $_POST['gender'];
    $event_participation = $_POST['event_participation'];

    // Set group_members to 1 for single participation
    $group_members = ($event_participation == "single") ? 1 : $_POST['group_members'];

    // Get event datetime in the format received from the form
    $event_datetime_input = $_POST['event_datetime'];
    
    // Convert datetime to correct format with AM/PM
    $event_datetime = date("Y-m-d H:i:s", strtotime($event_datetime_input)); // This will ensure AM/PM is properly converted to 24-hour format

    // Database connection
    $conn = new mysqli("localhost", "root", "", "sports_management");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check if the user is already registered
    $check = $conn->query("SELECT * FROM new_event WHERE user_email='$user_email' OR user_phone='$user_phone'");
    if ($check->num_rows > 0) {
        echo "2"; // Already registered
        exit;
    }

    // Insert the data into the database
    $sql = "INSERT INTO new_event (event_name, event_type, user_name, user_email, user_phone, date_time, gender, participant, group_members)
            VALUES ('$event_name', '$event_type', '$user_name', '$user_email', '$user_phone', '$event_datetime', '$gender', '$event_participation', '$group_members')";

    if ($conn->query($sql) === TRUE) {
        echo '1'; // Success
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>
