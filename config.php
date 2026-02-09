<?php

$server = "localhost";
$username = "bluebird_user";
$password = "password";
$database = "bluebirdhotel";

$conn = mysqli_connect("localhost","root","","bluebirdhotel");

if(!$conn){
    die("<script>alert('connection Failed.')</script>");
}
// else{
//     echo "<script>alert('connection successfully.')</script>";
// }

// Razorpay API Keys
define('RAZORPAY_KEY_ID', 'rzp_test_SDuAlLJUzM8cYh');
define('RAZORPAY_SECRET', 'XyKVOwafxL8WKx56hPH37ryu');
?>