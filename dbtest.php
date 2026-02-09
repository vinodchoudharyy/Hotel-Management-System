<?php
$conn = mysqli_connect("localhost","root","","bluebirdhotel");

if($conn){
    echo "✓ Database connected successfully!";
} else {
    echo "✗ Database connection failed: " . mysqli_connect_error();
}
?>
