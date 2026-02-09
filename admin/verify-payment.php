<?php
session_start();
include '../config.php';

// Verify payment from Razorpay
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $razorpay_order_id = isset($_POST['razorpay_order_id']) ? $_POST['razorpay_order_id'] : '';
    $razorpay_payment_id = isset($_POST['razorpay_payment_id']) ? $_POST['razorpay_payment_id'] : '';
    $razorpay_signature = isset($_POST['razorpay_signature']) ? $_POST['razorpay_signature'] : '';
    $booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;

    // Verify signature
    $api_secret = RAZORPAY_SECRET;
    $generated_signature = hash_hmac('sha256', $razorpay_order_id . '|' . $razorpay_payment_id, $api_secret);

    if ($generated_signature === $razorpay_signature) {
        // Payment verified successfully

        // Fetch booking details
        $sql_fetch = "SELECT * FROM roombook WHERE id = '$booking_id'";
        $result = mysqli_query($conn, $sql_fetch);
        $booking = mysqli_fetch_array($result);

        if ($booking) {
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
            $final_total = $room_total + $bed_total + $meal_total;
            
            // Insert payment record
            $insert_sql = "INSERT INTO payment (
                id,
                Name,
                RoomType,
                Bed,
                cin,
                cout,
                noofdays,
                NoofRoom,
                meal,
                roomtotal,
                bedtotal,
                mealtotal,
                finaltotal,
                razorpay_payment_id,
                razorpay_order_id,
                payment_status
            ) VALUES (
                '$booking_id',
                '{$booking['Name']}',
                '{$booking['RoomType']}',
                '{$booking['Bed']}',
                '{$booking['cin']}',
                '{$booking['cout']}',
                '{$booking['nodays']}',
                '{$booking['NoofRoom']}',
                '{$booking['Meal']}',
                '$room_total',
                '$bed_total',
                '$meal_total',
                '$final_total',
                '$razorpay_payment_id',
                '$razorpay_order_id',
                'SUCCESS'
            )";

            if (mysqli_query($conn, $insert_sql)) {
                // Update booking status to confirmed
                $update_sql = "UPDATE roombook SET stat = 'Confirm' WHERE id = '$booking_id'";
                mysqli_query($conn, $update_sql);

                echo json_encode([
                    'success' => true,
                    'message' => 'Payment successful',
                    'payment_id' => $razorpay_payment_id
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'error' => 'Database error: ' . mysqli_error($conn)
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'error' => 'Booking not found'
            ]);
        }
    } else {
        // Payment verification failed
        echo json_encode([
            'success' => false,
            'error' => 'Payment verification failed'
        ]);
    }
}
?>
