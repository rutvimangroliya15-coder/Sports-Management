<?php
// subscribe.php
session_start();

require_once 'razorpay/Razorpay.php';
use Razorpay\Api\Api;
require_once 'api/connection.php'; // DB connection

$keyId = "rzp_test_z5DdUJrMYZHsTS";       // Replace with your key
$keySecret = "erZgybCUDOECbWsZbjUovQIS"; // Replace with your secret
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join Sports Training | Upgrade Subscription</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Razorpay Checkout -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #00c6ff, #0072ff);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.2);
        }
        .btn-pay {
            background: #ff7e5f;
            border: none;
            font-weight: bold;
        }
        .btn-pay:hover {
            background: #feb47b;
        }
        .highlight {
            color: #ffeb3b;
            font-weight: 600;
        }
        .badge-plan {
            background-color: #ffc107;
            color: #000;
            font-size: 0.9rem;
            padding: 0.4rem 0.7rem;
            border-radius: 0.5rem;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-5 text-center">
                <h2 class="mb-4">🏆 Join Our <span class="highlight">Sports Training Program</span></h2>
                <p class="text-muted mb-4">Get trained by top coaches. Unlock your potential. Upgrade your fitness journey today!</p>

                <div class="d-flex justify-content-center mb-4">
                    <span class="badge-plan">Gold Membership</span>
                </div>

                <h3 class="fw-bold mb-3">₹1,499 <small class="text-muted">/ 3 Months</small></h3>

                <ul class="list-unstyled mb-4">
                    <li>✅ Personalized Training Plan</li>
                    <li>✅ Weekly Progress Reports</li>
                    <li>✅ Access to VIP Events</li>
                    <li>✅ 24/7 Online Support</li>
                </ul>

                <form method="POST" action="payment_success.php">
                    <button type="button" id="payNowBtn" class="btn btn-pay btn-lg w-50">Pay Now</button>
                </form>
                <p class="mt-4 text-muted small">Go to  ? <a href="index.php" class="text-primary">Home Page</a></p>
            </div>
        </div>
    </div>
</div>

<script>
// Razorpay Integration Example
document.getElementById('payNowBtn').onclick = function(e) {
    fetch('api/create_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'amount=' + 149900
    })
    .then(response => response.json())
    .then(orderData => {
        if (orderData.error) {
            alert("Error: " + orderData.error);
            return;
        }
        var options = {
            "key": "<?php echo $keyId; ?>",
            "amount": 149900,
            "currency": "INR",
            "name": "Sports Management",
            "description": "Traning Frees",
            "order_id": orderData.order_id,
            "handler": function (response) {
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "api/verify_payment.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onload = function() {
                    console.log(xhr.responseText);
                    if (xhr.responseText == 200) {
                        alert("Payment Successful!");
                        window.open("add_training.php","_self");
                    } else {
                        alert("Payment Failed: " + xhr.responseText);
                    }
                };
                xhr.send(
                    "payment_id=" + response.razorpay_payment_id +
                    "&order_id=" + response.razorpay_order_id +
                    "&signature=" + response.razorpay_signature +
                    "&amount=" + 149900 +
                    "&description=upgrade"+
                    "&event_id="+""+
                    "&participants="+""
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
