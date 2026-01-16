<?php
$host = "localhost"; // Change if needed
$username = "root";  // Change to your database username
$password = "";      // Change to your database password
$database = "_sms"; // Change to your database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Database connected successfully!";
}
?>
