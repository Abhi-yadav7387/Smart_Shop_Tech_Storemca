<?php
$conn = new mysqli("localhost", "root", "", "shopdb");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$product_name = $_POST['product_name'];
$quantity = $_POST['quantity'];
$address = $_POST['address'];
$city = $_POST['city'];
$pincode = $_POST['pincode'];
$payment_method = $_POST['payment_method'];

$sql = "INSERT INTO orders 
(fullname,email,mobile,product_name,quantity,address,city,pincode,payment_method)
VALUES 
('$fullname','$email','$mobile','$product_name','$quantity','$address','$city','$pincode','$payment_method')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ Order Placed Successfully!</h2>";
    echo "<a href='ordertrack.php'>Back</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>