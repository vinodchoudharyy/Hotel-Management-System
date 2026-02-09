<?php
session_start();
include '../config.php';

// Get booking ID from URL
$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($booking_id == 0) {
    header("Location: roombook.php");
    exit;
}

// Fetch booking details
$sql = "SELECT rb.*, p.finaltotal FROM roombook rb
        LEFT JOIN payment p ON rb.id = p.id
        WHERE rb.id = '$booking_id'";
$result = mysqli_query($conn, $sql);
$booking = mysqli_fetch_array($result);

if (!$booking) {
    header("Location: roombook.php");
    exit;
}

// Calculate total amount if not paid yet
if ($booking['finaltotal']) {
    $total_amount = $booking['finaltotal'];
} else {
    // Calculate room pricing
    $room_prices = [
        'Superior Room' => 3000,
        'Deluxe Room' => 2500,
        'Guest House' => 2000,
        'Single Room' => 1500
    ];
    
    $bed_prices = [
        'Single' => 500,
        'Double' => 1000,
        'Triple' => 1500,
        'Quad' => 2000,
        'None' => 0
    ];
    
    $meal_prices = [
        'Room only' => 0,
        'Breakfast' => 500,
        'Half Board' => 1000,
        'Full Board' => 1500
    ];
    
    $room_total = $room_prices[$booking['RoomType']] * $booking['nodays'] * $booking['NoofRoom'];
    $bed_total = $bed_prices[$booking['Bed']] * $booking['nodays'] * $booking['NoofRoom'];
    $meal_total = $meal_prices[$booking['Meal']] * $booking['nodays'] * $booking['NoofRoom'];
    $total_amount = $room_total + $bed_total + $meal_total;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Razorpay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .payment-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }
        .payment-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .payment-header h2 {
            color: #333;
            margin-bottom: 10px;
        }
        .booking-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .detail-label {
            font-weight: 600;
            color: #666;
        }
        .total-amount {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
            text-align: center;
            margin: 20px 0;
        }
        .pay-btn {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .pay-btn:hover {
            transform: translateY(-2px);
        }
        .pay-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .back-link {
            text-align: center;
            margin-top: 15px;
        }
        .back-link a {
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-header">
            <h2>Complete Your Payment</h2>
            <p class="text-muted">Secure payment with Razorpay</p>
        </div>

        <form id="paymentForm">
            <div class="booking-details">
                <div class="detail-row">
                    <span class="detail-label">Guest Name:</span>
                    <span><?php echo htmlspecialchars($booking['Name']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span><?php echo htmlspecialchars($booking['Email']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Phone:</span>
                    <span><?php echo htmlspecialchars($booking['Phone']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Room Type:</span>
                    <span><?php echo htmlspecialchars($booking['RoomType']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Check-In:</span>
                    <span><?php echo htmlspecialchars($booking['cin']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Check-Out:</span>
                    <span><?php echo htmlspecialchars($booking['cout']); ?></span>
                </div>
            </div>

            <div class="total-amount">
                ₹<?php echo number_format($total_amount, 2); ?>
            </div>

            <input type="hidden" id="booking_id" value="<?php echo $booking_id; ?>">
            <input type="hidden" id="customer_name" value="<?php echo htmlspecialchars($booking['Name']); ?>">
            <input type="hidden" id="customer_email" value="<?php echo htmlspecialchars($booking['Email']); ?>">
            <input type="hidden" id="customer_phone" value="<?php echo htmlspecialchars($booking['Phone']); ?>">
            <input type="hidden" id="total_amount" value="<?php echo $total_amount; ?>">

            <button type="button" class="pay-btn" onclick="payWithRazorpay()">Pay Now with Razorpay</button>
        </form>

        <div class="back-link">
            <a href="roombook.php">← Back to Bookings</a>
        </div>
    </div>

    <!-- Razorpay Script -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        function payWithRazorpay() {
            var booking_id = document.getElementById('booking_id').value;
            var customer_name = document.getElementById('customer_name').value;
            var customer_email = document.getElementById('customer_email').value;
            var customer_phone = document.getElementById('customer_phone').value;
            var total_amount = document.getElementById('total_amount').value;

            // First, create order on server
            $.ajax({
                url: 'process-payment.php',
                type: 'POST',
                data: {
                    booking_id: booking_id,
                    total_amount: total_amount,
                    customer_name: customer_name,
                    customer_email: customer_email,
                    customer_phone: customer_phone
                },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.success) {
                        // Now open Razorpay checkout
                        var options = {
                            "key": data.key_id,
                            "amount": data.amount,
                            "currency": "INR",
                            "name": "BlueHouse Hotel",
                            "description": "Booking #" + booking_id,
                            "image": "/hotel-logo.png",
                            "order_id": data.razorpay_order_id,
                            "handler": function (response) {
                                // Payment successful
                                verifyPayment(
                                    response.razorpay_order_id,
                                    response.razorpay_payment_id,
                                    response.razorpay_signature,
                                    booking_id
                                );
                            },
                            "prefill": {
                                "name": customer_name,
                                "email": customer_email,
                                "contact": customer_phone
                            },
                            "notes": {
                                "booking_id": booking_id
                            },
                            "theme": {
                                "color": "#667eea"
                            }
                        };

                        var rzp = new Razorpay(options);
                        rzp.on('payment.failed', function (response) {
                            alert('Payment failed: ' + response.error.description);
                        });
                        rzp.open();
                    } else {
                        alert('Error: ' + data.error);
                    }
                },
                error: function() {
                    alert('Server error. Please try again.');
                }
            });
        }

        function verifyPayment(order_id, payment_id, signature, booking_id) {
            $.ajax({
                url: 'verify-payment.php',
                type: 'POST',
                data: {
                    razorpay_order_id: order_id,
                    razorpay_payment_id: payment_id,
                    razorpay_signature: signature,
                    booking_id: booking_id
                },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.success) {
                        alert('Payment successful! Order ID: ' + data.payment_id);
                        window.location.href = 'roombook.php';
                    } else {
                        alert('Payment verification failed: ' + data.error);
                    }
                },
                error: function() {
                    alert('Verification error. Please contact support.');
                }
            });
        }
    </script>
</body>
</html>
