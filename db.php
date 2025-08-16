<?php
$host = "127.0.0.1";   // MySQL server
$user = "root";        // MySQL username
$pass = "root";     // your MySQL password
$dbname = "crud_app"; // database name
$port = 3306;          // MySQL default port

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
