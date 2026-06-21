<?php
$servername = "db";
$username = "root";
//change password here(below)
$password = "root";
//change database name here(below)
$dbname = "TCDATABASE";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>