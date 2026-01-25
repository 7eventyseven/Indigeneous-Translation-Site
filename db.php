<?php
// config.php - Database Connection
$servername = "localhost";
$username = "u612511240_ngas"; // Change this if necessary
$password = "Ngas!!!2025@2025@!!!!!"; // Change this if necessary
$dbname = "u612511240_ngas"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>