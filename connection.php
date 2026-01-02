<?php

$host = "localhost";
$port = "3306";
$dbname = "loginpage";
$username = "root";
$password = "";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $conn = new mysqli($host, $username, $password, $dbname, $port);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
