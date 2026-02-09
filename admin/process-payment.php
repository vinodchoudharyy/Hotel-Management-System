<?php
session_start();
include '../config.php';

// Get payment details
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
    $total_amount = isset($_POST['total_amount']) ? floatval($_POST['total_amount']) : 0;
    $customer_name = isset($_POST['customer_name']) ? $_POST['customer_name'] : '';
    $customer_email = isset($_POST['customer_email']) ? $_POST['customer_email'] : '';
    $customer_phone = isset($_POST['customer_phone']) ? $_POST['customer_phone'] : '';

    // Amount in paise (multiply by 100)
    $amount_in_paise = intval($total_amount * 100);

    // Create order in Razorpay
    $api_key = RAZORPAY_KEY_ID;
    $api_secret = RAZORPAY_SECRET;

    // Generate unique order ID
    $order_id = 'ORDER_' . time() . '_' . $booking_id;

    // Prepare order data
    $order_data = array(
        'amount' => $amount_in_paise,
        'currency' => 'INR',
        'receipt' => $order_id,
        'notes' => array(
            'booking_id' => $booking_id,
            'customer_name' => $customer_name
        )
    );

    // Create cURL request to Razorpay API
    $ch = curl_init('https://api.razorpay.com/v1/orders');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($ch, CURLOPT_USERPWD, $api_key . ':' . $api_secret);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($order_data));

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code == 200 || $http_code == 201) {
        $order_response = json_decode($response, true);
        $razorpay_order_id = $order_response['id'];

        // Return order details for payment gateway
        echo json_encode([
            'success' => true,
            'razorpay_order_id' => $razorpay_order_id,
            'key_id' => $api_key,
            'amount' => $amount_in_paise,
            'name' => $customer_name,
            'email' => $customer_email,
            'phone' => $customer_phone,
            'booking_id' => $booking_id
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to create order'
        ]);
    }
}
?>
