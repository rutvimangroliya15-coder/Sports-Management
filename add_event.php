<?php
include 'api/connection.php';
$con = connection();
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ground_id = $_POST['ground_id'];
    $user_id = 1; // You can replace this with session user id

    $sql = "INSERT INTO user_events (user_id, ground_id) VALUES ('$user_id', '$ground_id')";

    if (mysqli_query($con, $sql)) {
        $_SESSION['success'] = "Your event has been successfully added!";
    } else {
        $_SESSION['success'] = "Error: " . mysqli_error($con);
    }

    mysqli_close($con);
    header("Location: ground.php");
    exit();
}
?>
