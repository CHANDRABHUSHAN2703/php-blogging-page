<?php
$servername = "localhost";
$dbname = "DATABASE_NAME";
$dbusername = "YOUR_USER_NAME";
$dbpassword = "YOUR_PASSWORD";
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
