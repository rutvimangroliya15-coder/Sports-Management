<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo "you are not login"; // This will be handled in AJAX
    exit;
}

// Database connection
$conn = mysqli_connect("localhost", "root", "", "sport_mangement_sytem");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Collecting form data
$event_type = $_POST['event_type'];
$event_name = $_POST['event_name'];
$event_participation = $_POST['event_participation'];
$user_name = $_POST['user_name'];
$user_email = $_POST['user_email'];
$user_phone = $_POST['user_phone'];
$gender = $_POST['gender'];

// Handling the date and time input
$event_datetime = $_POST['event_datetime']; // Full datetime string

// Convert the datetime to 24-hour format using PHP's DateTime class
$event_datetime = DateTime::createFromFormat('Y-m-d\TH:i', $event_datetime)->format('Y-m-d H:i:s');

// Handle number of members
if ($event_participation == 'single') {
    $group_members = 1;
} else {
    $group_members = isset($_POST['group_members']) ? $_POST['group_members'] : '';
}

// Check if already registered (email or phone)
$check = mysqli_query($conn, "SELECT * FROM trening WHERE user_email='$user_email' OR user_phone='$user_phone'");
if (mysqli_num_rows($check) > 0) {
    echo "Your email or phone number is already registered.";
    exit;
}

// Insert data into the database
$query = "INSERT INTO trening (event_type, event_name, event_participation, number_of_member, user_name, user_email, user_phone, gender, event_datetime)
            VALUES ('$event_type', '$event_name', '$event_participation', '$group_members', '$user_name', '$user_email', '$user_phone', '$gender', '$event_datetime')";

if (mysqli_query($conn, $query)) {
    $_SESSION['user_name'] = $user_name;
    $_SESSION['user_email'] = $user_email;
    echo 1; // Success
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
