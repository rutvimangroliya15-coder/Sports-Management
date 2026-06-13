<?php
session_start();
require_once '../razorpay/Razorpay.php';
use Razorpay\Api\Api;

// Check if user is logged in
if (!isset($_SESSION['userEmail']) || !isset($_SESSION['userId'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

// Razorpay API keys (same as you put in payment page)
$keyId = "rzp_test_z5DdUJrMYZHsTS";       // Replace with your key
$keySecret = "erZgybCUDOECbWsZbjUovQIS"; // Replace with your secret

$api = new Api($keyId, $keySecret);

// Get amount from POST
if (!isset($_POST['amount']) || empty($_POST['amount'])) {
    http_response_code(400);
    echo json_encode(["error" => "Amount is required"]);
    exit();
}

$amount = intval($_POST['amount']); // amount in paise

try {
    
    $orderData = [
        'receipt'         => 'order_rcptid_' . time(),
        'amount'          => $amount, // Example 500 INR => 50000 paise
        'currency'        => 'INR',
        'payment_capture' => 1, // Auto-capture
    ];
    $order = $api->order->create($orderData);
    $orderId = $order->id;
    // Send order ID back to the frontend
    echo json_encode([
        'order_id' => $orderId
    ]);

} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>
