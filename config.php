<?php
$host = 'localhost';
$db = 'event_cms';
$user = 'root';
$pass = ''; // Default for XAMPP

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?> 