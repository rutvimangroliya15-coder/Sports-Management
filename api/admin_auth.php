<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fixed admin credentials
    $fixedEmail = "admin15@gmail.com";
    $fixedPassword = "Admin@2025";

    if ($email === $fixedEmail && $password === $fixedPassword) {
        $_SESSION['admin'] = $email;
        echo 1; // Success
    } else {
        echo 2; // Failure
    }
}
?>
