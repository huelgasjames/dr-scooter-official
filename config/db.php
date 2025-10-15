<?php
$host = "localhost";      // XAMPP/WAMP default
$user = "root";           // default user
$pass = "";               // default no password
$db   = "drscooter_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
