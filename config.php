<?php
$servername = "localhost";
$dbname = "blog_db";
$dbusername = "root";
$dbpassword = "Chan@1234";
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>