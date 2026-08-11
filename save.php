<?php

$conn = new mysqli("localhost", "root", "", "kiranapay");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$store_name = $_POST['store_name'];
$owner_name = $_POST['owner_name'];
$location = $_POST['location'];
$store_age = $_POST['store_age'];
$digital_payment = $_POST['digital_payment'];
$customer_percentage = $_POST['customer_percentage'];
$payment_reason = $_POST['payment_reason'];
$fraud = $_POST['fraud'];
$verify_payment = $_POST['verify_payment'];
$security_awareness = $_POST['security_awareness'];
$satisfaction = $_POST['satisfaction'];
$challenges = $_POST['challenges'];
$suggestions = $_POST['suggestions'];

$sql = "INSERT INTO survey
(store_name, owner_name, location, digital_payment, customer_percentage, payment_reason, fraud, verify_payment, security_awareness, satisfaction, challenges, suggestions, store_age)
VALUES
('$store_name', '$owner_name', '$location', '$digital_payment', '$customer_percentage', '$payment_reason', '$fraud', '$verify_payment', '$security_awareness', '$satisfaction', '$challenges', '$suggestions', '$store_age')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>🎉 Survey Submitted Successfully!</h2>";
    echo "<a href='index.html'>⬅ Back to Home</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>