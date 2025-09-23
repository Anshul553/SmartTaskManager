<?php
$host = "localhost";
$user = "root"; // default XAMPP user
$pass = "";     // default password is empty
$db   = "task_manager";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
