<?php
session_start();
require_once 'razorpay/Razorpay.php';
use Razorpay\Api\Api;
require_once 'api/connection.php'; // DB connection

// Check login
if (!isset($_SESSION['userEmail']) || !isset($_SESSION['userId'])) {
    header('Location: login_sport.php');
    exit();
}

// Get Event ID
if (!isset($_GET['event_id'])) {
    echo "Invalid Access.";
    exit();
}
$eventId = $_GET['event_id'];
$userId = $_SESSION['userId'];

// Fetch event details
$conn = connection();
$query = "SELECT * FROM event_management WHERE event_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $eventId);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();

if (!$event) {
    echo "Event not found.";
    exit();
}

// Razorpay Credentials
$keyId = "rzp_test_z5DdUJrMYZHsTS";       // Replace with your key
$keySecret = "erZgybCUDOECbWsZbjUovQIS"; // Replace with your secret
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pay for Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h2 class="mb-4 text-center"><?php echo htmlspecialchars($event['event_name']); ?></h2>
        <p><strong>Event Price (per participant):</strong> ₹<?php echo number_format($event['event_price'], 2); ?></p>
        
        <form id="paymentForm">
            <div class="mb-3">
                <label for="participants" class="form-label">Number of Participants</label>
                <input type="number" id="participants" name="participants" min="1" value="1" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Total Payable Amount</label>
                <input type="text" id="payableAmount" class="form-control" value="₹<?php echo number_format($event['event_price'], 2); ?>" readonly>
            </div>
            <button type="button" id="payBtn" class="btn btn-primary w-100">Proceed to Pay</button>
        </form>
    </div>
</div>

<script>
var eventPrice = <?php echo $event['event_price']; ?>;

document.getElementById('participants').addEventListener('input', function() {
    var participantCount = parseInt(this.value) || 1;
    var totalAmount = participantCount * eventPrice;
    document.getElementById('payableAmount').value = "₹" + totalAmount.toFixed(2);
});

document.getElementById('payBtn').onclick = function(e) {
    var participantCount = parseInt(document.getElementById('participants').value) || 1;
    var amountInPaise = participantCount * eventPrice * 100; // Razorpay needs paise

    fetch('api/create_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'amount=' + amountInPaise
    })
    .then(response => response.json())
    .then(orderData => {
        if (orderData.error) {
            alert("Error: " + orderData.error);
            return;
        }
        
        console.log("My order Id: " + orderData.order_id);

        var options = {
            "key": "<?php echo $keyId; ?>",
            "amount": amountInPaise,
            "currency": "INR",
            "name": "Sports Management",
            "description": "Event Registration",
            "order_id": orderData.order_id,
            "handler": function (response) {
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "api/verify_payment.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onload = function() {
                    if (xhr.responseText == 200) {
                        alert("Payment Successful!");
                        window.open("join_event.php","_self");
                    } else {
                        alert("Payment Failed: " + xhr.responseText);
                    }
                };
                xhr.send(
                    "payment_id=" + response.razorpay_payment_id +
                    "&order_id=" + response.razorpay_order_id +
                    "&signature=" + response.razorpay_signature +
                    "&event_id=<?php echo $eventId; ?>" +
                    "&participants=" + participantCount +
                    "&amount=" + amountInPaise +
                    "&description=<?php echo $event['event_name']; ?>" 
                );
            }
        };
        var rzp = new Razorpay(options);
        rzp.open();
        e.preventDefault();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to create order. Please try again.');
    });
}
</script>

</body>
</html>
