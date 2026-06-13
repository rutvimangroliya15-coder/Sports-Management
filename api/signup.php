<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sport_mangement_sytem";

// Create DB connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sample input values
$email = $_POST['userEmail'];
$password = $_POST['password'];
$role = "USER";
$user_type = "Regular";
$first_name = $_POST['fname'];
$last_name = $_POST['lname'];
$address = $_POST['address'];
$phone = $_POST['txtPhoneNo'];
$dob = $_POST['date'];
$is_active = 1;

// 🔁 Check if email already exists
$check_email_sql = "SELECT * FROM user_master WHERE email = ?";
$stmt_check = $conn->prepare($check_email_sql);
$stmt_check->bind_param("s", $email);
$stmt_check->execute();
$result = $stmt_check->get_result();

if ($result->num_rows > 0) {
    echo 2; // Email already exists
    $stmt_check->close();
    $conn->close();
    exit;
}
$stmt_check->close();

// Insert into usermaster
$sql_master = "INSERT INTO user_master (email, user_password, user_rool, user_type, isActive, created_on, updeted_on)
               VALUES (?, ?, ?, ?, ?, now(), now())";
$stmt_master = $conn->prepare($sql_master);
$stmt_master->bind_param("ssssi", $email, $password, $role, $user_type, $is_active);

if ($stmt_master->execute()) {
    $usermaster_id = $stmt_master->insert_id;

    // Insert into userdetails (including DOB)
    $sql_details = "INSERT INTO user_details (user_master_id, first_name, last_name, address, phone_no, dob, isActive, created_on, udeted_on)
                    VALUES (?, ?, ?, ?, ?, ?, ?, now(), now())";
    $stmt_details = $conn->prepare($sql_details);
    $stmt_details->bind_param("isssssi", $usermaster_id, $first_name, $last_name, $address, $phone, $dob, $is_active);

    if ($stmt_details->execute()) {
        echo 1;  // Success
    } else {
        echo 3;  // Error inserting user details
    }

    $stmt_details->close();
} else {
    echo "Error inserting into usermaster: " . $stmt_master->error;
}

$stmt_master->close();
$conn->close();
?>
