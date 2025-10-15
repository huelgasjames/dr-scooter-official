<?php
require_once "config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];

    $sql = "INSERT INTO user_locations (latitude, longitude) VALUES ('$lat', '$lng')";
    $conn->query($sql);
}
?>
