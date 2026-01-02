<?php
// Database configuration
$host = 'localhost';
$user = 'root';
$pass = ''; // your MySQL password
$db   = 'subscribers';

// Connect to database
$conn = new mysqli("localhost", "root", "", "subscribers");
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// Get the email from POST
$email = $conn->real_escape_string($_POST['email']);

// Insert email into database
$sql = "INSERT INTO subscribers (email) VALUES ('$email')";
if ($conn->query($sql) === TRUE) {
    echo "Thank you for subscribing!";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
