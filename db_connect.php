<?php
$host = 'localhost';      // Database host (usually localhost)
$user = 'root';           // Database username
$password = '';           // Database password (usually empty for local server)
$dbname = 'project';      // Your database name

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
