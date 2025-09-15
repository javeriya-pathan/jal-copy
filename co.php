<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "jallll";  
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$fullname  = $_GET['Fullname'];
$email = $_GET['Email'];
$adr = $_GET['Address'];
$pr = $_GET['productname'];
$p = $_GET['PaymentMethod'];


$sql = "INSERT INTO shopping(FullName,Email,Address,productname,PaymentMethod) VALUES ('$fullname', '$email','$adr','$pr','$p')";


if ($conn->query($sql) === TRUE) {
    echo "<h2 style='text-align:center;margin-top:100px;color:green'>
          ✅ Thanks for your order !</h2>";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>