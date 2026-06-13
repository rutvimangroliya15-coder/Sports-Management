<?php
include 'connection.php';
session_start();

$con = connection();

$user_email = $_POST['userEmail'] ?? '';
$password = $_POST['password'] ?? '';

// Validate inputs
if (empty($user_email) || empty($password)) {
    $_SESSION['login_error'] = "email"; // fallback error
    header("Location: ../login_sport.php");
    exit();
}

$sql = "SELECT * FROM user_master WHERE email = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['login_error'] = "email";
    header("Location: ../login_sport.php");
} else {
    $user = $result->fetch_assoc();
    if ($password === $user['user_password']) {
        $_SESSION["userEmail"] = $user['email'];
        $_SESSION["userId"] = $user['user_master_id'];
        $_SESSION["userRole"] = $user['user_rool'];
        $_SESSION["loggedin"] = true;
        // echo '<script>console.log("user is '. $user['user_rool'] .'");</script>';
        if ($_SESSION["userRole"] == "ADMIN") {
            header("Location: ../admin/dashboard.php");
            exit(); // Always add exit after header redirect
        }
        header("Location: ../index.php"); // or wherever you want to redirect
    } else {
        $_SESSION['login_error'] = "password";
        header("Location: ../login_sport.php");
    }
}

$stmt->close();
$con->close();
exit();
?>