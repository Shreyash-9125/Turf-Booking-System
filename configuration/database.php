<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "turf";
$port = 3307;

// Create database connection
$conn = new mysqli(
    $servername,
    $username,
    $password,
    $database,
    $port
);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set UTF-8 character set
$conn->set_charset("utf8mb4");

?>