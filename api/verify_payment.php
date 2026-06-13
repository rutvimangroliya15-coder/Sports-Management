<?php
session_start();
require_once '../razorpay/Razorpay.php';
use Razorpay\Api\Api;

// Check if user logged in
if (!isset($_SESSION['userEmail']) || !isset($_SESSION['userId'])) {
    echo "Session expired. Login again.";
    exit;
}

// Razorpay Keys
$keyId = "rzp_test_z5DdUJrMYZHsTS";       // Replace with your key
$keySecret = "erZgybCUDOECbWsZbjUovQIS";   // Replace with your secret

// Database connection
include 'connection.php';
$conn = connection();
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Collect POST data
$paymentId = $_POST['payment_id'];
$orderId = $_POST['order_id'];
$signature = $_POST['signature'];
$eventId = $_POST['event_id'];
$participants = $_POST['participants'];
$amount = $_POST['amount'] / 100; // Razorpay sends amount in paise
$description = $_POST['description'];
$userId = $_SESSION['userId'];

$api = new Api($keyId, $keySecret);

try {
    // Verify signature
    $attributes = [
        'razorpay_order_id' => $orderId,
        'razorpay_payment_id' => $paymentId,
        'razorpay_signature' => $signature
    ];
    $api->utility->verifyPaymentSignature($attributes);

    // Payment verified, insert into payment_details
    $stmt = $conn->prepare("INSERT INTO payment_details (payment_id, order_id, signature, user_id, amount, payment_status, description) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $paymentStatus = 'Success';
    $stmt->bind_param("sssidss", $paymentId, $orderId, $signature, $userId, $amount, $paymentStatus, $description);

    if (!$stmt->execute()) {
        echo "Payment Database Error";
        exit;
    }

    // Now Insert into join_event if eventId is provided
    if (!empty($eventId)) {
        $paymentId = $conn->insert_id; 
        $joinEventStmt = $conn->prepare("INSERT INTO join_event (event_id, user_id, payment_id, is_active) 
                                         VALUES (?, ?, ?, 1)");
        $joinEventStmt->bind_param("isi", $eventId, $userId, $paymentId);

        if (!$joinEventStmt->execute()) {
            echo "Join Event Database Error";
            exit;
        }
    }

    // Update event_management or user_master
    if (!empty($eventId) && !empty($participants)) {
        $fetchSql = "SELECT parisipate_no FROM event_management WHERE event_id = ?";
        $fetchStmt = $conn->prepare($fetchSql);
        $fetchStmt->bind_param("i", $eventId);
        $fetchStmt->execute();
        $result = $fetchStmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $currentParticipants = (int)$row['parisipate_no'];
            $newParticipants = $currentParticipants + (int)$participants;

            // Update parisipate_no
            $updateSql = "UPDATE event_management SET parisipate_no = ? WHERE event_id = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("ii", $newParticipants, $eventId);

            if ($updateStmt->execute()) {
                echo 200;
            } else {
                echo "Update Participants Error";
            }
        } else {
            echo "Event Not Found";
        }
    } else {
        // If no eventId or participants provided, update user type
        $updateSql = "UPDATE user_master SET user_type = ? WHERE user_master_id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $userType = "Prime";
        $updateStmt->bind_param("si", $userType, $userId);

        if ($updateStmt->execute()) {
            echo 200;
        } else {
            echo "Update User Type Error";
        }
    }

} catch(\Razorpay\Api\Errors\SignatureVerificationError $e) {
    echo "Signature Error: " . $e->getMessage();
}
?>
