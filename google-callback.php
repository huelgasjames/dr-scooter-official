<?php
session_start();
require 'vendor/autoload.php'; // Google API client library (installed via Composer)

$client = new Google_Client();
$client->setClientId("YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com");
$client->setClientSecret("YOUR_GOOGLE_CLIENT_SECRET");
$client->setRedirectUri("http://localhost/dr-scooter-official/google-callback.php");
$client->addScope("email");
$client->addScope("profile");

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    if (!isset($token["error"])) {
        $client->setAccessToken($token['access_token']);

        // Get user info
        $google_service = new Google_Service_Oauth2($client);
        $user = $google_service->userinfo->get();

        // Save user data into session
        $_SESSION['user_name']  = $user->name;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_pic']   = $user->picture;

        // (Optional) save into database
        require_once "config/db.php";
        $email = $conn->real_escape_string($user->email);
        $name = $conn->real_escape_string($user->name);
        $picture = $conn->real_escape_string($user->picture);

        $sql = "INSERT INTO users (name, email, picture) 
                VALUES ('$name', '$email', '$picture')
                ON DUPLICATE KEY UPDATE name='$name', picture='$picture'";
        $conn->query($sql);

        header("Location: index.php");
        exit();
    } else {
        echo "Login failed!";
    }
}
?>
